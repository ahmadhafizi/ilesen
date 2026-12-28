<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Renew;
use App\Services\MpsRenewal;
use Illuminate\Console\Command;

class SendMissingRenewals extends Command
{
    protected $signature = 'mps:send-missing-renewals {--dry-run} {--limit=0} {--ref=}';

    protected $description = 'Send receipts of paid licence renewals that are not yet in MPS';

    public function handle(MpsRenewal $mps)
    {
        $limit    = (int) $this->option('limit');
        $payments = collect();
        $held     = 0;

        $candidates = Payment::where('type', MpsRenewal::PAYMENT_TYPE)
            ->where('status', 1)
            ->where(function ($query) {
                $query->whereNull('mps_status')->orWhere('mps_status', '!=', 'success');
            })
            ->when($this->option('ref'), function ($query, $ref) {
                $renews = Renew::where('model_type', 'application')->where(function ($query) use ($ref) {
                    $query->where('ref_no', $ref)->orWhereIn('model_id', Application::where('ref_no', $ref)->pluck('id'));
                })->pluck('id');
                $query->where(function ($query) use ($ref, $renews) {
                    $query->where('ref_no', $ref)->orWhereIn('model_id', $renews);
                });
            })
            ->orderBy('id')
            ->get();

        foreach ($candidates as $payment) {
            $problem = $mps->problem($payment);
            if ($problem) {
                $held++;
                $this->warn($this->name($mps, $payment) . ' | ' . $problem);
                continue;
            }

            $payments->push($payment);
            if ($limit && $payments->count() == $limit) {
                break;
            }
        }

        $this->info($payments->count() . ' renewal receipt(s) to send, RM' . number_format($payments->sum('amount'), 2) . ', ' . $held . ' held');

        if ($this->option('dry-run')) {
            foreach ($payments as $payment) {
                $this->line($this->name($mps, $payment) . ' | akaun ' . $mps->application($payment)->account_no . ' | RM' . $payment->amount);
            }
            return 0;
        }

        if (!$mps->enabled()) {
            $this->error('Only runs when APP_ENV=production. Use --dry-run to preview.');
            return 1;
        }
        if ($payments->isEmpty() || !$this->confirm('Send them to MPS now?')) {
            return 0;
        }

        $sent     = 0;
        $failed   = 0;
        $in_a_row = 0;
        foreach ($payments as $payment) {
            if ($mps->send($payment)) {
                $sent++;
                $in_a_row = 0;
                $this->info($this->name($mps, $payment) . ' | sent');
                continue;
            }

            $failed++;
            $in_a_row++;
            $this->error($this->name($mps, $payment) . ' | failed, see laravel.log');
            if ($in_a_row == 3) {
                $this->error('Stopped after 3 failures in a row');
                break;
            }
        }

        $this->info('Sent ' . $sent . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }

    private function name(MpsRenewal $mps, Payment $payment)
    {
        $application = $mps->application($payment);
        return ($application ? $application->ref_no : '-') . ' | ' . $payment->ref_no;
    }
}
