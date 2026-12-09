<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\FileIC;
use Illuminate\Http\Request;

class ICController extends Controller
{
    public function delete(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $exist_ics = FileIC::where('application_id', $application->id)->get();
        if (!empty($exist_ics)) {
            foreach ($exist_ics as $exist_ic) {
                $exist_ic->delete();
            }
        }
    }
}
