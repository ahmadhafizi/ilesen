<?php

namespace App\Console\Commands;

use App\Models\Amendment;
use App\Models\Application;
use App\Models\Payment;
use App\Services\MpsAmendment;
use App\Services\MpsManualRecord;
use Illuminate\Console\Command;

class SendMissingAmendments extends Command
{
    protected $signature = 'mps:send-missing-amendments {--dry-run} {--limit=0} {--ref=} {--force : Also send amendments held because the licence was sent later, and cancel their pending manual record}';

    protected $description = 'Send paid amendments (pindaan) that are not yet in MPS';

    public function handle(MpsAmendment $mps, MpsManualRecord $manual)
    {
        $force = $this->option('force');
        if ($force) {
            $mps->force();
        }
        $dry_run  = $this->option('dry-run');
        $limit    = (int) $this->option('limit');
        $payments = collect();
        $held     = 0;

        $candidates = Payment::where('type', MpsAmendment::PAYMENT_TYPE)
            ->where('status', 1)
            ->when($this->option('ref'), function ($query, $ref) {
                $query->where(function ($query) use ($ref) {
                    $query->where('ref_no', $ref)->orWhereIn('amendment_id', Amendment::where('ref_no', $ref)->pluck('id'));
                });
            })
            ->orderBy('id')
            ->get();

        foreach ($candidates as $payment) {
            if ($mps->isDone($payment)) {
                continue;
            }

            $checked = clone $payment;
            if ($force && $payment->mps_manual_status == MpsManualRecord::PENDING) {
                $checked->mps_manual_status = null;
            }
            $problem = $mps->problem($checked);
            if ($problem) {
                $held++;
                $this->warn($this->name($payment) . ' | ' . $problem);
                continue;
            }

            $payments->push($payment);
            if ($limit && $payments->count() == $limit) {
                break;
            }
        }

        $this->info($payments->count() . ' pindaan to send, ' . $held . ' held');

        if ($dry_run) {
            foreach ($payments as $payment) {
                $this->preview($mps, $payment);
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
            if ($force && $payment->mps_manual_status == MpsManualRecord::PENDING) {
                $manual->cancel($payment);
            }
            if ($mps->send($payment)) {
                $sent++;
                $in_a_row = 0;
                $this->info($this->name($payment) . ' | sent');
                continue;
            }

            $failed++;
            $in_a_row++;
            $this->error($this->name($payment) . ' | failed, see laravel.log');
            if ($in_a_row == 3) {
                $this->error('Stopped after 3 failures in a row');
                break;
            }
        }

        $this->info('Sent ' . $sent . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }

    private function name(Payment $payment)
    {
        return Amendment::where('id', $payment->amendment_id)->value('ref_no') ?? $payment->ref_no;
    }

    private function preview(MpsAmendment $mps, Payment $payment)
    {
        $amendment   = Amendment::find($payment->amendment_id);
        $application = Application::find($payment->application_id);
        $this->line($this->name($payment) . ' | akaun ' . $application->account_no . ' | resit RM' . $payment->amount . ($amendment ? '' : ' sahaja'));
        if (empty($amendment)) {
            return;
        }
        foreach ($mps->requests($amendment, $application, $payment) as $request) {
            $this->line('    jenis ' . $request['jenis'] . ' | ' . ($request['kodAktiviti'] ?? '-') . ' RM' . ($request['hargaAktiviti'] ?? '0.00') . ' | proses RM' . $request['fi_proses'] . ' | pindaan RM' . $request['fi_pindaan']);
        }
    }
}
