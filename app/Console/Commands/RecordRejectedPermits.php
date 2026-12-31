<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Models\Permit;
use App\Services\MpsManualRecord;
use App\Services\MpsPermit;
use Illuminate\Console\Command;

class RecordRejectedPermits extends Command
{
    protected $signature = 'mps:record-rejected-permits {--generate} {--confirm} {--from=} {--to=} {--limit=0}';

    protected $description = 'Give rejected permit processing payments a receipt number for manual entry by MPS, then confirm them';

    public function handle(MpsManualRecord $manual)
    {
        $generate = $this->option('generate');
        $confirm  = $this->option('confirm');
        if ($generate && $confirm) {
            $this->error('Use --generate or --confirm, not both.');
            return 1;
        }
        foreach (['from', 'to'] as $option) {
            $date = $this->option($option);
            if ($date !== null && (!($parsed = \DateTime::createFromFormat('!Y-m-d', $date)) || $parsed->format('Y-m-d') !== $date)) {
                $this->error('--' . $option . ' must be a date like 2026-12-31.');
                return 1;
            }
        }

        $payments = $this->payments($confirm)->filter(function ($payment) use ($manual) {
            $problem = $manual->problem($payment);
            if ($problem) {
                $this->warn($payment->ref_no . ' | ' . $problem);
            }
            return $problem === null;
        })->values();
        if ((int) $this->option('limit') > 0) {
            $payments = $payments->take((int) $this->option('limit'));
        }

        $this->info($payments->count() . ' payment(s) to ' . ($confirm ? 'confirm' : 'give a receipt number') . ', RM' . number_format($payments->sum('amount'), 2));

        if (!$generate && !$confirm) {
            foreach ($payments as $payment) {
                $this->line($this->name($payment));
            }
            $this->info('Preview only. Add --generate to give them receipt numbers.');
            return 0;
        }

        $question = $confirm ? 'Has MPS entered all of these manually?' : 'Generate the receipt numbers now?';
        if ($payments->isEmpty() || !$this->confirm($question)) {
            return 0;
        }

        $done   = 0;
        $failed = 0;
        foreach ($payments as $payment) {
            $problem = $confirm ? $manual->confirm($payment, null) : $manual->generate($payment, null);
            if ($problem) {
                $failed++;
                $this->error($this->name($payment) . ' | ' . $problem);
                continue;
            }
            $done++;
            $this->line($this->name($payment) . ' | ' . $payment->mps_noresit);
        }

        $this->info(($confirm ? 'Confirmed ' : 'Generated ') . $done . ', failed ' . $failed);
        return $failed ? 1 : 0;
    }

    protected function payments($confirm)
    {
        return Payment::where('type', MpsPermit::PROCESSING)
            ->where('status', 1)
            ->where(function ($query) {
                $query->whereNull('mps_status')->orWhere('mps_status', '!=', 'success');
            })
            ->when($confirm, function ($query) {
                $query->where('mps_manual_status', MpsManualRecord::PENDING);
            }, function ($query) {
                $query->whereNull('mps_manual_status');
            })
            ->whereIn('model_id', Permit::where('status', 'rejected')->select('id'))
            ->when($this->option('from'), function ($query, $date) {
                $query->where('transaction_time', '>=', str_replace('-', '', $date) . '000000');
            })
            ->when($this->option('to'), function ($query, $date) {
                $query->where('transaction_time', '<=', str_replace('-', '', $date) . '235959');
            })
            ->orderBy('transaction_time')
            ->orderBy('id')
            ->get();
    }

    protected function name(Payment $payment)
    {
        return date('d-m-Y', strtotime($payment->transaction_time)) . ' | ' . $payment->ref_no . ' | RM' . $payment->amount;
    }
}
