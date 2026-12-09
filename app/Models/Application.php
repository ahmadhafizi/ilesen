<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Application extends Model implements Auditable
{
    use HasFactory;
    use \OwenIt\Auditing\Auditable;

    public static function refNo()
    {
        $ref_no = random_str('12');
        if (!empty($ref_no) && !\App\Models\Application::where('ref_no', $ref_no)->count()) {
            return $ref_no;
        } else {
            \App\Models\Application::refNo();
        }
    }
}
