<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\Certificate;
use App\Models\FileAgreement;
use App\Models\FileIC;
use App\Models\FileSSM;
use App\Models\FillingAssistance;
use App\Models\Hawker;
use App\Models\License;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Notifications\SendCertificate;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Http\Request;
use QrCode;
use Storage;

class CertificateController extends Controller
{
    public function index(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->where('status', 'Success')->first();
        if (empty($application)) {
            abort(404);
        }
        $store_sign_price     = 0.00;
        $license_price        = 0.00;
        $total_price          = 0.00;
        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (!empty($application_licenses)) {
            $data['application_licenses'] = $application_licenses;
            foreach ($application_licenses as $application_license) {
                $license       = License::find($application_license->license_id);
                $license_price = $license_price + $license->amount;
            }
        }
        $store_signs = StoreSign::where('application_id', $application->id)->where('size', '>=', 1)->get();
        if (!empty($store_signs)) {
            $data['store_signs'] = $store_signs;
            foreach ($store_signs as $store_sign) {
                $store_sign_price = $store_sign_price + $store_sign->price;
            }
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if ($business_address->location == 'KOMERSIAL') {
            $fee = 50;
        } elseif ($business_address->location == 'INDUSTRI') {
            $fee = 100;
        } else {
            $fee = null;
        }
        $ssm = FileSSM::where('application_id', $application->id)->first();
        if (!empty($ssm)) {
            $data['ssm'] = $ssm;
        }
        $ic = FileIC::where('application_id', $application->id)->first();
        if (!empty($ic)) {
            $data['ic'] = $ic;
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($business_address)) {
            $data['business_address'] = $business_address;
        }
        $licenses_info_array   = [];
        $i                     = 1;
        $application_licenses1 = ApplicationLicense::where('application_id', $application->id)->where('license_id', '!=', 1082)->get();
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
            if (!empty($application_license->description)) {
                $description .= ' (' . $application_license->description . ')';
            }
            $licenses_info_array[$i]['code']   = $license->activity_code;
            $licenses_info_array[$i]['desc']   = $description;
            $licenses_info_array[$i]['amount'] = $license->amount;
            $i++;
        }
        $store_signs1 = StoreSign::where('application_id', $application->id)->where('size', '>=', 0.01)->get();
        foreach ($store_signs1 as $store_sign) {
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
        $licenses_info_array = collect($licenses_info_array);
        $payments            = Payment::where('application_id', $application->id)->where('status', 1)->limit(4)->get();
        if (empty($payments)) {
            abort(404);
        } else {
            $data['payments'] = $payments;
        }

        $renew_ids = Renew::where('model_type', 'application')->where('model_id', $application->id)->where('status', 'success')->orderBy('id', 'desc')->limit(2)->pluck('id');
        if (!empty($renew_ids)) {
            $renews = Payment::where('model_type', 'renew')->whereIn('model_id', $renew_ids)->where('status', 1)->limit(2)->orderBy('id', 'asc')->get();
            if (!empty($renews)) {
                $data['renews'] = $renews;
            }
        }
        $certificate = Certificate::where('application_id', $application->id)->first();
        if (empty($certificate)) {
            $qr_link1            = url('/certificate/detail') . '/' . $application->ref_no;
            $qr_image1           = QrCode::format('png')->size(300)->generate($qr_link1);
            $qr_image1_name      = strtotime('now') . random_str(5) . '-verify.png';
            $qr_image1_path      = 'qrcode/' . $qr_image1_name;
            $qr_image1_full_path = Storage::disk('public')->path($qr_image1_path);
            file_put_contents($qr_image1_full_path, $qr_image1);

            $qr_link2            = url('/renew') . '/' . $application->ref_no;
            $qr_image2           = QrCode::format('png')->size(300)->generate($qr_link2);
            $qr_image2_name      = strtotime('now') . random_str(5) . '-verify.png';
            $qr_image2_path      = 'qrcode/' . $qr_image2_name;
            $qr_image2_full_path = Storage::disk('public')->path($qr_image2_path);
            file_put_contents($qr_image2_full_path, $qr_image2);

            $certificate                     = new Certificate;
            $certificate->application_id     = $application->id;
            $certificate->qr_filepath_verify = $qr_image1_path;
            $certificate->qr_filepath_renew  = $qr_image2_path;
            $certificate->save();
        }
        $total_price              = $license_price + $store_sign_price + $fee;
        $application->total_price = $license_price + $store_sign_price + $fee;
        $application->save();
        $data['application']         = $application;
        $data['license_price']       = $license_price;
        $data['store_sign_price']    = $store_sign_price;
        $data['total_price']         = $total_price;
        $data['fee']                 = $fee;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['certificate']         = $certificate;
        // return view('certificate.index')->with($data);
        return DomPDF::loadView('certificate.index', $data)->setPaper('a4', 'portrait')->stream();
    }

    public function detail(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (!empty($application_licenses)) {
            $data['application_licenses'] = $application_licenses;
        }
        $store_signs = StoreSign::where('application_id', $application->id)->get();
        if (!empty($store_signs)) {
            $data['store_signs'] = $store_signs;
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $representative = Representative::where('application_id', $application->id)->first();
        if (!empty($representative)) {
            $data['representative'] = $representative;
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($business_address)) {
            $data['business_address'] = $business_address;
        }
        $mail_address = Address::where('application_id', $application->id)->where('type', 'mail')->first();
        if (!empty($mail_address)) {
            $data['mail_address'] = $mail_address;
        }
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
        $licenses_info_array         = collect($licenses_info_array);
        $data['application']         = $application;
        $data['ref_no']              = $ref_no;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('certificate.detail')->with($data);
    }

    public function indexPermit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (!empty($hawker)) {
            $data['hawker'] = $hawker;
        }
        $address = Address::where('permit_id', $permit->id)->where('type', 'business')->first();
        if (!empty($address)) {
            $data['address'] = $address;
        }
        $helper = Hawker::where('permit_id', $permit->id)->where('role', 'helper')->count();
        if (!empty($helper)) {
            $data['helper'] = $helper;
        }
        $payments            = Payment::where('model_type', 'permit')->where('model_id', $permit->id)->where('status', 1)->get();
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['payments']    = $payments;
        // return view('permit.certificate.index')->with($data);
        return DomPDF::loadView('permit.certificate.index', $data)->setPaper('a4', 'portrait')->stream();
    }

    public function receipt(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->where('status', 1)->first();
        if (empty($payment)) {
            abort(404);
        }
        $application = Application::find($payment->application_id);
        if (empty($application)) {
            abort(404);
        }
        $store_sign_price     = 0.00;
        $license_price        = 0.00;
        $total_price          = 0.00;
        $cagaran_price        = 0.00;
        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (!empty($application_licenses)) {
            $data['application_licenses'] = $application_licenses;
            foreach ($application_licenses as $application_license) {
                $license       = License::find($application_license->license_id);
                $license_price = $license_price + $license->amount;
                if ($license->cagaran_amount > 0) {
                    $cagaran_price         = $cagaran_price + $license->cagaran_amount;
                    $data['cagaran_price'] = $cagaran_price;
                }
            }
        }
        $store_signs = StoreSign::where('application_id', $application->id)->get();
        if (!empty($store_signs)) {
            $data['store_signs'] = $store_signs;
            foreach ($store_signs as $store_sign) {
                $store_sign_price = $store_sign_price + $store_sign->price;
            }
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $business_address = Address::where('application_id', $application->id)->first();
        if ($business_address->location == 'KOMERSIAL') {
            $fee = 50;
        } else {
            $fee = 100;
        }
        $total_price              = $license_price + $store_sign_price + $cagaran_price + $fee;
        $data['application']      = $application;
        $data['payment']          = $payment;
        $data['address']          = $business_address;
        $data['license_price']    = $license_price;
        $data['store_sign_price'] = $store_sign_price;
        $data['total_price']      = $total_price;
        $data['fee']              = $fee;
        // return view('certificate.receipt')->with($data);
        return DomPDF::loadView('certificate.receipt', $data)->setPaper('a4', 'portrait')->stream();
    }
}
