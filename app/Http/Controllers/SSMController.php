<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\FileSSM;
use Illuminate\Http\Request;

class SSMController extends Controller
{
    public function delete(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $exist_ssms = FileSSM::where('application_id', $application->id)->get();
        if (!empty($exist_ssms)) {
            foreach ($exist_ssms as $exist_ssm) {
                $exist_ssm->delete();
            }
        }
    }
}
