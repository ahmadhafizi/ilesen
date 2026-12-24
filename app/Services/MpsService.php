<?php

namespace App\Services;

abstract class MpsService
{
    protected const API_URL      = 'https://apisim.mps.gov.my/api/';
    protected const TIMEOUT      = 30;
    protected const LOCK         = 'mps-license';
    protected const LOCK_SECONDS = 180;
    protected const MAX_SSM      = 15;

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
