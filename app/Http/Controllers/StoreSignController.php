<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\StoreSign;
use Illuminate\Http\Request;

class StoreSignController extends Controller
{
    public function delete(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $exist_store_signs = StoreSign::where('application_id', $application->id)->get();
        if (!empty($exist_store_signs)) {
            foreach ($exist_store_signs as $exist_store_sign) {
                $exist_store_sign->delete();
            }
        }
    }
}
