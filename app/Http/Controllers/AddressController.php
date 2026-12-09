<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function delete(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $exist_business_address = Address::where('application_id', $application->id)->first();
        if (!empty($exist_business_address)) {
            $exist_business_address->delete();
        }
    }
}
