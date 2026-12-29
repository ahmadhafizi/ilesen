<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Permit;
use App\Models\Renew;
use Carbon\Carbon;

class PermitRenewal
{
    const DAILY_TYPES = [1, 3, 4, 5, 6];
    const CHARGES     = [
        'charge_permit', 'charge_sticker', 'charge_cagaran', 'charge_parking',
        'charge_assistant', 'charge_khemah', 'charge_visualiklan', 'charge_processing',
    ];

    public function total(Permit $permit)
    {
        return round(array_sum($permit->only(self::CHARGES)), 2);
    }

    public function days(Permit $permit)
    {
        if (in_array($permit->permit_type_id, self::DAILY_TYPES) && $permit->bilangan_hari > 0 && $this->chargesChanged($permit)) {
            return (int) $permit->bilangan_hari;
        }
        return Carbon::parse($permit->tarikh_mula)->diffInDays($permit->tarikh_tamat) + 1;
    }

    public function endDate(Permit $permit, $start)
    {
        return Carbon::parse($start)->addDays($this->days($permit) - 1)->format('Y-m-d');
    }

    private function chargesChanged(Permit $permit)
    {
        $total = $this->total($permit);
        if ($total != round($permit->total_price, 2)) {
            return true;
        }

        $renewed = Renew::where('model_type', 'permit')->where('model_id', $permit->id)
            ->where('payment_status', 'success')->latest('id')->value('total_price');
        if ($renewed !== null) {
            return $total != round($renewed, 2);
        }

        $paid = Payment::where('type', MpsPermit::COMPLETE)->where('model_id', $permit->id)
            ->where('status', 1)->latest('id')->value('amount');
        return $paid !== null && !in_array(round($paid, 2), [$total, round($total - $permit->charge_processing, 2)]);
    }
}
