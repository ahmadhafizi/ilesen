<?php

namespace App\Services;

use App\Models\Address;
use App\Models\FilePermitDocument;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class MpsPermit extends MpsService
{
    public const PROCESSING = 'permit penjaja processing';
    public const COMPLETE   = 'permit penjaja complete';

    private const PERMIT_KEY   = 'P3RM1TL35EN2026';
    private const CAGARAN_KEY  = 'L3S3N2o26_C4G4RAN';
    private const CAGARAN_CODE = 'C014';
    private const KHEMAH_CODE  = '11131';

    private const PROMOTION_TYPES = [4, 5];
    private const FESTIVAL_TYPE   = 6;

    private const ZONES = [
        'SELAYANG' => '1',
        'GOMBAK'   => '2',
        'KEPONG'   => '3',
        'RAWANG'   => '4',
    ];

    private const OUTDOOR_CODES = ['LP09', '11030'];

    private const FESTIVALS = [
        '11190' => '/TAHUN BARU CINA|CHINESE NEW YEAR|\bCNY\b/',
        '11191' => '/DEEPAVALL?I|DIWALI/',
        '11192' => '/HARI RAYA(?! (DEEPAVALL?I|DIWALI|CINA))|AIDILFITRI|AIDILADHA|RAMADH?AN/',
        '11193' => '/THAIPUSAM/',
    ];

    public const BANK_NAMES = [
        'PHBMMYKL' => 'Affin Bank / Affin Islamic Bank',
        'RJHIMYKL' => 'Al Rajhi Bank',
        'MFBBMYKL' => 'Alliance Bank / Alliance Islamic Bank',
        'ARBKMYKL' => 'AmBank / AmBank Islamic',
        'BIMBMYKL' => 'Bank Islam',
        'BMMBMYKL' => 'Bank Muamalat',
        'BOFAMY2X' => 'Bank of America',
        'BKCHMYKL' => 'Bank of China',
        'BOTKMYKX' => 'Bank of Tokyo-Mitsubishi UFJ (MUFG)',
        'AGOBMYKL' => 'Bank Pertanian Malaysia (Agrobank)',
        'BKRMMYKL' => 'Bank Rakyat',
        'BSNAMYK1' => 'Bank Simpanan Nasional (BSN)',
        'BNPAMYKL' => 'BNP Paribas',
        'CIBBMYKL' => 'CIMB Bank / CIMB Islamic',
        'CITIMYKL' => 'Citibank',
        'DEUTMYKL' => 'Deutsche Bank',
        'HLBBMYKL' => 'Hong Leong Bank / Hong Leong Islamic Bank',
        'HBMBMYKL' => 'HSBC / HSBC Amanah',
        'CHASMYKX' => 'JP Morgan Chase Bank',
        'KFHOMYKL' => 'Kuwait Finance House',
        'MBBEMYKL' => 'Maybank / Maybank Islamic',
        'AFBQMYKL' => 'MBSB Bank',
        'OCBCMYKL' => 'OCBC Bank / OCBC Al-Amin Bank',
        'PBBEMYKL' => 'Public Bank / Public Islamic Bank',
        'RHBBMYKL' => 'RHB Bank / RHB Islamic Bank',
        'SCBLMYKX' => 'Standard Chartered / Saadiq',
        'SMBCMYKL' => 'Sumitomo Mitsui Banking Corporation',
        'ABNAMYKL' => 'The Royal Bank of Scotland',
        'UOVBMYKL' => 'United Overseas Bank (UOB)',
    ];

    private const BANKS = [
        'MBBEMYKL' => '/MAY ?BAN|MALAYAN BANKING|\bMBB\b|MYBANK/',
        'HLBBMYKL' => '/HONG ?LEONG|\bHLB\b|\bEON\b/',
        'CIBBMYKL' => '/CIMB/',
        'PHBMMYKL' => '/AFFIN/',
        'MFBBMYKL' => '/ALLIANCE/',
        'ARBKMYKL' => '/\bAM ?BANK|AMISLAMIC/',
        'BMMBMYKL' => '/MUAMALAT/',
        'BIMBMYKL' => '/^BANK ISLAM\b/',
        'BKRMMYKL' => '/RAKYAT/',
        'PBBEMYKL' => '/PUBLIC/',
        'RHBBMYKL' => '/\bRHB\b/',
        'CITIMYKL' => '/CITI ?BANK/',
        'OCBCMYKL' => '/OCBC/',
        'HBMBMYKL' => '/HSBC/',
        'SCBLMYKX' => '/STANDARD CHARTERED/',
        'BSNAMYK1' => '/\bBSN\b|SIMPANAN NASIONAL/',
        'AGOBMYKL' => '/AGRO ?BANK|PERTANIAN/',
        'RJHIMYKL' => '/RAJHI/',
        'KFHOMYKL' => '/KUWAIT/',
        'UOVBMYKL' => '/\bUOBM?\b|UNITED OVERSEAS/',
        'BKCHMYKL' => '/BANK OF CHINA/',
        'AFBQMYKL' => '/\bMBSB\b/',
    ];

    public function send(Permit $permit)
    {
        if (!$this->enabled() || $permit->status != 'success') {
            return false;
        }

        try {
            return Cache::lock(self::LOCK, self::LOCK_SECONDS)->block(15, function () use ($permit) {
                Permit::where('id', $permit->id)->whereNull('cagaran_mps_status')->exists();
                $permit->refresh();

                $problem = $this->problem($permit);
                if ($problem) {
                    $this->logHeld($permit, 'permit', $problem);
                    return false;
                }
                if (empty($permit->mps_status) && !$this->sendPermit($permit)) {
                    return false;
                }
                foreach ($this->unsentReceipts($permit) as $payment) {
                    if (!$this->sendReceipt($permit, $payment)) {
                        return false;
                    }
                }
                if (!$this->needsCagaran($permit)) {
                    return true;
                }

                $problem = $this->cagaranProblem($permit);
                if ($problem) {
                    $this->logHeld($permit, 'cagaran', $problem);
                    return true;
                }
                return $this->sendCagaran($permit);
            });
        } catch (\Throwable $ex) {
            $this->failed($ex);
            \Log::error('MPS API gagal', [
                'permit' => $permit->ref_no,
                'error'  => get_class($ex) . ': ' . $ex->getMessage(),
            ]);
            return false;
        }
    }

    public function isDone(Permit $permit)
    {
        return !empty($permit->mps_status)
            && $this->unsentReceipts($permit)->isEmpty()
            && !$this->needsCagaran($permit);
    }

    public function canSend(Permit $permit)
    {
        if ($this->problem($permit)) {
            return false;
        }
        return empty($permit->mps_status)
            || $this->unsentReceipts($permit)->isNotEmpty()
            || ($this->needsCagaran($permit) && !$this->cagaranProblem($permit));
    }

    public function needsCagaran(Permit $permit)
    {
        return $permit->charge_cagaran > 0 && $permit->cagaran_mps_status != 'success';
    }

    public function problem(Permit $permit)
    {
        $payments = $this->payments($permit);
        if ($payments->where('mps_manual_status', MpsManualRecord::PENDING)->isNotEmpty()) {
            return self::MANUAL;
        }
        if (!empty($permit->mps_status)) {
            return null;
        }
        if (empty(Hawker::where('permit_id', $permit->id)->where('role', 'owner')->value('ic_no'))) {
            return 'Tiada maklumat pemohon';
        }
        if (!Address::where('permit_id', (string) $permit->id)->where('type', 'business')->exists()) {
            return 'Tiada alamat';
        }

        $codes = $this->codes($permit);
        if (empty($codes[0])) {
            return 'Tiada kodPermit untuk jenis permit ini';
        }
        if (empty($codes[1])) {
            return 'Tiada kodTransaksi untuk jenis permit ini';
        }

        if ($payments->where('type', self::COMPLETE)->isEmpty()) {
            return 'Tiada bayaran permit';
        }
        if ($payments->where('mps_status', 'success')->isNotEmpty()) {
            return 'Resit sudah ditanda dihantar ke MPS sebelum permit dihantar';
        }

        if ($this->charges($permit)['permit'] < 0) {
            return 'Jumlah bayaran RM' . $this->money($payments->sum('amount')) . ' kurang daripada jumlah caj';
        }
        return null;
    }

    public function cagaranProblem(Permit $permit)
    {
        if (!empty($permit->cagaran_account_no)) {
            return 'Cagaran sudah disimpan di MPS (' . $permit->cagaran_account_no . ') tetapi posting gagal, semak dengan MPS';
        }
        $bank = $this->bank($permit);
        if (empty($bank['account'])) {
            return 'Tiada maklumat bank';
        }
        if (empty($bank['holder'])) {
            return 'Tiada nama pemegang akaun bank';
        }
        if (empty($bank['code'])) {
            return 'Bank tidak dikenali: ' . $bank['name'];
        }
        return null;
    }

    public function codes(Permit $permit)
    {
        $type  = PermitType::find($permit->permit_type_id);
        $codes = [$type->permit_code ?? null, $type->activity_code ?? null];
        if (in_array($permit->permit_type_id, self::PROMOTION_TYPES) && !$permit->dalam_bangunan) {
            return self::OUTDOOR_CODES;
        }
        if ($permit->permit_type_id == self::FESTIVAL_TYPE) {
            $text    = preg_replace('/\s+/', ' ', strtoupper($permit->activity_type . ' ' . $permit->activity_description));
            $matches = array_filter(self::FESTIVALS, function ($pattern) use ($text) {
                return preg_match($pattern, $text);
            });
            if (count($matches) == 1) {
                $codes[1] = (string) key($matches);
            }
        }
        return $codes;
    }

    public function period(Permit $permit)
    {
        $dates = $this->paidDates($permit);
        $start = Carbon::parse(trim($dates[0]))->startOfDay();
        $end   = Carbon::parse(trim($dates[1]))->startOfDay();

        $months = $start->diffInMonths($end->copy()->addDays(3));
        foreach ([$months, $months - 1] as $month) {
            if ($month < 1) {
                continue;
            }
            $full = $start->copy()->addMonthsNoOverflow($month);
            if ($end->equalTo($full) || $end->equalTo($full->copy()->subDay()) || $end->equalTo($start->copy()->addMonths($month)->subDay())) {
                return ['start' => $start, 'end' => $end, 'unit' => 'B', 'length' => $month];
            }
        }
        return ['start' => $start, 'end' => $end, 'unit' => 'H', 'length' => $start->diffInDays($end) + 1];
    }

    private function paidDates(Permit $permit)
    {
        $dates = ['tarikh_mula' => $permit->tarikh_mula, 'tarikh_tamat' => $permit->tarikh_tamat];
        $renew = Renew::where('type', 'permit penjaja')->where('model_id', $permit->id)->orderBy('id')->first();
        if ($renew && !empty($renew->old_expiration_date)) {
            $dates = array_combine(array_keys($dates), array_map('trim', explode(',', $renew->old_expiration_date)));
        }

        $payment = $this->payments($permit)->where('type', self::COMPLETE)->first();
        if ($payment) {
            $audits = $permit->audits()->where('event', 'updated')->where('created_at', '>', date('Y-m-d H:i:s', strtotime($payment->transaction_time)))->orderBy('id')->get();
            foreach (array_keys($dates) as $field) {
                $audit = $audits->first(function ($audit) use ($field) {
                    return !empty($audit->old_values[$field]);
                });
                if ($audit) {
                    $dates[$field] = $audit->old_values[$field];
                }
            }
        }
        return array_values($dates);
    }

    public function payments(Permit $permit)
    {
        return Payment::where('model_type', 'permit')->where('model_id', $permit->id)->whereIn('type', [self::PROCESSING, self::COMPLETE])->where('status', 1)->orderBy('id')->get();
    }

    private function unsentReceipts(Permit $permit)
    {
        return $this->payments($permit)->filter(function ($payment) use ($permit) {
            return $payment->mps_status != 'success' && $this->receiptAmount($permit, $payment) > 0;
        });
    }

    private function receiptAmount(Permit $permit, Payment $payment)
    {
        return $payment->amount - ($payment->type == self::COMPLETE ? $permit->charge_cagaran : 0);
    }

    private function sendPermit(Permit $permit)
    {
        $response = $this->post('permitlesen/savebayar', $this->permitData($permit), $permit->ref_no, true);
        if (($response['status'] ?? null) != 'success') {
            return false;
        }

        $permit->mps_status = $response['status'];
        $permit->account_no = $response['noakaun'];
        $permit->series_no  = $response['nobill'];
        return $permit->save();
    }

    private function sendReceipt(Permit $permit, Payment $payment)
    {
        $this->assignReceiptNo($payment);
        $response = $this->post('permitlesen/savebayar', $this->paymentData($permit, $payment, $permit->account_no), $permit->ref_no, true);

        $payment->mps_status  = $response['status'] ?? 'error';
        $payment->mps_message = $this->limit($this->text($response['message'] ?? ''), 255);
        $payment->save();

        return $payment->mps_status == 'success';
    }

    private function paymentData(Permit $permit, Payment $payment, $account_no)
    {
        $paid_at = strtotime($payment->transaction_time);
        $amount  = $this->money($this->receiptAmount($permit, $payment));
        $payload = $account_no . $amount . '_P3RM1T_' . $payment->mps_noresit;
        return [
            'mode'        => 'bayaran',
            'datePayment' => date('d/m/Y', $paid_at),
            'timePayment' => date('H:i:s', $paid_at),
            'noakaun'     => (string) $account_no,
            'amnt'        => $amount,
            'rstno'       => $payment->mps_noresit,
            'refno'       => $payment->ref_no,
            'token'       => hash_hmac('sha256', $payload, self::PERMIT_KEY),
        ];
    }

    public function preview(Permit $permit, Payment $payment)
    {
        $requests = [];
        if ($payment->type == self::COMPLETE) {
            $requests['savebayar (saveinfo)'] = $this->permitData($permit);
        }
        if ($this->receiptAmount($permit, $payment) > 0) {
            $requests['savebayar (bayaran)'] = $this->paymentData($permit, $payment, $permit->mps_status == 'success' ? $permit->account_no : '');
        }
        if ($payment->type == self::COMPLETE && $permit->charge_cagaran > 0) {
            $requests['savecagaran'] = $this->cagaranData($permit, $payment);
        }
        return $requests;
    }

    private function sendCagaran(Permit $permit)
    {
        $payment = $this->payments($permit)->where('type', self::COMPLETE)->first();
        $this->assignReceiptNo($payment);

        $response = $this->post('ilesen/savecagaran', $this->cagaranData($permit, $payment), $permit->ref_no, true);

        $permit->cagaran_mps_status = $response['status'] ?? 'error';
        $permit->cagaran_account_no = $response['noakauncagaran'] ?? null;
        $permit->save();

        return $permit->cagaran_mps_status == 'success';
    }

    private function permitData(Permit $permit)
    {
        $hawker  = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->firstOrFail();
        $address = Address::where('permit_id', (string) $permit->id)->where('type', 'business')->firstOrFail();
        $payment = $this->payments($permit)->where('type', self::COMPLETE)->first();
        $charges = array_map([$this, 'money'], $this->charges($permit));
        $codes   = $this->codes($permit);
        $period  = $this->period($permit);
        $hours   = $this->hours($permit->waktu_operasi);
        $ssm_no  = strtoupper($this->ssmNo($permit->ssm_no));
        $phone   = $this->limit(substr($hawker->phone, 2), 12);

        return [
            'mode'               => 'saveinfo',
            'kodPermit'          => $codes[0],
            'jenisAktiviti'      => $this->upper($permit->activity_type, 80),
            'kodTransaksi'       => $codes[1],
            'nama'               => $this->upper($hawker->name, 80),
            'nokp'               => $this->limit(str_replace('-', '', $hawker->ic_no), 14),
            'kodBangsa'          => '',
            'notel'              => $phone,
            'nohp'               => $phone,
            'emel'               => $this->limit($hawker->email, 50),
            'alamatJalan'        => $this->upper($address->street, 80),
            'alamatDaerah'       => $this->upper($address->district, 80),
            'alamatBandar'       => $this->upper($address->city, 80),
            'poskod'             => $this->limit($address->postcode, 5),
            'namaSyarikat'       => $this->upper($permit->name, 80),
            'noSSM'              => $ssm_no,
            'lokasi'             => $this->upper($this->fullAddress($address), 70),
            'kodZon'             => self::ZONES[strtoupper(trim($address->unit))] ?? '',
            'tkhMula'            => $period['start']->format('d/m/Y'),
            'tkhTamat'           => $period['end']->format('d/m/Y'),
            'waktuOperasi'       => $hours[0],
            'waktuTamat'         => $hours[1],
            'tkhMohon'           => $permit->created_at->format('d/m/Y'),
            'tkhLulus'           => date('d/m/Y', strtotime($payment->transaction_time)),
            'tempoh'             => (string) $period['length'],
            'jenisTempoh'        => $period['unit'],
            'cajPermit'          => $charges['permit'],
            'cajProses'          => $charges['processing'],
            'cajPelekat'         => $charges['sticker'],
            'cajParking'         => $charges['parking'],
            'cajPembantu'        => $charges['assistant'],
            'cajKhemah'          => $charges['khemah'],
            'cajVisualIklan'     => $charges['visualiklan'],
            'kodTransaksiKhemah' => $charges['khemah'] > 0 ? self::KHEMAH_CODE : '',
            'token'              => hash_hmac('sha256', $ssm_no . self::PERMIT_KEY . $phone, self::PERMIT_KEY),
        ];
    }

    private function cagaranData(Permit $permit, Payment $payment)
    {
        $hawker  = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->firstOrFail();
        $address = Address::where('permit_id', (string) $permit->id)->where('type', 'business')->firstOrFail();
        $type    = PermitType::findOrFail($permit->permit_type_id);
        $bank    = $this->bank($permit);
        $period  = $this->period($permit);
        $amount  = $this->money($permit->charge_cagaran);
        $phone   = $this->limit(substr($hawker->phone, 2), 12);
        $start   = $period['start']->format('d/m/Y');
        $end     = $period['end']->format('d/m/Y');

        return [
            'etiket'     => '',
            'norujfail'  => '',
            'nama'       => $this->upper($hawker->name, 80),
            'kplama'     => '',
            'kpbaru'     => $this->limit(str_replace('-', '', $hawker->ic_no), 16),
            'alamat1'    => $this->upper($address->street, 40),
            'alamat2'    => $this->upper($address->district, 40),
            'alamat3'    => $this->upper($address->city, 40),
            'alamat4'    => $this->upper($address->unit, 40),
            'poskod'     => $this->limit($address->postcode, 5),
            'cagar1'     => 'BAYARAN CAGARAN PERMIT PENJAJA SEMENTARA',
            'cagar2'     => $this->upper($type->name, 200),
            'cagar3'     => 'TEMPOH: ' . $period['length'] . ($period['unit'] == 'B' ? ' BULAN' : ' HARI'),
            'cagar4'     => $this->upper($this->fullAddress($address), 200),
            'cagar5'     => 'TARIKH : ' . $start . ' HINGGA ' . $end,
            'cagar6'     => '',
            'kodcagaran' => self::CAGARAN_CODE,
            'amaun'      => $amount,
            'akaunbank'  => $this->limit($bank['account'], 25),
            'kodbank'    => $bank['code'],
            'notel'      => $phone,
            'nohp'       => $phone,
            'emel'       => $this->limit($hawker->email, 40),
            'nmakaun'    => $this->limit($bank['holder'], 80),
            'tempcagar'  => (string) $period['length'],
            'tmpoh'      => $period['unit'],
            'tkhbayar'   => date('d/m/Y', strtotime($payment->transaction_time)),
            'tkhmula'    => $start,
            'tkhtmt'     => $end,
            'noresit'    => $payment->mps_noresit,
            'amtbayar'   => $amount,
            'invno'      => $payment->ref_no,
            'token'      => hash_hmac('sha256', '_c4g4r_' . $payment->mps_noresit, self::CAGARAN_KEY),
        ];
    }

    private function bank(Permit $permit)
    {
        $file = FilePermitDocument::where('permit_id', $permit->id)->where('json_info', 'like', '%No Akaun Bank%')->orderBy('id', 'desc')->first();
        $info = $file ? json_decode($file->json_info, true) : [];
        $name = strtoupper(trim($info['Nama Bank'] ?? ''));
        $code = array_search($name, array_map('strtoupper', self::BANK_NAMES)) ?: null;
        foreach (self::BANKS as $bank_code => $pattern) {
            if (empty($code) && preg_match($pattern, $name)) {
                $code = $bank_code;
                break;
            }
        }

        return [
            'name'    => $name,
            'code'    => $code,
            'account' => preg_replace('/[^A-Z0-9]/', '', strtoupper($info['No Akaun Bank'] ?? '')),
            'holder'  => strtoupper(trim($info['Nama Pemegang'] ?? '')),
        ];
    }

    private function charges(Permit $permit)
    {
        $charges = [
            'permit'      => (float) $permit->charge_permit,
            'processing'  => (float) $permit->charge_processing,
            'sticker'     => (float) $permit->charge_sticker,
            'parking'     => (float) $permit->charge_parking,
            'assistant'   => (float) $permit->charge_assistant,
            'khemah'      => (float) $permit->charge_khemah,
            'visualiklan' => (float) $permit->charge_visualiklan,
        ];
        $paid = $this->payments($permit)->sum('amount') - $permit->charge_cagaran;
        $charges['permit'] += round($paid - array_sum($charges), 2);
        return $charges;
    }

    private function hours($value)
    {
        preg_match_all('/(\d{1,2})[:.](\d{2})\s*(pagi|petang|malam|(?:tengah|tgh)\s*(?:malam|mlm|hari|ari))/i', (string) $value, $matches, PREG_SET_ORDER);
        if (count($matches) < 2) {
            return ['', ''];
        }
        return array_map(function ($match) {
            $hour   = $match[1] % 12;
            $period = strtolower($match[3]);
            if ($period == 'petang' || preg_match('/ari$/', $period) || ($period == 'malam' && $hour >= 6)) {
                $hour += 12;
            }
            return sprintf('%02d%02d', $hour, $match[2]);
        }, [$matches[0], end($matches)]);
    }

    private function assignReceiptNo(Payment $payment)
    {
        if (empty($payment->mps_noresit)) {
            $payment->mps_noresit = Payment::receiptNo();
            $payment->save();
        }
    }

    private function fullAddress(Address $address)
    {
        return implode(', ', array_filter([$address->street, $address->district, $address->city]));
    }

    protected function limit($value, $length)
    {
        return mb_strcut((string) $value, 0, $length, 'UTF-8');
    }

    private function upper($value, $length)
    {
        return $this->limit(mb_strtoupper((string) $value), $length);
    }

    private function money($value)
    {
        return number_format((float) $value, 2, '.', '');
    }

    private function logHeld(Permit $permit, $item, $reason)
    {
        \Log::warning('MPS ' . $item . ' tidak dihantar', ['permit' => $permit->ref_no, 'sebab' => $reason]);
    }
}
