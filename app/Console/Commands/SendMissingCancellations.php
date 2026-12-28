<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Services\MpsCancellation;
use Illuminate\Console\Command;

class SendMissingCancellations extends Command
{
    protected $signature = 'mps:send-missing-cancellations {--dry-run} {--limit=0} {--ref=}';

    protected $description = 'Cancel licences in MPS that are already terminated in iLesen';

    public function handle(MpsCancellation $mps)
    {
        $limit        = (int) $this->option('limit');
        $applications = collect();
        $held         = 0;

        $candidates = Application::where('status', 'terminated')
            ->where('mps_status', 'success')
            ->where(function ($query) {
                $query->whereNull('mps_cancel_status')->orWhere('mps_cancel_status', '!=', 'success');
            })
            ->when($this->option('ref'), function ($query, $ref) {
                $query->where('ref_no', $ref);
            })
            ->orderBy('id')
            ->get();

        foreach ($candidates as $application) {
            $problem = $mps->problem($application);
            if ($problem) {
                $held++;
                $this->warn($application->ref_no . ' | ' . $problem);
                continue;
            }

            $applications->push($application);
            if ($limit && $applications->count() == $limit) {
                break;
            }
        }

        $this->info($applications->count() . ' licence(s) to cancel, ' . $held . ' held');
        foreach ($applications as $application) {
            $data = $mps->data($application);
            $this->line($application->ref_no . ' | akaun ' . $data['noakaunlesen'] . ' | ' . $data['tarikh'] . ' | ' . $data['alasan_pembatalan']);
        }

        if ($this->option('dry-run')) {
            return 0;
        }
        if (!$mps->enabled()) {
            $this->error('Only runs when APP_ENV=production. Use --dry-run to preview.');
            return 1;
        }
        if ($applications->isEmpty() || !$this->confirm('Cancel them in MPS now? There is no API to undo this.')) {
            return 0;
        }

        $sent     = 0;
        $failed   = 0;
        $in_a_row = 0;
        foreach ($applications as $application) {
            if ($mps->send($application)) {
                $sent++;
                $in_a_row = 0;
                $this->info($application->ref_no . ' | cancelled');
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

        $this->info('Cancelled ' . $sent . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }
}
