<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\Compliance;
use App\Models\ComplianceFeedback;
use App\Models\ComplianceImage;
use App\Models\ComplianceRisk;
use App\Models\License;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Models\UserOfficer;
use DB;
use Illuminate\Http\Request;
use Session;
use Storage;
use Twilio\Rest\Client as Twilio;

class ComplianceFeedbackController extends Controller
{
    public function result(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $user_officer          = UserOfficer::find($compliance->user_officer_id);
        $requestor             = Requestor::where('application_id', $application->id)->first();
        $business_address      = Address::where('application_id', $application->id)->where('type', 'business')->first();
        $licenses_info_array   = [];
        $i                     = 1;
        $application_licenses1 = ApplicationLicense::where('application_id', $application->id)->get();
        foreach ($application_licenses1 as $application_license) {
            $license     = License::find($application_license->license_id);
            $description = '';
            $description .= $license->activity_desc;
            if (!empty($license->activity)) {
                $description .= ' (' . $license->activity . ')';
            }
            if (!empty($license->size)) {
                $description .= ' (' . $license->size . ')';
            }
            $licenses_info_array[$i]['code']   = $license->activity_code;
            $licenses_info_array[$i]['desc']   = $description;
            $licenses_info_array[$i]['amount'] = $license->amount;
            $i++;
        }
        $store_signs1 = StoreSign::where('application_id', $application->id)->get();
        foreach ($store_signs1 as $store_sign) {
            if ($store_sign->price > 0) {
                $description1 = '';
                $description1 .= 'IKLAN PAPAN TANDA ' . $store_sign->size . ' M2';
                if ($store_sign->double_side) {
                    $description1 .= ' DUA MUKA';
                }
                if (!empty($store_sign->description)) {
                    $description1 .= ' (' . $store_sign->description . ')';
                }
                $licenses_info_array[$i]['code']   = '27-002-01';
                $licenses_info_array[$i]['desc']   = $description1;
                $licenses_info_array[$i]['amount'] = $store_sign->price;
                $i++;
            }
        }
        $licenses_info_array = collect($licenses_info_array);

        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['user_officer']        = $user_officer;
        $data['requestor']           = $requestor;
        $data['business_address']    = $business_address;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('compliance.applicant.result')->with($data);
    }

    public function feedback(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $data['application'] = $application;
        $data['compliance']  = $compliance;

        $compliance_feedback = ComplianceFeedback::where('application_id', $application->id)->where('compliance_id', $compliance->id)->first();
        if (empty($compliance_feedback)) {
            $compliance_feedback                 = new ComplianceFeedback;
            $compliance_feedback->application_id = $application->id;
            $compliance_feedback->compliance_id  = $compliance->id;
            $compliance_feedback->save();
        }
        if ($compliance_feedback->status == 'submitted') {
            abort(404);
        }
        if (!empty($compliance->risk1_array)) {
            if (empty($compliance_feedback->risk1_remark)) {
                $data['risk_array']    = $compliance->risk1_array;
                $data['compliance_no'] = 1;
                return view('compliance.applicant.feedback')->with($data);
            }
        }
        if (!empty($compliance->risk2_array)) {
            if (empty($compliance_feedback->risk2_remark)) {
                $data['risk_array']    = $compliance->risk2_array;
                $data['compliance_no'] = 2;
                return view('compliance.applicant.feedback')->with($data);
            }
        }
        if (!empty($compliance->risk3_array)) {
            if (empty($compliance_feedback->risk3_remark)) {
                $data['risk_array']    = $compliance->risk3_array;
                $data['compliance_no'] = 3;
                return view('compliance.applicant.feedback')->with($data);
            }
        }
        if (!empty($compliance->risk4_array)) {
            if (empty($compliance_feedback->risk4_remark)) {
                $data['risk_array']    = $compliance->risk4_array;
                $data['compliance_no'] = 4;
                return view('compliance.applicant.feedback')->with($data);
            }
        }
        if (!empty($compliance->risk5_array)) {
            if (empty($compliance_feedback->risk5_remark)) {
                $data['risk_array']    = $compliance->risk5_array;
                $data['compliance_no'] = 5;
                return view('compliance.applicant.feedback')->with($data);
            }
        }
        $risk1_images = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 1)->first();
        if (!empty($risk1_images)) {
            $data['risk1_images'] = json_decode($risk1_images->file_path_array);
        }
        $risk2_images = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 2)->first();
        if (!empty($risk2_images)) {
            $data['risk2_images'] = json_decode($risk2_images->file_path_array);
        }
        $risk3_images = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 3)->first();
        if (!empty($risk3_images)) {
            $data['risk3_images'] = json_decode($risk3_images->file_path_array);
        }
        $risk4_images = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 4)->first();
        if (!empty($risk4_images)) {
            $data['risk4_images'] = json_decode($risk4_images->file_path_array);
        }
        $risk5_images = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 5)->first();
        if (!empty($risk5_images)) {
            $data['risk5_images'] = json_decode($risk5_images->file_path_array);
        }
        $data['compliance_feedback'] = $compliance_feedback;
        return view('compliance.applicant.feedback')->with($data);
    }

    public function feedbackStore(Request $request, $compliance_id, $compliance_no)
    {
        $compliance = Compliance::find($compliance_id);
        if (empty($compliance)) {
            abort(404);
        }
        $application = Application::find($compliance->application_id);
        if (empty($application)) {
            abort(404);
        }
        $compliance_feedback = ComplianceFeedback::where('compliance_id', $compliance->id)->where('application_id', $application->id)->first();
        if (empty($compliance_feedback)) {
            abort(404);
        }
        if ($compliance_no < 6) {
            $column_remark                       = 'risk' . $compliance_no . '_remark';
            $compliance_feedback->$column_remark = $request->risk_remark;
            $compliance_feedback->save();
            if (!empty($request->compliance_images)) {
                $file_path_array = [];
                foreach ($request->compliance_images as $compliance_image) {
                    $compliance_image  = base64ToFile($compliance_image);
                    $name              = random_str(5) . strtotime("now") . '-compliance_image.png';
                    $path              = $compliance_image->storeAs('compliance', $name, 'public');
                    $full              = Storage::disk('public')->path($path);
                    $file_path_array[] = $path;
                }
                $compliance_image = ComplianceImage::where('compliance_id', $compliance->id)->where('role', 'requestor')->where('risk', 1)->first();
                if (empty($compliance_image)) {
                    $compliance_image                = new ComplianceImage;
                    $compliance_image->role          = 'requestor';
                    $compliance_image->compliance_id = $compliance->id;
                    $compliance_image->risk          = $compliance_no;
                }
                $compliance_image->file_path_array = json_encode($file_path_array);
                $compliance_image->save();
            }
            Session::flash('icon', 'success');
            Session::flash('message', 'Rekod berjaya disimpan');
            return redirect(url('pematuhan/requestor') . '/' . $compliance->id . '/' . $application->ref_no . '/feedback');
        } else {
            $compliance_feedback->status          = 'submitted';
            $compliance_feedback->datetime_submit = now();
            $compliance_feedback->save();
            Session::flash('icon', 'success');
            Session::flash('message', 'Maklumbalas telas berjaya dihantar');
            return redirect(url('/'));
        }
    }
}
