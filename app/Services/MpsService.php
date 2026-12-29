<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

abstract class MpsService
{
    protected const API_URL      = 'https://apisim.mps.gov.my/api/';
    protected const TIMEOUT      = 30;
    protected const LOCK         = 'mps-license';
    protected const LOCK_SECONDS = 180;
    protected const MAX_SSM      = 15;
    protected const RECEIPT_KEY  = 'L3S3NO32O2G_';
    protected const MANUAL       = 'Menunggu pengesahan rekod manual. Sahkan atau batalkan rekod manual dahulu.';

    private $mock  = false;
    private $error = null;

    public function enabled()
    {
        return app()->environment('production') || $this->mock;
    }

    public function mockInLocal()
    {
        $this->mock = app()->environment('local');
        return $this;
    }

    public function manualProblem(Payment $payment)
    {
        return $payment->mps_manual_status == MpsManualRecord::PENDING ? self::MANUAL : null;
    }

    public function error()
    {
        return $this->error;
    }

    protected function failed(\Throwable $ex)
    {
        if ($ex instanceof LockTimeoutException) {
            $this->error = 'Data lain sedang dihantar ke MPS. Sila cuba sebentar lagi.';
        } elseif ($ex instanceof ModelNotFoundException) {
            $this->error = 'Maklumat tidak lengkap dalam iLesen (' . class_basename($ex->getModel()) . ' tidak dijumpai).';
        } else {
            $this->error = 'Ralat sistem iLesen. Sila maklumkan kepada pembangun sistem.';
        }
    }

    protected function post($endpoint, array $data, $ref_no, $multipart = false)
    {
        if (!app()->environment('production')) {
            return $this->mockResponse($endpoint, $data, $ref_no);
        }

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, self::API_URL . $endpoint);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, self::TIMEOUT);
        if ($multipart) {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
        } else {
            curl_setopt($curl, CURLOPT_ENCODING, '');
            curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data, JSON_THROW_ON_ERROR));
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json',
            ]);
        }

        $body   = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error  = curl_error($curl) ?: null;
        curl_close($curl);
        $result = json_decode((string) $body, true);

        $success = is_array($result) && ($result['status'] ?? null) == 'success';
        unset($data['token']);
        \Log::log($success ? 'info' : 'error', 'MPS API ' . basename($endpoint) . ($success ? ' berjaya' : ' gagal'), [
            'application' => $ref_no,
            'http_status' => $status,
            'error'       => $error,
            'response'    => $success ? $result : mb_substr((string) $body, 0, 2000),
            'somedata'    => $data,
        ]);

        $this->error = $success ? null : $this->failureReason($result, $status, $error);
        return is_array($result) ? $result : [];
    }

    private function failureReason($result, $status, $error)
    {
        if ($error) {
            return 'Tidak dapat menghubungi MPS: ' . $error;
        }
        $message = is_array($result) ? $this->text($result['message'] ?? '') : '';
        return $message !== '' ? 'Jawapan MPS: ' . $message : 'MPS tidak memberi jawapan yang sah (HTTP ' . $status . ').';
    }

    private function mockResponse($endpoint, array $data, $ref_no)
    {
        $mock_error = config('app.mps_mock_error');
        $result     = $mock_error ? ['status' => 'failed', 'message' => '[MOCK] ' . $mock_error] : [
            'status'         => 'success',
            'message'        => '[MOCK] Data is successfully saved.',
            'noakaun'        => '99' . rand(100000, 999999),
            'nobill'         => 'MOCK' . rand(1000, 9999),
            'nofail'         => 'MOCK' . rand(1000, 9999),
            'noakauncagaran' => '99' . rand(100000, 999999),
        ];
        unset($data['token']);
        \Log::info('MPS API ' . basename($endpoint) . ' MOCK, tidak dihantar ke MPS', [
            'application' => $ref_no,
            'response'    => $result,
            'somedata'    => $data,
        ]);

        $this->error = $mock_error ? $this->failureReason($result, 200, null) : null;
        return $result;
    }

    protected function saveReceipt(Payment $payment, $account_no, $ref_no)
    {
        if (empty($payment->mps_noresit)) {
            $payment->mps_noresit = Payment::receiptNo();
            $payment->save();
        }

        $response             = $this->post('ilesen/saveresit', $this->receiptData($payment, $account_no), $ref_no, true);
        $payment->mps_status  = $response['status'] ?? 'error';
        $payment->mps_message = mb_substr($this->text($response['message'] ?? ''), 0, 255);
        $payment->save();

        return $payment->mps_status == 'success';
    }

    public function receiptData(Payment $payment, $account_no)
    {
        $paid_at = strtotime($payment->transaction_time);
        $payload = 'L' . $account_no . '#' . $payment->amount . '_L3S3N_' . $payment->mps_noresit;
        return [
            'datePayment' => date('Y-m-d', $paid_at),
            'timePayment' => date('H:i:s', $paid_at),
            'noakaun'     => (string) $account_no,
            'amnt'        => (string) $payment->amount,
            'rstno'       => $payment->mps_noresit,
            'refno'       => $payment->ref_no,
            'token'       => hash_hmac('sha256', $payload, self::RECEIPT_KEY),
        ];
    }

    protected function ssmNo($value)
    {
        $ssm_no = trim(preg_replace('/\p{Cf}/u', '', (string) $value));
        if (preg_match('/\((.*?)\)/', $ssm_no, $bracket)) {
            $ssm_no = preg_match('/\d/', $bracket[1]) ? trim($bracket[1]) : trim(str_replace($bracket[0], '', $ssm_no));
        }
        if (mb_strlen($ssm_no) <= self::MAX_SSM) {
            return $ssm_no;
        }

        if (preg_match('/[A-Z]{0,3}\d{5,9}-[A-Z]\b/i', $ssm_no, $old_number)) {
            return $old_number[0];
        }

        $parts = preg_split('/\s+\/\s+/', $ssm_no, -1, PREG_SPLIT_NO_EMPTY);
        usort($parts, function ($a, $b) {
            return mb_strlen($a) <=> mb_strlen($b);
        });
        return $this->limit(preg_replace('/\s+/', '', $parts[0]), self::MAX_SSM);
    }

    protected function limit($value, $length)
    {
        return mb_substr((string) $value, 0, $length);
    }

    protected function text($value)
    {
        return is_string($value) ? $value : json_encode($value);
    }
}
