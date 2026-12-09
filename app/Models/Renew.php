<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Renew extends Model
{
    use HasFactory;

    public static function refNo()
    {
        $ref_no = random_str('12');
        if (!empty($ref_no) && !\App\Models\Amendment::where('ref_no', $ref_no)->count()) {
            return $ref_no;
        } else {
            \App\Models\Amendment::refNo();
        }
    }
}
