<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Payment;
use App\Models\Renew;
use Illuminate\Support\Facades\Cache;

class MpsRenewal extends MpsService
{
    public const PAYMENT_TYPE = 'pembaharuan lesen perniagaan';

    public function send(Payment $payment)
    {
        if (!$this->enabled() || $payment->type != self::PAYMENT_TYPE || $payment->status != 1) {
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

                $application = $this->application($payment);
                return $this->saveReceipt($payment, $application->account_no, $application->ref_no);
            });
        } catch (\Throwable $ex) {
            \Log::error('MPS API gagal', [
                'payment' => $payment->ref_no,
                'error'   => get_class($ex) . ': ' . $ex->getMessage(),
            ]);
            return false;
        }
    }

    public function problem(Payment $payment)
    {
        $application = $this->application($payment);
        if (empty($application)) {
            return 'Lesen tidak dijumpai';
        }
        if (!preg_match('/^[1-9]\d{0,9}$/', (string) $application->account_no)) {
            return 'No akaun lesen bukan dari MPS: ' . $application->account_no;
        }
        if ($application->mps_status != 'success') {
            return 'Lesen belum dihantar ke MPS';
        }
        return null;
    }

    public function application(Payment $payment)
    {
        $renew = Renew::where('id', $payment->model_id)->where('model_type', 'application')->first();
        return $renew ? Application::find($renew->model_id) : null;
    }
}
