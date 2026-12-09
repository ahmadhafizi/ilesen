<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public static function receiptNo()
    {
        $prefix = 'MYL';
        $latest = \App\Models\Payment::where('mps_noresit', 'like', $prefix . '%')->orderBy('mps_noresit', 'desc')->value('mps_noresit');
        if (!$latest) {
            $number = 1;
        } else {
            $number = (int) substr($latest, strlen($prefix));
            $number++;
        }
        return $prefix . str_pad($number, 9, '0', STR_PAD_LEFT);
    }
}
