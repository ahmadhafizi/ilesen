<?php

namespace App\Services;

use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\License;
use App\Models\Payment;
use App\Models\Requestor;
use App\Models\StoreSign;
use Exception;
use Illuminate\Support\Facades\Cache;

class MpsAmendment extends MpsService
{
    public const PAYMENT_TYPE = 'pindaan lesen perniagaan';

    private const AMENDMENT_KEY = 'S4V3PIND4L3S3N2026';
    private const PROCESS_CODE  = '00-000-03';
    private const CHARGE_CODE   = '00-000-09';
    private const SIGN_CODE     = '27-002-01';
    private const TYPE_COMPANY  = '1';
    private const TYPE_OWNER    = '2';
    private const TYPE_ACTIVITY = '3';
    private const TYPE_SIGN     = '4';

    private $force = false;

    public function force()
    {
        $this->force = true;
        return $this;
    }

    public function send(Payment $payment)
    {
        if (!$this->enabled() || $payment->type != self::PAYMENT_TYPE || $payment->status != 1) {
            return false;
        }

        try {
            return Cache::lock(self::LOCK, self::LOCK_SECONDS)->block(15, function () use ($payment) {
                Amendment::whereNull('mps_bills')->exists();
                $payment->refresh();

                $problem = $this->problem($payment);
                if ($problem) {
                    \Log::warning('MPS API pindaan tidak dihantar', ['payment' => $payment->ref_no, 'sebab' => $problem]);
                    return false;
                }

                $amendment   = Amendment::find($payment->amendment_id);
                $application = Application::findOrFail($payment->application_id);
                if ($amendment && $amendment->mps_status != 'success' && !$this->sendAmendment($amendment, $application, $payment)) {
                    return false;
                }
                return $payment->mps_status == 'success' || $this->saveReceipt($payment, $application->account_no, $application->ref_no);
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

    public function isDone(Payment $payment)
    {
        $amendment = Amendment::find($payment->amendment_id);
        return $payment->mps_status == 'success' && (empty($amendment) || $amendment->mps_status == 'success');
    }

    public function problem(Payment $payment)
    {
        if ($this->manualProblem($payment)) {
            return $this->manualProblem($payment);
        }

        $amendment = Amendment::find($payment->amendment_id);
        if ($amendment && $amendment->mps_status == 'success') {
            return null;
        }
        if ($amendment && $amendment->status != 'success') {
            return 'Pindaan belum selesai';
        }

        $application = Application::find($payment->application_id);
        if (empty($application) || $application->mps_status != 'success') {
            return 'Lesen belum dihantar ke MPS';
        }
        if (!preg_match('/^[1-9]\d{0,11}$/', (string) $application->account_no)) {
            return 'No akaun lesen tidak sah: ' . $application->account_no;
        }
        if (empty($amendment)) {
            return null;
        }
        if (empty($amendment->mps_bills)) {
            $sent_at = $this->licenseSentAt($application);
            if (empty($sent_at)) {
                return 'Tarikh lesen dihantar ke MPS tidak diketahui';
            }
            if (!$this->force && $sent_at > $this->paidAt($payment) && $this->inLicense($amendment, $application)) {
                return 'Lesen dihantar ke MPS selepas pindaan, mungkin sudah termasuk pindaan ini';
            }
        }

        try {
            $requests = $this->requests($amendment, $application, $payment);
        } catch (Exception $ex) {
            return $ex->getMessage();
        }
        return $this->requestProblem($requests, $payment);
    }

    public function requests(Amendment $amendment, Application $application, Payment $payment)
    {
        $changes = [];
        $process = 0;
        foreach (AmendmentItem::where('amendment_id', $amendment->id)->orderBy('id')->get() as $item) {
            switch ($item->type) {
                case 'charge':
                    $process += $item->total_price;
                    break;
                case 'company':
                    $changes[] = $this->companyChange($item, $application);
                    break;
                case 'ownership':
                    $changes[] = $this->ownerChange($item, $application);
                    break;
                case 'activity':
                    $changes = array_merge($changes, $this->activityChanges($item));
                    break;
                case 'kakilima':
                    $changes = array_merge($changes, $this->kakilimaChanges($item));
                    break;
                case 'store_sign':
                    $changes = array_merge($changes, $this->signChanges($item));
                    break;
                default:
                    throw new Exception('Jenis pindaan tidak dikenali: ' . $item->type);
            }
        }
        if (empty($changes)) {
            throw new Exception('Tiada perubahan untuk dihantar');
        }

        $requests = [];
        foreach ($changes as $i => $change) {
            $date   = date('Y-m-d H:i:s', $this->paidAt($payment) + $i);
            $charge = $change['charge'] ?? 0;
            unset($change['charge']);
            $requests[] = array_merge(['noakaunlesen' => (string) $application->account_no, 'tarikh' => $date], $change, [
                'fi_proses'      => $this->money($i == 0 ? $process : 0),
                'kod_fi_process' => self::PROCESS_CODE,
                'fi_pindaan'     => $this->money($charge),
                'kod_fi_pindaan' => self::CHARGE_CODE,
                'token'          => hash_hmac('sha256', $application->account_no . self::AMENDMENT_KEY . $date, self::AMENDMENT_KEY),
            ]);
        }
        return $requests;
    }

    private function requestProblem(array $requests, Payment $payment)
    {
        $total = 0;
        foreach ($requests as $request) {
            $total += $request['fi_proses'] + $request['fi_pindaan'] + ($request['hargaAktiviti'] ?? 0);
            if (in_array($request['jenis'], [self::TYPE_COMPANY, self::TYPE_OWNER]) && $request['fi_pindaan'] <= 0) {
                return 'Caj pindaan RM0.00';
            }
            if ($request['jenis'] == self::TYPE_COMPANY && ($request['nama_syarikat'] === '' || $request['ssm'] === '')) {
                return 'Nama syarikat atau No SSM tiada';
            }
            if ($request['jenis'] == self::TYPE_OWNER) {
                if ($request['nama_pemohon'] === '' || $request['ic_pemohon'] === '') {
                    return 'Nama atau No KP pemohon tiada';
                }
                if (!filter_var($request['email_pemohon'], FILTER_VALIDATE_EMAIL) || strlen($request['email_pemohon']) > 50) {
                    return 'Emel pemohon tidak sah';
                }
                if (!preg_match('/^\d{8,11}$/', $request['notel_pemohon'])) {
                    return 'No telefon pemohon tidak sah';
                }
            }
            if ($request['jenis'] == self::TYPE_SIGN && !preg_match('/^(?=.*[1-9])\d{1,6}(\.\d{1,4})?$/', $request['saizIklan'])) {
                return 'Saiz papan iklan tidak sah: ' . $request['saizIklan'];
            }
        }
        if (abs($total - $payment->amount) >= 0.01) {
            return 'Jumlah bayaran RM' . $this->money($payment->amount) . ' tidak sama dengan jumlah pindaan RM' . $this->money($total);
        }

        return null;
    }

    private function sendAmendment(Amendment $amendment, Application $application, Payment $payment)
    {
        $bills = json_decode((string) $amendment->mps_bills, true) ?: [];
        foreach ($this->requests($amendment, $application, $payment) as $i => $request) {
            if (array_key_exists($i, $bills)) {
                continue;
            }
            $response = $this->post('permitlesen/savepinda', $request, $application->ref_no, true);
            if (($response['status'] ?? null) != 'success' && ($response['kod'] ?? null) != 'DUPLICATE') {
                return false;
            }
            $bills[$i]            = $response['nobill'] ?? '';
            $amendment->mps_bills = json_encode($bills);
            $amendment->save();
        }

        $amendment->mps_status = 'success';
        return $amendment->save();
    }

    private function companyChange(AmendmentItem $item, Application $application)
    {
        $data = json_decode($item->data, true);
        return [
            'jenis'         => self::TYPE_COMPANY,
            'nama_syarikat' => $this->upper($data['name'] ?? $application->name, 80),
            'ssm'           => $this->upper(preg_replace('/[^A-Za-z0-9-]/', '', $this->ssmNo($data['ssm_no'] ?? $application->ssm_no)), self::MAX_SSM),
            'charge'        => $item->total_price,
        ];
    }

    private function ownerChange(AmendmentItem $item, Application $application)
    {
        $data      = json_decode($item->data, true);
        $requestor = Requestor::where('application_id', $application->id)->firstOrFail();
        return [
            'jenis'         => self::TYPE_OWNER,
            'nama_pemohon'  => $this->upper($data['requestor_name'] ?? $requestor->name, 80),
            'ic_pemohon'    => $this->limit(preg_replace('/[^A-Za-z0-9-]/', '', $data['requestor_ic_no'] ?? $requestor->ic_no), 14),
            'email_pemohon' => trim($data['requestor_email'] ?? $requestor->email),
            'notel_pemohon' => substr($data['requestor_phone'] ?? $requestor->phone, 2),
            'charge'        => $item->total_price,
        ];
    }

    private function activityChanges(AmendmentItem $item)
    {
        $changes = [];
        foreach ($this->lines($item) as $line) {
            foreach ($line['activity'] ?? [] as $activity) {
                if (empty($activity['size'])) {
                    continue;
                }
                $size    = (int) $activity['size'];
                $name    = $activity['activity'];
                $license = License::where('activity_desc', $name == 'PEJABAT URUSAN' ? $name : $line['activity_desc'])
                    ->when($name != 'MENIAGA' && $name != 'PEJABAT URUSAN', function ($query) use ($name) {
                        $query->where('activity', $name);
                    })
                    ->where('min_size', '<=', $size)
                    ->where('max_size', '>=', $size)
                    ->first();
                $changes[] = $this->activityChange($license, $line['activity_desc']);
            }
        }
        return $changes;
    }

    private function kakilimaChanges(AmendmentItem $item)
    {
        return array_map(function ($code) {
            return $this->activityChange(License::where('activity_code', $code)->first(), $code);
        }, array_values($this->lines($item)));
    }

    private function activityChange($license, $name)
    {
        if (empty($license)) {
            throw new Exception('Aktiviti tidak dijumpai: ' . $name);
        }
        return [
            'jenis'         => self::TYPE_ACTIVITY,
            'kodAktiviti'   => $license->activity_code,
            'hargaAktiviti' => $this->money($license->amount),
        ];
    }

    private function signChanges(AmendmentItem $item)
    {
        return array_map(function ($sign) {
            return [
                'jenis'         => self::TYPE_SIGN,
                'kodAktiviti'   => self::SIGN_CODE,
                'hargaAktiviti' => $this->money($sign['price']),
                'saizIklan'     => trim((string) $sign['size']),
            ];
        }, array_values($this->lines($item)));
    }

    private function lines(AmendmentItem $item)
    {
        $data = json_decode($item->data, true);
        return (is_string($data) ? json_decode($data, true) : $data) ?: [];
    }

    protected function limit($value, $length)
    {
        return mb_strcut((string) $value, 0, $length, 'UTF-8');
    }

    private function upper($value, $length)
    {
        return $this->limit(mb_strtoupper(trim((string) $value)), $length);
    }

    private function money($value)
    {
        return number_format((float) $value, 2, '.', '');
    }

    private function inLicense(Amendment $amendment, Application $application)
    {
        $items = AmendmentItem::where('amendment_id', $amendment->id)->where('type', '!=', 'charge')->get();
        if ($items->isEmpty() || $items->contains('type', '!=', 'store_sign')) {
            return true;
        }

        $signs = StoreSign::where('application_id', $application->id)->get();
        foreach ($items as $item) {
            foreach ($this->lines($item) as $line) {
                if ($signs->contains(function ($sign) use ($line) {
                    return abs($sign->price - $line['price']) < 0.01 && abs($sign->size - $line['size']) < 0.01;
                })) {
                    return true;
                }
            }
        }
        return false;
    }

    private function licenseSentAt(Application $application)
    {
        $audit = $application->audits()->orderBy('id')->get()->first(function ($audit) {
            return ($audit->new_values['mps_status'] ?? null) == 'success';
        });
        if ($audit) {
            return $audit->created_at->timestamp;
        }

        $receipt = Payment::where('application_id', $application->id)->where('type', MpsLicense::PAYMENT_TYPE)->where('mps_status', 'success')->first();
        return $receipt ? $receipt->updated_at->timestamp : null;
    }

    private function paidAt(Payment $payment)
    {
        return strtotime($payment->transaction_time);
    }
}
