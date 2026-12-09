<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function select(Request $request)
    {
        $licenses         = License::where('activity_desc', $request->activity_desc)->groupBy('activity')->orderBy('activity_code')->get();
        $data['licenses'] = $licenses;
        return view('license.list')->with($data);
    }

    public function delete(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $exist_application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (!empty($exist_application_licenses)) {
            foreach ($exist_application_licenses as $exist_application_license) {
                $exist_application_license->delete();
            }
        }
    }

    public function selectCompliance(Request $request, $index = 0)
    {
        $licenses         = License::where('activity_desc', $request->activity_desc)->groupBy('activity')->orderBy('activity_code')->get();
        $data['licenses'] = $licenses;
        $data['index']    = $index;
        return view('compliance.officer.license_list')->with($data);
    }
}
