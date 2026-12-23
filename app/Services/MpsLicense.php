<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Payment;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Models\Zone;
use Illuminate\Support\Facades\Cache;

class MpsLicense
{
    public const PAYMENT_TYPE = 'lesen baharu perniagaan';
    public const UNKNOWN_CODE = '99999';
    public const MAX_LENGTH   = 80;
    public const MAX_SSM      = 15;

    private const API_URL     = 'https://apisim.mps.gov.my/api/ilesen/';
    private const LICENSE_KEY = '46AE8436894C5';
    private const RECEIPT_KEY = 'L3S3NO32O2G_';
    private const TIMEOUT     = 30;

    private const ABBREVIATIONS = [
        'TMN'    => 'TAMAN',
        'KG'     => 'KAMPUNG',
        'KPG'    => 'KAMPUNG',
        'BDR'    => 'BANDAR',
        'BKT'    => 'BUKIT',
        'SG'     => 'SUNGAI',
        'SRI'    => 'SERI',
        'PERIND' => 'PERINDUSTRIAN',
        'IND'    => 'INDUSTRI',
        'JLN'    => 'JALAN',
        'KAW'    => 'KAWASAN',
    ];

    private $zones;

    public function enabled()
    {
        return app()->environment('production');
    }

    public function send(Payment $payment)
    {
        if (!$this->enabled() || $payment->type != self::PAYMENT_TYPE || $payment->status != 1) {
            return false;
        }

        try {
            return Cache::lock('mps-license', 120)->block(15, function () use ($payment) {
                $payment->refresh();
                $application = Application::findOrFail($payment->application_id);

                if (empty($application->mps_status) && !$this->sendLicense($application, $payment)) {
                    return false;
                }
                if ($payment->mps_status == 'success') {
                    return true;
                }
                return $this->sendReceipt($application, $payment);
            });
        } catch (\Throwable $ex) {
            \Log::error('MPS API gagal', [
                'payment' => $payment->ref_no,
                'error'   => get_class($ex) . ': ' . $ex->getMessage(),
            ]);
            return false;
        }
    }

    public function matchZone(Address $address)
    {
        if ($this->zones === null) {
            $this->zones = Zone::all()->filter(function ($zone) {
                return $this->normalize($zone->street) !== '';
            });
        }

        if (!empty($address->code) && $this->zones->contains('code', $address->code)) {
            return ['zone' => $address->zone, 'code' => $address->code];
        }

        foreach (['district', 'street', 'unit', 'city'] as $field) {
            $text    = ' ' . $this->normalize($address->$field) . ' ';
            $matches = $this->zones->filter(function ($zone) use ($text) {
                return strpos($text, ' ' . $this->normalize($zone->street) . ' ') !== false;
            });
            if ($matches->isEmpty()) {
                continue;
            }

            $longest = $matches->max(function ($zone) {
                return strlen($this->normalize($zone->street));
            });
            $matches = $matches->filter(function ($zone) use ($longest) {
                return strlen($this->normalize($zone->street)) == $longest;
            });
            $match = $matches->firstWhere('zone', $address->zone) ?? $matches->first();

            return ['zone' => $match->zone, 'code' => $match->code];
        }

        return ['zone' => $address->zone, 'code' => self::UNKNOWN_CODE];
    }

    private function sendLicense(Application $application, Payment $payment)
    {
        $address       = Address::where('application_id', $application->id)->where('type', 'business')->firstOrFail();
        $match         = $this->matchZone($address);
        $address->zone = $match['zone'];
        $address->code = $match['code'];
        $address->save();

        if (empty($payment->mps_noresit)) {
            $payment->mps_noresit = Payment::receiptNo();
            $payment->save();
        }

        $data     = $this->licenseData($application, $address, $payment);
        $response = $this->post('savelesen', $data, $application->ref_no);
        if (($response['status'] ?? null) != 'success') {
            return false;
        }

        $application->mps_status = $response['status'];
        $application->account_no = $response['noakaun'];
        $application->series_no  = $response['nobill'];
        $application->file_no    = $response['nofail'];
        return $application->save();
    }

    private function sendReceipt(Application $application, Payment $payment)
    {
        if (empty($payment->mps_noresit)) {
            $payment->mps_noresit = Payment::receiptNo();
            $payment->save();
        }

        $paid_at = strtotime($payment->transaction_time);
        $payload = 'L' . $application->account_no . '#' . $payment->amount . '_L3S3N_' . $payment->mps_noresit;
        $data    = [
            'datePayment' => date('Y-m-d', $paid_at),
            'timePayment' => date('H:i:s', $paid_at),
            'noakaun'     => (string) $application->account_no,
            'amnt'        => (string) $payment->amount,
            'rstno'       => $payment->mps_noresit,
            'refno'       => $payment->ref_no,
            'token'       => hash_hmac('sha256', $payload, self::RECEIPT_KEY),
        ];

        $response             = $this->post('saveresit', $data, $application->ref_no, true);
        $payment->mps_status  = $response['status'] ?? 'error';
        $payment->mps_message = mb_substr($this->text($response['message'] ?? ''), 0, 255);
        $payment->save();

        return $payment->mps_status == 'success';
    }

