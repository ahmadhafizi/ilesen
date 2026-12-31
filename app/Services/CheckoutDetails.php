<?php

namespace App\Services;

use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Models\StoreSign;

class CheckoutDetails
{
    private const AMENDMENT_TYPES = [
        'company'    => 'Pindaan Syarikat Perniagaan',
        'ownership'  => 'Pindaan Pemilik / Wakil',
        'activity'   => 'Penambahan Aktiviti',
        'store_sign' => 'Penambahan Papan Tanda',
        'charge'     => 'Fi Pemprosesan',
        'kakilima'   => 'Penambahan Aktiviti Kaki Lima',
    ];

    private const PERMIT_CHARGES = [
        'charge_permit'      => 'Caj Permit',
        'charge_sticker'     => 'Caj Pelekat',
        'charge_cagaran'     => 'Cagaran (dikembalikan selepas permit tamat)',
        'charge_parking'     => 'Sewaan Parking',
        'charge_assistant'   => 'Caj Pembantu',
        'charge_khemah'      => 'Caj Khemah',
        'charge_visualiklan' => 'Caj Visual Iklan',
        'charge_processing'  => 'Fi Pemprosesan',
    ];

    public function license(Application $application)
    {
        $licenses = License::whereIn('id', ApplicationLicense::where('application_id', $application->id)->pluck('license_id'))->get()->keyBy('id');
        $activity = [];
        foreach (ApplicationLicense::where('application_id', $application->id)->get() as $row) {
            if ($licenses->has($row->license_id)) {
                $activity[] = $this->line($this->activityName($licenses[$row->license_id]), $licenses[$row->license_id]->amount);
            }
        }
        $signs = [];
        foreach (StoreSign::where('application_id', $application->id)->get() as $sign) {
            if ($sign->price > 0) {
                $signs[] = $this->line($this->signName($sign->toArray()), $sign->price);
            }
        }

        return [
            'details'        => $this->business('Permohonan Lesen Baharu', $application),
            'activity_lines' => $activity,
            'sign_lines'     => $signs,
        ];
    }

    public function licenseRenewal(Renew $renew, Application $application, $extension)
    {
        $details = $this->business($extension ? 'Lanjut Tempoh Lesen Sementara' : 'Pembaharuan Lesen Perniagaan', $application);
        if (!empty($renew->new_expiration_date)) {
            $details['Sah Sehingga (selepas bayaran)'] = $this->date($renew->new_expiration_date);
        }
        return ['details' => $details];
    }

    public function amendment(Amendment $amendment, Application $application)
    {
        $items = [];
        foreach (AmendmentItem::where('amendment_id', $amendment->id)->orderBy('id')->get() as $item) {
            $lines = $this->amendmentLines($item);
            $sum   = array_sum(array_column($lines, 'amount'));
            if (abs($sum - $item->total_price) >= 0.01) {
                $lines = array_map(function ($line) {
                    return $this->line($line['name'], null);
                }, $lines);
            }
            $items[] = [
                'name'   => self::AMENDMENT_TYPES[$item->type] ?? ucwords($item->type),
                'amount' => $item->total_price,
                'lines'  => $lines,
            ];
        }
        return ['details' => $this->business('Pindaan Lesen Perniagaan', $application), 'items' => $items];
    }

    public function permit(Permit $permit, PermitType $type)
    {
        $auto       = $type->approval_type == 'auto';
        $processing = !$auto && $permit->status == 'pending';
        if ($processing) {
            $charges = ['charge_processing'];
        } else {
            $charges = array_diff(array_keys(self::PERMIT_CHARGES), $auto ? [] : ['charge_processing']);
        }

        $details = $this->permitDetails($processing ? 'Fi Pemprosesan Permohonan Permit' : 'Permit', $permit, $type);
        $details['Tempoh Permit'] = $this->period($permit->tarikh_mula, $permit->tarikh_tamat);
        return [
            'details' => array_filter($details),
            'items'   => $this->permitItems($permit, $charges),
            'note'    => $processing ? 'Bayaran ini untuk fi pemprosesan sahaja. Caj permit akan dibayar selepas permohonan diluluskan.' : null,
        ];
    }

