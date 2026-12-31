<?php

namespace App\Console\Commands;

use App\Http\Controllers\RenewController;
use App\Models\Payment;
use App\Services\MpsManualRecord;
use App\Services\MpsRenewal;

class RecordRenewals extends RecordRejectedPermits
{
    private const TYPES = [
        'permit' => MpsRenewal::PERMIT,
        'lanjut' => RenewController::EXTENSION_PAYMENT_TYPE,
    ];

    protected $signature = 'mps:record-renewals {--type=} {--generate} {--confirm} {--from=} {--to=} {--limit=0}';

    protected $description = 'Give permit renewal and lanjut tempoh payments a receipt number for manual entry by MPS, then confirm them';

    public function handle(MpsManualRecord $manual)
    {
        if ($this->option('type') !== null && !isset(self::TYPES[$this->option('type')])) {
            $this->error('--type must be permit or lanjut.');
            return 1;
        }
        return parent::handle($manual);
    }

    protected function payments($confirm)
    {
        return Payment::whereIn('type', $this->option('type') ? [self::TYPES[$this->option('type')]] : array_values(self::TYPES))
            ->where('status', 1)
            ->where(function ($query) {
                $query->whereNull('mps_status')->orWhere('mps_status', '!=', 'success');
            })
            ->when($confirm, function ($query) {
                $query->where('mps_manual_status', MpsManualRecord::PENDING);
            }, function ($query) {
                $query->whereNull('mps_manual_status');
            })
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
        $record = app(MpsRenewal::class)->record($payment);
        return parent::name($payment) . ' | ' . array_search($payment->type, self::TYPES) . ' | akaun ' . ($record->account_no ?? '-');
    }
}
