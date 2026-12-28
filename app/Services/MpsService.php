<?php

namespace App\Services;

use App\Models\Payment;

abstract class MpsService
{
    protected const API_URL      = 'https://apisim.mps.gov.my/api/';
    protected const TIMEOUT      = 30;
    protected const LOCK         = 'mps-license';
    protected const LOCK_SECONDS = 180;
    protected const MAX_SSM      = 15;
    protected const RECEIPT_KEY  = 'L3S3NO32O2G_';

    public function enabled()
    {
        return app()->environment('production');
    }

    protected function post($endpoint, array $data, $ref_no, $multipart = false)
    {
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

        return is_array($result) ? $result : [];
    }

    protected function saveReceipt(Payment $payment, $account_no, $ref_no)
    {
        if (empty($payment->mps_noresit)) {
            $payment->mps_noresit = Payment::receiptNo();
            $payment->save();
        }

        $paid_at = strtotime($payment->transaction_time);
        $payload = 'L' . $account_no . '#' . $payment->amount . '_L3S3N_' . $payment->mps_noresit;
        $data    = [
            'datePayment' => date('Y-m-d', $paid_at),
            'timePayment' => date('H:i:s', $paid_at),
            'noakaun'     => (string) $account_no,
            'amnt'        => (string) $payment->amount,
            'rstno'       => $payment->mps_noresit,
            'refno'       => $payment->ref_no,
            'token'       => hash_hmac('sha256', $payload, self::RECEIPT_KEY),
        ];

        $response             = $this->post('ilesen/saveresit', $data, $ref_no, true);
        $payment->mps_status  = $response['status'] ?? 'error';
        $payment->mps_message = mb_substr($this->text($response['message'] ?? ''), 0, 255);
        $payment->save();

        return $payment->mps_status == 'success';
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
