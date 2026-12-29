<?php

namespace App\Services;

use App\Http\Controllers\RenewController;
use App\Models\Amendment;
use App\Models\Application;
use App\Models\Payment;
use App\Models\Permit;
use Illuminate\Support\Arr;

class MpsPaymentSender
{
    private $previews = [];

    public function preview(Payment $payment)
    {
        try {
            $requests = $this->requests($payment);
        } catch (\Throwable $ex) {
            return ['error' => 'Maklumat tidak lengkap dalam iLesen', 'requests' => []];
        }

        return ['error' => null, 'requests' => array_map(function ($data) {
            unset($data['token']);
            return Arr::dot($data);
        }, $requests)];
    }

    private function requests(Payment $payment)
    {
        $class = $this->serviceClass($payment) ?? MpsRenewal::class;
        $mps   = $this->previews[$class] = $this->previews[$class] ?? app($class);

        if ($mps instanceof MpsPermit) {
            return $mps->preview(Permit::findOrFail($payment->model_id), $payment);
        }

        $record     = $mps instanceof MpsRenewal ? $mps->record($payment) : Application::find($payment->application_id);
        $account_no = $record && $record->mps_status == 'success' ? $record->account_no : '';
        $requests   = [];
        if ($mps instanceof MpsLicense && $record && !$this->sentBefore($payment)) {
            $requests['savelesen'] = $mps->preview($record, $payment);
        }
        if ($mps instanceof MpsAmendment && $record) {
            $amendment = Amendment::find($payment->amendment_id);
            $changes   = $amendment ? $mps->requests($amendment, $record, $payment) : [];
            foreach ($changes as $i => $change) {
                $requests['savepinda' . (count($changes) > 1 ? ' ' . ($i + 1) : '')] = ['noakaunlesen' => (string) $account_no] + $change;
            }
        }
        $requests['saveresit'] = $mps->receiptData($payment, $account_no);
        return $requests;
    }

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

    public function reason(Payment $payment)
    {
        if ($payment->mps_status == 'success') {
            return $this->cagaranReason($payment);
        }
        $problem = $this->problem($payment);
        if ($problem) {
            return $problem;
        }
        return $payment->mps_message ? 'Jawapan MPS: ' . $payment->mps_message : null;
    }

    private function cagaranReason(Payment $payment)
    {
        $permit = $payment->type == MpsPermit::COMPLETE ? Permit::find($payment->model_id) : null;
        $mps    = app(MpsPermit::class);
        if (empty($permit) || !$mps->needsCagaran($permit)) {
            return null;
        }
        $problem = $mps->cagaranProblem($permit);
        return $problem ? 'Cagaran: ' . $problem : null;
    }

    public function problem(Payment $payment)
    {
        if ($payment->status != 1) {
            return 'Bayaran ini tidak berjaya di bank.';
        }
        if ($payment->mps_manual_status == MpsManualRecord::PENDING) {
            return 'Menunggu pengesahan rekod manual. Sahkan atau batalkan rekod manual dahulu.';
        }
        if ($payment->type == RenewController::EXTENSION_PAYMENT_TYPE) {
            return 'MPS belum menyediakan API untuk bayaran lanjut tempoh lesen sementara.';
        }

        $mps = $this->service($payment);
        if (empty($mps)) {
            return 'Jenis bayaran ini belum boleh dihantar ke MPS: ' . $payment->type;
        }

        $sent = $this->sentBefore($payment);
        if ($sent && !$this->partPayment($payment)) {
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
        $class = $this->serviceClass($payment);
        return $class ? app($class) : null;
    }

    private function serviceClass(Payment $payment)
    {
        return [
            MpsLicense::PAYMENT_TYPE   => MpsLicense::class,
            MpsAmendment::PAYMENT_TYPE => MpsAmendment::class,
            MpsRenewal::LICENSE        => MpsRenewal::class,
            MpsRenewal::PERMIT         => MpsRenewal::class,
            MpsPermit::PROCESSING      => MpsPermit::class,
            MpsPermit::COMPLETE        => MpsPermit::class,
        ][$payment->type] ?? null;
    }

    public function sentBefore(Payment $payment)
    {
        $keys = $payment->type == MpsAmendment::PAYMENT_TYPE ? ['amendment_id'] : ['application_id', 'model_id'];
        $keys = array_filter($payment->only($keys));
        if (empty($keys)) {
            return null;
        }
        return Payment::where('type', $payment->type)->where($keys)->where('id', '!=', $payment->id)
            ->where('status', 1)->where('mps_status', 'success')->first();
    }

    private function partPayment(Payment $payment)
    {
        if ($payment->type != MpsLicense::PAYMENT_TYPE) {
            return false;
        }
        $total = Application::where('id', $payment->application_id)->value('total_price');
        $paid  = Payment::where('type', $payment->type)->where('application_id', $payment->application_id)
            ->where('status', 1)->sum('amount');
        return round($paid, 2) == round($total, 2);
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
