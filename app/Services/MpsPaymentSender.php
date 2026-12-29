<?php

namespace App\Services;

use App\Http\Controllers\RenewController;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Permit;

class MpsPaymentSender
{
    public function send(Payment $payment)
    {
        $payment->refresh();
        if ($payment->mps_status == 'success') {
            return null;
        }

        $problem = $this->problem($payment);
        if ($problem) {
            return $problem;
        }

        $mps    = $this->service($payment)->mockInLocal();
        $record = $mps instanceof MpsPermit ? Permit::findOrFail($payment->model_id) : $payment;
        $mps->send($record);

        $payment->refresh();
        if ($payment->mps_status == 'success') {
            return null;
        }
        return $mps->error() ?: 'Bayaran tidak dihantar. Sila maklumkan kepada pembangun sistem.';
    }

    public function problem(Payment $payment)
    {
        if ($payment->status != 1) {
            return 'Bayaran ini tidak berjaya di bank.';
        }
        if ($payment->type == RenewController::EXTENSION_PAYMENT_TYPE) {
            return 'MPS belum menyediakan API untuk bayaran lanjut tempoh lesen sementara.';
        }

        $mps = $this->service($payment);
        if (empty($mps)) {
            return 'Jenis bayaran ini belum boleh dihantar ke MPS: ' . $payment->type;
        }

        $sent = $this->sentBefore($payment);
        if ($sent) {
            return 'Bayaran berganda. Bayaran ' . $sent->ref_no . ' untuk rekod yang sama sudah dihantar ke MPS (resit ' . $sent->mps_noresit . '). Sila semak sama ada bayaran ini perlu dipulangkan.';
        }

        if ($mps instanceof MpsLicense) {
            return $this->licenseProblem($payment);
        }
        if ($mps instanceof MpsPermit) {
            return $this->permitProblem($mps, $payment);
        }
        return $mps->problem($payment);
    }

    private function service(Payment $payment)
    {
        $services = [
            MpsLicense::PAYMENT_TYPE   => MpsLicense::class,
            MpsAmendment::PAYMENT_TYPE => MpsAmendment::class,
            MpsRenewal::LICENSE        => MpsRenewal::class,
            MpsRenewal::PERMIT         => MpsRenewal::class,
            MpsPermit::PROCESSING      => MpsPermit::class,
            MpsPermit::COMPLETE        => MpsPermit::class,
        ];
        return isset($services[$payment->type]) ? app($services[$payment->type]) : null;
    }

    private function sentBefore(Payment $payment)
    {
        $keys = $payment->type == MpsAmendment::PAYMENT_TYPE ? ['amendment_id'] : ['application_id', 'model_id'];
        $keys = array_filter($payment->only($keys));
        if (empty($keys)) {
            return null;
        }
        return Payment::where('type', $payment->type)->where($keys)->where('id', '!=', $payment->id)
            ->where('status', 1)->where('mps_status', 'success')->first();
    }

    private function licenseProblem(Payment $payment)
    {
        $application = Application::find($payment->application_id);
        if (empty($application)) {
            return 'Permohonan lesen tidak dijumpai.';
        }
        if ($application->status == 'terminated') {
            return 'Lesen ini sudah dibatalkan sebelum dihantar ke MPS.';
        }
        if (strtolower($application->status) != 'success') {
            return 'Bayaran sudah diterima tetapi permohonan lesen belum lengkap (status: ' . $application->status . ').';
        }
        return null;
    }

    private function permitProblem(MpsPermit $mps, Payment $payment)
    {
        $permit = Permit::find($payment->model_id);
        if (empty($permit)) {
            return 'Permohonan permit tidak dijumpai.';
        }
        if ($permit->status == 'rejected') {
            return 'Permohonan permit ditolak. MPS belum menyediakan API untuk bayaran permohonan yang ditolak.';
        }
        if ($permit->status != 'success') {
            $paid = Payment::where('type', MpsPermit::COMPLETE)->where('model_id', $permit->id)->where('status', 1)->exists();
            return $paid
                ? 'Permit sudah dibayar penuh tetapi belum ditanda selesai dalam iLesen (status: ' . $permit->status . ').'
                : 'Permohonan permit belum selesai (status: ' . $permit->status . '). Yuran proses dihantar bersama permit selepas bayaran permit dibuat.';
        }
        return $mps->problem($permit);
    }
}
