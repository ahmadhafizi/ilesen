<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\Renew;
use Illuminate\Support\Facades\Cache;

class MpsRenewal extends MpsService
{
    public const LICENSE = 'pembaharuan lesen perniagaan';
    public const PERMIT  = 'pembaharuan permit penjaja';

    public function send(Payment $payment)
    {
        if (!$this->enabled() || !in_array($payment->type, [self::LICENSE, self::PERMIT]) || $payment->status != 1) {
            return false;
        }

        try {
            return Cache::lock(self::LOCK, self::LOCK_SECONDS)->block(15, function () use ($payment) {
                $payment->refresh();
                if ($payment->mps_status == 'success') {
                    return true;
                }

                $problem = $this->problem($payment);
                if ($problem) {
                    \Log::warning('MPS API pembaharuan tidak dihantar', ['payment' => $payment->ref_no, 'sebab' => $problem]);
                    return false;
                }

                $record = $this->record($payment);
                return $this->saveReceipt($payment, $record->account_no, $record->ref_no);
            });
        } catch (\Throwable $ex) {
            $this->failed($ex);
            \Log::error('MPS API gagal', [
                'payment' => $payment->ref_no,
                'error'   => get_class($ex) . ': ' . $ex->getMessage(),
            ]);
            return false;
        }
    }

    public function problem(Payment $payment)
    {
        if ($this->manualProblem($payment)) {
            return $this->manualProblem($payment);
        }

        $record = $this->record($payment);
        $name   = $payment->type == self::PERMIT ? 'permit' : 'lesen';
        if (empty($record)) {
            return ucfirst($name) . ' tidak dijumpai';
        }
        if (!preg_match('/^[1-9]\d{0,9}$/', (string) $record->account_no)) {
            return 'No akaun ' . $name . ' bukan dari MPS: ' . $record->account_no;
        }
        if ($record->mps_status != 'success') {
            return ucfirst($name) . ' belum dihantar ke MPS';
        }
        return $payment->type == self::PERMIT ? $this->permitProblem($record) : null;
    }

    public function record(Payment $payment)
    {
        $permit = $payment->type == self::PERMIT;
        $renew  = Renew::where('id', $payment->model_id)->where('model_type', $permit ? 'permit' : 'application')->first();
        if (empty($renew)) {
            return null;
        }
        return $permit ? Permit::find($renew->model_id) : Application::find($renew->model_id);
    }

    private function permitProblem(Permit $permit)
    {
        if ($permit->charge_cagaran > 0) {
            return 'Bayaran termasuk cagaran RM' . $permit->charge_cagaran . ', sahkan dengan MPS';
        }
        if (Application::where('account_no', (string) $permit->account_no)->exists()) {
            return 'No akaun ' . $permit->account_no . ' juga digunakan oleh satu lesen, sahkan dengan MPS';
        }
        return null;
    }
}
