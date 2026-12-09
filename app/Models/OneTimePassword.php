<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OneTimePassword extends Model
{
    use HasFactory;

    public static function generateCode($type)
    {
        $code = rand(100000, 999999);
        if (!empty($code) && !\App\Models\OneTimePassword::where('code', $code)->where('type', $type)->count()) {
            return $code;
        } else {
            \App\Models\OneTimePassword::generateCode();
        }
    }
}