    private function licenseData(Application $application, Address $address, Payment $payment)
    {
        $requestor = Requestor::where('application_id', $application->id)->firstOrFail();
        $paid_at   = strtotime($payment->transaction_time);
        $ssm_no    = $this->ssmNo($application->ssm_no);
        $token_phone = substr($requestor->phone, strpos($requestor->phone, '6') + 1);

        return [
            'nama'          => strtoupper($requestor->name),
            'alamat'        => $address->unit . ' ' . $address->street,
            'nokp'          => (string) $requestor->ic_no,
            'notel'         => substr($requestor->phone, 2),
            'jantina'       => ($requestor->gender == 'male') ? 'L' : 'P',
            'tkh_lahir'     => $this->birthdate($requestor->ic_no),
            'permastautin'  => $application->is_resident ?: 'yes',
            'unit'          => $this->limit($address->unit),
            'namaJalan'     => $this->limit($address->street),
            'daerah'        => $this->limit($address->district),
            'city'          => $this->limit($address->city),
            'poskod'        => $address->postcode,
            'namaSyarikat'  => $application->name,
            'noSSM'         => $ssm_no,
            'kodjalan'      => $address->code,
            'kodZon'        => $address->zone,
            'emel'          => $requestor->email,
            'aktiviti'      => $this->activities($application, $address),
            'tkhTransaksi'  => date('Y-m-d', $paid_at),
            'masaTransaksi' => date('H:i:s', $paid_at),
            'noRuj'         => $payment->ref_no,
            'noResit'       => $payment->mps_noresit,
            'duration'      => 'H',
            'latitud'       => (string) $address->lat,
            'longitud'      => (string) $address->lng,
            'token'         => hash_hmac('sha256', $ssm_no . self::LICENSE_KEY . $token_phone, self::LICENSE_KEY),
        ];
    }

    private function activities(Application $application, Address $address)
    {
        $activities = [];
        foreach (ApplicationLicense::where('application_id', $application->id)->get() as $application_license) {
            $license      = License::findOrFail($application_license->license_id);
            $activities[] = [
                'kodAktiviti'   => $license->activity_code,
                'hargaAktiviti' => $license->amount,
            ];
        }
        foreach (StoreSign::where('application_id', $application->id)->where('price', '>', 0)->get() as $store_sign) {
            $activities[] = [
                'kodAktiviti'   => '27-002-01',
                'hargaAktiviti' => $store_sign->price,
                'saizIklan'     => $store_sign->size,
            ];
        }
        $activities[] = [
            'kodAktiviti'   => '00-000-02',
            'hargaAktiviti' => ($address->location == 'INDUSTRI') ? '100.00' : '50.00',
        ];
        return $activities;
    }

    private function post($endpoint, array $data, $application_ref_no, $multipart = false)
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
        \Log::log($success ? 'info' : 'error', 'MPS API ' . $endpoint . ($success ? ' berjaya' : ' gagal'), [
            'application' => $application_ref_no,
            'http_status' => $status,
            'error'       => $error,
            'response'    => $success ? $result : mb_substr((string) $body, 0, 2000),
            'somedata'    => $data,
        ]);

        return is_array($result) ? $result : [];
    }

    private function birthdate($ic_no)
    {
        $year = substr($ic_no, 0, 2);
        $year = ($year > date('y')) ? '19' . $year : '20' . $year;
        return date('Y-m-d', strtotime($year . '-' . substr($ic_no, 2, 2) . '-' . substr($ic_no, 4, 2)));
    }

    private function ssmNo($value)
    {
        $ssm_no = trim($value);
        if (preg_match('/\((.*?)\)/', $ssm_no, $bracket) && trim($bracket[1]) !== '') {
            $ssm_no = trim($bracket[1]);
        }
        if (mb_strlen($ssm_no) <= self::MAX_SSM) {
            return $ssm_no;
        }

        $parts = preg_split('/\s+\/\s+/', $ssm_no, -1, PREG_SPLIT_NO_EMPTY);
        usort($parts, function ($a, $b) {
            return mb_strlen($a) <=> mb_strlen($b);
        });
        return mb_substr(preg_replace('/\s+/', '', $parts[0]), 0, self::MAX_SSM);
    }

    private function limit($value)
    {
        return mb_substr((string) $value, 0, self::MAX_LENGTH);
    }

    private function text($value)
    {
        return is_string($value) ? $value : json_encode($value);
    }

    private function normalize($value)
    {
        $words = preg_split('/[^A-Z0-9]+/', strtoupper((string) $value), -1, PREG_SPLIT_NO_EMPTY);
        return implode(' ', array_map(function ($word) {
            return self::ABBREVIATIONS[$word] ?? $word;
        }, $words));
    }
}
