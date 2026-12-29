<?php

namespace App\Services;

use App\Http\Controllers\RenewController;
use App\Models\Amendment;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Permit;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MpsManualRecord extends MpsService
{
    public const PENDING   = 'pending';
    public const CONFIRMED = 'confirmed';

    public function problem(Payment $payment)
    {
        if ($payment->status != 1) {
            return 'Bayaran ini tidak berjaya di bank.';
        }
        if ($payment->mps_status == 'success') {
            return 'Bayaran ini sudah dihantar ke MPS.';
        }
        if (app(MpsPaymentSender::class)->sentBefore($payment)) {
            return 'Bayaran berganda. Bayaran lain untuk rekod yang sama sudah dihantar ke MPS.';
        }
        if ($payment->type == MpsPermit::PROCESSING) {
            return $this->permitProblem($payment);
        }

        if ($payment->type == MpsAmendment::PAYMENT_TYPE) {
            $amendment = Amendment::find($payment->amendment_id);
            if ($amendment && $amendment->status != 'success') {
                return 'Pindaan belum selesai.';
            }
            $record = Application::find($payment->application_id);
        } elseif (in_array($payment->type, [RenewController::EXTENSION_PAYMENT_TYPE, MpsRenewal::LICENSE, MpsRenewal::PERMIT])) {
            $record = app(MpsRenewal::class)->record($payment);
        } else {
            return 'No akaun perlu dijana oleh MPS. Bayaran ini hanya boleh dihantar melalui Hantar ke MPS.';
        }

        if (empty($record) || $record->mps_status != 'success' || !preg_match('/^[1-9]\d{0,11}$/', (string) $record->account_no)) {
            return 'Lesen atau permit ini belum ada no akaun MPS.';
        }
        return null;
    }

    public function generate(Payment $payment, $user_id)
    {
        return $this->change($payment, function () use ($payment, $user_id) {
            if ($payment->mps_manual_status == self::PENDING) {
                return null;
            }
            $problem = $this->problem($payment);
            if ($problem) {
                return $problem;
            }
            $payment->mps_noresit = $payment->mps_noresit ?: Payment::receiptNo();
            $this->mark($payment, self::PENDING, $user_id);
            return null;
        });
    }

    public function confirm(Payment $payment, $user_id)
    {
        return $this->change($payment, function () use ($payment, $user_id) {
            if ($payment->mps_manual_status != self::PENDING || empty($payment->mps_noresit)) {
                return 'Sila jana no resit dahulu.';
            }
            $problem = $this->problem($payment);
            if ($problem) {
                return $problem;
            }
            DB::transaction(function () use ($payment, $user_id) {
                if ($payment->type == MpsAmendment::PAYMENT_TYPE) {
                    Amendment::where('id', $payment->amendment_id)->update(['mps_status' => 'success']);
                }
                $payment->mps_status  = 'success';
                $payment->mps_message = 'Direkod secara manual';
                $this->mark($payment, self::CONFIRMED, $user_id);
            });
            return null;
        });
    }

    public function cancel(Payment $payment)
    {
        return $this->change($payment, function () use ($payment) {
            if ($payment->mps_manual_status != self::PENDING) {
                return 'Tiada rekod manual yang sedang menunggu.';
            }
            $this->mark($payment, null, null);
            return null;
        });
    }

    private function change(Payment $payment, callable $callback)
    {
        try {
            return Cache::lock(self::LOCK, self::LOCK_SECONDS)->block(15, function () use ($payment, $callback) {
                $payment->refresh();
                return $callback();
            });
        } catch (LockTimeoutException $ex) {
            return 'Data lain sedang dihantar ke MPS. Sila cuba sebentar lagi.';
        }
    }

    private function mark(Payment $payment, $status, $user_id)
    {
        $payment->mps_manual_status = $status;
        $payment->mps_manual_by     = $user_id;
        $payment->mps_manual_at     = $status ? now() : null;
        $payment->save();
        \Log::info('MPS rekod manual', ['payment' => $payment->ref_no, 'resit' => $payment->mps_noresit, 'status' => $status ?: 'batal', 'user' => auth()->id()]);
    }

    private function permitProblem(Payment $payment)
    {
        $permit = Permit::find($payment->model_id);
        if (empty($permit) || $permit->status != 'rejected') {
            return 'No akaun perlu dijana oleh MPS. Yuran proses dihantar bersama permit selepas bayaran permit dibuat.';
        }
        if (Payment::where('type', MpsPermit::COMPLETE)->where('model_id', $permit->id)->where('status', 1)->exists()) {
            return 'Permit ditolak selepas bayaran permit dibuat. Sila semak dahulu.';
        }
        return null;
    }
}