    public function permitRenewal(Renew $renew, Permit $permit, PermitType $type)
    {
        $dates   = array_pad(explode(',', (string) $renew->new_expiration_date), 2, null);
        $details = $this->permitDetails('Pembaharuan Permit', $permit, $type);
        $details['Tempoh Baharu'] = $this->period($dates[0], $dates[1]);

        $items = $this->permitItems($permit, array_keys(self::PERMIT_CHARGES));
        if (abs(array_sum(array_column($items, 'amount')) - $renew->total_price) >= 0.01) {
            $items = [$this->line('Pembaharuan Permit', $renew->total_price)];
        }
        return ['details' => array_filter($details), 'items' => $items];
    }

    private function business($title, Application $application)
    {
        return array_filter([
            'Bayaran Untuk'   => $title,
            'Jenis Lesen'     => $application->license_name,
            'Nama Perniagaan' => $application->name,
            'No SSM'          => $application->ssm_no,
        ]);
    }

    private function permitDetails($title, Permit $permit, PermitType $type)
    {
        return [
            'Bayaran Untuk' => $title,
            'Jenis Permit'  => $type->name,
            'Nama'          => $permit->name,
        ];
    }

    private function permitItems(Permit $permit, array $charges)
    {
        $items = [];
        foreach (self::PERMIT_CHARGES as $field => $name) {
            if (!in_array($field, $charges) || $permit->$field <= 0) {
                continue;
            }
            if ($field == 'charge_assistant' && $permit->bilangan_pembantu > 0) {
                $name .= ' (' . $permit->bilangan_pembantu . ' orang)';
            }
            $items[] = $this->line($name, $permit->$field);
        }
        return $items;
    }

    private function amendmentLines(AmendmentItem $item)
    {
        $data = json_decode($item->data, true);
        $data = (is_string($data) ? json_decode($data, true) : $data) ?: [];
        if ($item->type == 'company') {
            return array_map(function ($value) {
                return $this->line($value, null);
            }, array_values(array_filter($data)));
        }
        if ($item->type == 'store_sign') {
            return array_map(function ($sign) {
                return $this->line($this->signName($sign), $sign['price'] ?? null);
            }, array_values($data));
        }
        if ($item->type == 'kakilima') {
            return array_map(function ($code) {
                return $this->activityLine(License::where('activity_code', $code)->first(), $code);
            }, array_values($data));
        }
        if ($item->type != 'activity') {
            return [];
        }

        $lines = [];
        foreach ($data as $row) {
            foreach ($row['activity'] ?? [] as $activity) {
                if (empty($activity['size'])) {
                    continue;
                }
                $size    = (int) $activity['size'];
                $name    = $activity['activity'];
                $license = License::where('activity_desc', $name == 'PEJABAT URUSAN' ? $name : $row['activity_desc'])
                    ->when($name != 'MENIAGA' && $name != 'PEJABAT URUSAN', function ($query) use ($name) {
                        $query->where('activity', $name);
                    })
                    ->where('min_size', '<=', $size)
                    ->where('max_size', '>=', $size)
                    ->first();
                $lines[] = $this->activityLine($license, $row['activity_desc']);
            }
        }
        return $lines;
    }

    private function activityLine($license, $name)
    {
        return $license ? $this->line($this->activityName($license), $license->amount) : $this->line($name, null);
    }

    private function activityName(License $license)
    {
        return $license->activity_desc
            . (empty($license->activity) ? '' : ' (' . $license->activity . ')')
            . (empty($license->size) ? '' : ' (' . $license->size . ')');
    }

    private function signName(array $sign)
    {
        return 'IKLAN PAPAN TANDA ' . ($sign['size'] ?? '') . ' M2'
            . (empty($sign['double_side']) ? '' : ' DUA MUKA')
            . (empty($sign['description']) ? '' : ' (' . $sign['description'] . ')');
    }

    private function line($name, $amount)
    {
        return ['name' => $name, 'amount' => $amount];
    }

    private function period($start, $end)
    {
        if (empty($start) || empty($end)) {
            return null;
        }
        $days = (int) round((strtotime($end) - strtotime($start)) / 86400) + 1;
        return $this->date($start) . ' hingga ' . $this->date($end) . ' (' . $days . ' hari)';
    }

    private function date($value)
    {
        return date('d/m/Y', strtotime($value));
    }
}
