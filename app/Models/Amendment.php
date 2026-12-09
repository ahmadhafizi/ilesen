<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// use OwenIt\Auditing\Contracts\Auditable;

class Amendment extends Model
{
    use HasFactory;
    // use \OwenIt\Auditing\Auditable;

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
