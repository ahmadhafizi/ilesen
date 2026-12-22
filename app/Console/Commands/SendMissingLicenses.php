<?php

namespace App\Console\Commands;

use App\Models\Address;
use App\Models\Application;
use App\Models\Payment;
use App\Services\MpsLicense;
use Illuminate\Console\Command;

class SendMissingLicenses extends Command
{
    protected $signature = 'mps:send-missing {--dry-run} {--limit=0} {--ref=}';

    protected $description = 'Send paid new licences with no mps_status to MPS';

    public function handle(MpsLicense $mps)
    {
        $dry_run      = $this->option('dry-run');
        $applications = Application::where('status', 'Success')
            ->whereNull('mps_status')
            ->whereIn('id', Payment::where('type', MpsLicense::PAYMENT_TYPE)->where('status', 1)->whereNotNull('application_id')->select('application_id'))
            ->when($this->option('ref'), function ($query, $ref) {
                $query->where('ref_no', $ref);
            })
            ->when((int) $this->option('limit'), function ($query, $limit) {
                $query->limit($limit);
            })
            ->orderBy('id')
            ->get();

        $this->info($applications->count() . ' licence(s) to send');

        if (!$dry_run) {
            if (!$mps->enabled()) {
                $this->error('Only runs when APP_ENV=production. Use --dry-run to preview.');
                return 1;
            }
            if ($applications->isEmpty() || !$this->confirm('Send them to MPS now?')) {
                return 0;
            }
        }

        $sent     = 0;
        $failed   = 0;
        $unknown  = 0;
        $in_a_row = 0;
        foreach ($applications as $application) {
            if ($dry_run) {
                $address = Address::where('application_id', $application->id)->where('type', 'business')->first();
                if (empty($address)) {
                    $this->error($application->ref_no . ' | no business address');
                    $failed++;
                    continue;
                }
                $match = $mps->matchZone($address);
                $unknown += ($match['code'] == MpsLicense::UNKNOWN_CODE) ? 1 : 0;
                $this->line($application->ref_no . ' | zone ' . $address->zone . ' -> ' . $match['zone'] . ' | code ' . $match['code'] . ' | ' . $address->street . ', ' . $address->district);
                continue;
            }

            $payment = Payment::where('application_id', $application->id)->where('type', MpsLicense::PAYMENT_TYPE)->where('status', 1)->orderBy('id')->first();
            if ($mps->send($payment)) {
                $sent++;
                $in_a_row = 0;
                $this->info($application->ref_no . ' | sent');
                continue;
            }

            $failed++;
            $in_a_row++;
            $this->error($application->ref_no . ' | failed, see laravel.log');
            if ($in_a_row == 3) {
                $this->error('Stopped after 3 failures in a row');
                break;
            }
        }

        $this->info($dry_run ? 'Dry run: ' . $unknown . ' would use code ' . MpsLicense::UNKNOWN_CODE . ', ' . $failed . ' with no address' : 'Sent ' . $sent . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }
}
