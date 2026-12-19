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
use App\Models\FileIC;
use App\Models\FileSSM;
use App\Models\License;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Models\User;
use App\Models\UserOfficer;
use App\Notifications\SendCertificateTerminate;
use App\Notifications\SendComplianceApplicant;
use App\Notifications\SendComplianceOfficer;
use App\Notifications\SendKakilimaPayment;
use App\Notifications\SendUpdatedCertificate;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Session;
use Twilio\Rest\Client as Twilio;

class OfficerController extends Controller
{
    public function index(Request $request)
    {
        $user_id          = Auth::user()->id;
        $user_officer     = UserOfficer::where('user_id', $user_id)->first();
        $address_id_array = Address::where('zone', $user_officer->zone)->pluck('application_id');

        //////////////////////////////////////////////////////////////////
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_new']   = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'desc')
            ->where('zone', $user_officer->zone)
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'desc')
            ->where('zone', $user_officer->zone)
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array   = Compliance::where('is_notified', 1)->pluck('application_id');
        $data['total_audited'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'desc')
            ->where('zone', $user_officer->zone)
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::where('is_notified', 1)->pluck('application_id');
        $data['total_completed'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'desc')
            ->where('zone', $user_officer->zone)
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['addresses'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', $user_officer->zone)
            ->select(
                'addresses.*'
            )
            ->get();
        return view('officer.index')->with($data);
    }

    public function new (Request $request)
    {
        $data['show'] = $request->show;
        return view('officer.list_new')->with($data);
    }

    public function getDataNew(Request $request)
    {
        $user_id             = Auth::user()->id;
        $user_officer        = UserOfficer::where('user_id', $user_id)->first();
        $address_id_array    = Address::where('zone', $user_officer->zone)->pluck('application_id');
        $compliance_id_array = Compliance::pluck('application_id');
        $data                = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'asc');

        if ($request->select_view == 'all') {
            //
        } else {
            $data = $data->where('zone', $user_officer->zone);
        }

        $data = $data->where('addresses.type', 'business')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->select(
                'applications.*',
                'addresses.zone'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/create') . '/' . $data->ref_no . '">Set Tarikh</a></div>';
            })
            ->addColumn('zone', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $zones   = [
                    1 => 'Gombak',
                    2 => 'Selayang',
                    3 => 'Kepong',
                    4 => 'Rawang',
                ];
                $html = '<select class="form-select form-select-sm zone-select" data-address-id="' . $address->id . '">';
                foreach ($zones as $value => $name) {
                    $selected = ($data->zone == $value) ? 'selected' : '';
                    $html .= '<option value="' . $value . '" ' . $selected . '>'
                        . $name
                        . '</option>';
                }
                $html .= '</select>';
                return $html;
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->generated_at));
            })
            ->rawColumns(['detail', 'name', 'address', 'zone'])
            ->toJson();
    }

    public function scheduled(Request $request)
    {
        return view('officer.list_scheduled');
    }

    public function getDataScheduled(Request $request)
    {
        $user_id             = Auth::user()->id;
        $user_officer        = UserOfficer::where('user_id', $user_id)->first();
        $address_id_array    = Address::where('zone', $user_officer->zone)->pluck('application_id');
        $compliance_id_array = Compliance::whereNull('is_notified')->pluck('application_id');
        $data                = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'asc')
            ->where('zone', $user_officer->zone)
            ->where('addresses.type', 'business')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->select(
                'applications.*',
                'addresses.zone',
                'addresses.type'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/edit') . '/' . $compliance->id . '/' . $data->ref_no . '">Reschedule</a></div>';
            })
            ->addColumn('zone', function ($data) {
                $address = Address::where('application_id', $data->id)->first();
                if ($address->zone == 1) {
                    return 'Gombak';
                } elseif ($address->zone == 2) {
                    return 'Selayang';
                }if ($address->zone == 3) {
                    return 'Kepong';
                } else {
                    return 'Rawang';
                }
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('date', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                return date('d-m-Y H:i:s', strtotime($compliance->datetime_start));
            })
            ->addColumn('audit', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->orderBy('id', 'desc')->first();
                if ($compliance->id == 1) {
                    return 'test error';
                } else {
                    return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('/pematuhan/officer') . '/' . $compliance->id . '/' . $data->ref_no . '" target="_blank">Audit</a></div>';
                }
            })
            ->rawColumns(['detail', 'audit', 'address', 'name'])
            ->toJson();
    }

    public function audited(Request $request)
    {
        return view('officer.list_audited');
    }

    public function getDataAudited(Request $request)
    {
        $user_id             = Auth::user()->id;
        $user_officer        = UserOfficer::where('user_id', $user_id)->first();
        $address_id_array    = Address::where('zone', $user_officer->zone)->pluck('application_id');
        $compliance_id_array = Compliance::where('is_notified', 1)->pluck('application_id');
        $data                = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'asc')
            ->where('zone', $user_officer->zone)
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->select(
                'applications.*',
                'addresses.zone'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/report') . '/' . $compliance->id . '/' . $data->ref_no . '">Laporan</a></div>';
            })
            ->addColumn('feedback', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance)) {
                    $compliance_feedback = ComplianceFeedback::where('compliance_id', $compliance->id)->first();
                    if (!empty($compliance_feedback)) {
                        return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/feedback') . '/' . $compliance_feedback->id . '">Maklumbalas</a></div>';
                    }
                }
                return '';
            })
            ->addColumn('zone', function ($data) {
                $address = Address::where('application_id', $data->id)->first();
                if ($address->zone == 1) {
                    return 'Gombak';
                } elseif ($address->zone == 2) {
                    return 'Selayang';
                }if ($address->zone == 3) {
                    return 'Kepung';
                } else {
                    return 'Rawang';
                }
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('date', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                return date('d-m-Y H:i:s', strtotime($compliance->datetime_end));
            })
            ->addColumn('score', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance->override)) {
                    $status = $compliance->override;
                } else {
                    $status = $compliance->status;
                }
                if ($status == 'Low') {
                    $text = 'text-success';
                } elseif ($status == 'Medium') {
                    $text = 'text-primary';
                } elseif ($status == 'High') {
                    $text = 'text-warning';
                } else {
                    $text = 'text-danger';
                }
                return '<span class="' . $text . '">' . $compliance->total_score . ' (' . $status . ')</span>';
            })
            ->addColumn('complete', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance)) {
                    return '<div class="d-grid gap-2"><a class="btn btn-success text-white btn-sm px-3 btn-complete" href="' . url('officer/pematuhan/complete') . '/' . $compliance->id . '/' . $data->ref_no . '">Kelulusan Lesen Penuh</a></div>';
                }
                return '';
            })
            ->addColumn('cancel', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance)) {
                    return '<div class="d-grid gap-2"><a class="btn btn-danger text-white btn-sm px-3 btn-cancel" href="' . url('officer/pematuhan/cancel') . '/' . $compliance->id . '/' . $data->ref_no . '">Batalkan Lesen</a></div>';
                }
                return '';
            })
            ->addColumn('amendment', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance)) {
                    $amendment = Amendment::where('application_id', $data->id)->where('compliance_id', $compliance->id)->first();
                    if (!empty($amendment)) {
                        if ($amendment->status == 'success') {
                            return '<span class="badge bg-success text-white">Bayaran Selesai</span>';
                        } else {
                            return '<span class="badge bg-danger text-white">Belum Bayar</span>';
                        }
                        return ucwords($amendment->status);
                    }
                }
                return '-';
            })
            ->rawColumns(['detail', 'score', 'name', 'address', 'feedback', 'complete', 'cancel', 'amendment'])
            ->toJson();
    }

    public function completed(Request $request)
    {
        return view('officer.list_completed');
    }

    public function getDataCompleted(Request $request)
    {
        $user_id             = Auth::user()->id;
        $user_officer        = UserOfficer::where('user_id', $user_id)->first();
        $address_id_array    = Address::where('zone', $user_officer->zone)->pluck('application_id');
        $compliance_id_array = Compliance::where('is_notified', 1)->pluck('application_id');
        $data                = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->orderBy('applications.generated_at', 'asc')
            ->where('zone', $user_officer->zone)
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })
            ->select(
                'applications.*',
                'addresses.zone'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('detail', function ($data) {
                $html = '';
                $compliance = Compliance::where('application_id', $data->id)->first();
                $html .= '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/report') . '/' . $compliance->id . '/' . $data->ref_no . '">Laporan</a></div>';
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance)) {
                    $compliance_feedback = ComplianceFeedback::where('compliance_id', $compliance->id)->first();
                    if (!empty($compliance_feedback)) {
                        $html .= '<br>';
                        $html .= '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/pematuhan/feedback') . '/' . $compliance_feedback->id . '">Maklumbalas</a></div>';
                    }
                }
                return $html;
            })
            ->addColumn('zone', function ($data) {
                $address = Address::where('application_id', $data->id)->first();
                if ($address->zone == 1) {
                    return 'Gombak';
                } elseif ($address->zone == 2) {
                    return 'Selayang';
                }if ($address->zone == 3) {
                    return 'Kepung';
                } else {
                    return 'Rawang';
                }
            })
            ->addColumn('date', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                return date('d-m-Y H:i:s', strtotime($compliance->datetime_end));
            })
            ->addColumn('score', function ($data) {
                $compliance = Compliance::where('application_id', $data->id)->first();
                if (!empty($compliance->override)) {
                    $status = $compliance->override;
                } else {
                    $status = $compliance->status;
                }
                if ($status == 'Low') {
                    $text = 'text-success';
                } elseif ($status == 'Medium') {
                    $text = 'text-primary';
                } elseif ($status == 'High') {
                    $text = 'text-warning';
                } else {
                    $text = 'text-danger';
                }
                return '<span class="' . $text . '">' . $compliance->total_score . ' (' . $status . ')</span>';
            })
            ->addColumn('status', function ($data) {
                if ($data->status == 'terminated') {
                    return '<span class="text-danger">Lesen Dibatalkan</span>';
                }
                if ($data->license_name == 'LESEN PERNIAGAAN') {
                    return '<span class="text-success">Lesen Penuh</span>';
                }
            })
            ->rawColumns(['name', 'address', 'detail', 'score', 'status'])
            ->toJson();
    }

    public function create(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($business_address)) {
            $data['business_address'] = $business_address;
        }
        $file_ic = FileIC::where('application_id', $application->id)->orderBy('id', 'desc')->first();
        if (!empty($file_ic)) {
            $data['file_ic'] = $file_ic;
        }
        $file_ssm = FileSSM::where('application_id', $application->id)->orderBy('id', 'desc')->first();
        if (!empty($file_ssm)) {
            $data['file_ssm'] = $file_ssm;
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
        $licenses_info_array = collect($licenses_info_array);
        $action              = url('officer/pematuhan/store') . '/' . $ref_no;

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['ref_no']              = $ref_no;
        $data['action']              = $action;
        return view('officer.form')->with($data);
    }

    public function store(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('application_id', $application->id)->first();
        if (!empty($compliance)) {
            abort(404);
        }
        $user_id                     = Auth::user()->id;
        $user_officer                = UserOfficer::where('user_id', $user_id)->first();
        $compliance                  = new Compliance;
        $compliance->application_id  = $application->id;
        $compliance->user_officer_id = $user_officer->id;
        $compliance->datetime_start  = date('Y-m-d H:i:s', strtotime($request->datetime_start));
        if ($compliance->save()) {
            $sid            = config('app.twilio_sid');
            $token          = config('app.twilio_token');
            $twilio         = new Twilio($sid, $token);
            $datetime_start = date('d/m/Y H:i:s', strtotime($compliance->datetime_start));
            $requestor      = Requestor::where('application_id', $application->id)->first();
            $link_requestor = url('/pematuhan/requestor') . '/' . $compliance->id . '/' . $application->ref_no;
            if (!empty($requestor)) {
                if (!empty($requestor->phone)) {
                    $message = $twilio->messages
                        ->create("whatsapp:" . $requestor->phone, // to
                            array(
                                "from"             => "whatsapp:+60393880470", // from
                                "contentSid"       => "HX6cc2dd228fe4433477e2d4402c040fe9",
                                "contentVariables" => '{
                                    "1":"' . $requestor->name . '",
                                    "2":"' . $datetime_start . '",
                                    "3":"' . $link_requestor . '"
                            }',
                                "body"             => "Your Message",
                            )
                        );
                }
                if (!empty($requestor->email)) {
                    $content1 = [
                        'subject' => 'MPS iLESEN',
                        'name'    => $requestor->name,
                        'date'    => $datetime_start,
                        'link'    => $link_requestor,
                        'sendTo'  => 'mail',
                    ];
                    $requestor->notify(new SendComplianceApplicant($content1));
                }
            }

            $user_officer = UserOfficer::where('user_id', Auth::user()->id)->first();
            $link_officer = url('/pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no;
            if (!empty($user_officer)) {
                if (!empty($user_officer->phone)) {
                    $message = $twilio->messages
                        ->create("whatsapp:" . $user_officer->phone, // to
                            array(
                                "from"             => "whatsapp:+60393880470", // from
                                "contentSid"       => "HX2dcef799f25f5197af7aa703bead1157",
                                "contentVariables" => '{
                                    "1":"' . $user_officer->name . '",
                                    "2":"' . $datetime_start . '",
                                    "3":"' . $link_officer . '"
                            }',
                                "body"             => "Your Message",
                            )
                        );
                }
                if (!empty($user_officer->email)) {
                    $content2 = [
                        'subject' => 'MPS iLESEN',
                        'name'    => $user_officer->name,
                        'date'    => $datetime_start,
                        'link'    => $link_officer,
                        'sendTo'  => 'mail',
                    ];
                    $user_officer->notify(new SendComplianceApplicant($content2));
                }
            }
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Program Pematuhan telah ditetapkan tarikh');
        return redirect('/officer/scheduled');
    }

    public function edit(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::find($compliance_id)->first();
        if (empty($compliance)) {
            abort(404);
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
        $licenses_info_array = collect($licenses_info_array);
        $action              = url('officer/pematuhan/update') . '/' . $compliance_id . '/' . $ref_no;
        $method              = 'PUT';

        $data['application']         = $application;
        $data['ref_no']              = $ref_no;
        $data['compliance']          = $compliance;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['action']              = $action;
        $data['method']              = $method;
        return view('officer.form')->with($data);
    }

    public function update(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::find($compliance_id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $user_id                     = Auth::user()->id;
        $user_officer                = UserOfficer::where('user_id', $user_id)->first();
        $compliance->application_id  = $application->id;
        $compliance->user_officer_id = $user_officer->id;
        $compliance->datetime_start  = date('Y-m-d H:i:s', strtotime($request->datetime_start));
        if ($compliance->save()) {
            $sid            = config('app.twilio_sid');
            $token          = config('app.twilio_token');
            $twilio         = new Twilio($sid, $token);
            $datetime_start = date('d/m/Y H:i:s', strtotime($compliance->datetime_start));
            $requestor      = Requestor::where('application_id', $application->id)->first();
            $link_requestor = url('/pematuhan/requestor') . '/' . $compliance->id . '/' . $application->ref_no;
            if (!empty($requestor)) {
                if (!empty($requestor->phone)) {
                    $message = $twilio->messages
                        ->create("whatsapp:" . $requestor->phone, // to
                            array(
                                "from"             => "whatsapp:+60393880470", // from
                                "contentSid"       => "HX78d63113c47f868e18fe73dee424bdf8",
                                "contentVariables" => '{
                                    "1":"' . $requestor->name . '",
                                    "2":"' . $datetime_start . '",
                                    "3":"' . $link_requestor . '"
                            }',
                                "body"             => "Your Message",
                            )
                        );
                }
                if (!empty($requestor->email)) {
                    $content1 = [
                        'subject' => 'MPS iLESEN',
                        'name'    => $requestor->name,
                        'date'    => $datetime_start,
                        'link'    => $link_requestor,
                        'sendTo'  => 'mail',
                    ];
                    $requestor->notify(new SendComplianceApplicant($content1));
                }
            }

            $user_officer = UserOfficer::where('user_id', Auth::user()->id)->first();
            $link_officer = url('/pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no;
            if (!empty($user_officer)) {
                if (!empty($user_officer->phone)) {
                    $message = $twilio->messages
                        ->create("whatsapp:" . $user_officer->phone, // to
                            array(
                                "from"             => "whatsapp:+60393880470", // from
                                "contentSid"       => "HX2dcef799f25f5197af7aa703bead1157",
                                "contentVariables" => '{
                                    "1":"' . $user_officer->name . '",
                                    "2":"' . $datetime_start . '",
                                    "3":"' . $link_officer . '"
                            }',
                                "body"             => "Your Message",
                            )
                        );
                }
                if (!empty($user_officer->email)) {
                    $content2 = [
                        'subject' => 'MPS iLESEN',
                        'name'    => $user_officer->name,
                        'date'    => $datetime_start,
                        'link'    => $link_officer,
                        'sendTo'  => 'mail',
                    ];
                    $user_officer->notify(new SendComplianceApplicant($content2));
                }
            }
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Program Pematuhan telah diubahkan tarikh');
        return redirect('/officer/scheduled');
    }

    public function report(Request $request, $compliance_id, $ref_no)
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

        $risk0_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 0)->first();
        if (!empty($risk0_images)) {
            $data['risk0_images'] = json_decode($risk0_images->file_path_array);
        }
        $risk1_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 1)->first();
        if (!empty($risk1_images)) {
            $data['risk1_images'] = json_decode($risk1_images->file_path_array);
        }
        $risk2_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 2)->first();
        if (!empty($risk2_images)) {
            $data['risk2_images'] = json_decode($risk2_images->file_path_array);
        }
        $risk3_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 3)->first();
        if (!empty($risk3_images)) {
            $data['risk3_images'] = json_decode($risk3_images->file_path_array);
        }
        $risk4_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 4)->first();
        if (!empty($risk4_images)) {
            $data['risk4_images'] = json_decode($risk4_images->file_path_array);
        }
        $risk5_images = ComplianceImage::where('compliance_id', $compliance->id)->whereNull('role')->where('risk', 5)->first();
        if (!empty($risk5_images)) {
            $data['risk5_images'] = json_decode($risk5_images->file_path_array);
        }

        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['user_officer']        = $user_officer;
        $data['requestor']           = $requestor;
        $data['business_address']    = $business_address;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('officer.report')->with($data);
    }

    public function feedback(Request $request, $compliance_feedback_id)
    {
        $compliance_feedback = ComplianceFeedback::find($compliance_feedback_id);
        if (empty($compliance_feedback)) {
            abort(404);
        }
        $compliance = Compliance::find($compliance_feedback->compliance_id);
        if (empty($compliance)) {
            abort(404);
        }
        $application = Application::find($compliance->application_id);
        if (empty($application)) {
            abort(404);
        }
        $user_officer = UserOfficer::find($compliance->user_officer_id);
        if (empty($user_officer)) {
            abort(404);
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
        $amendment = Amendment::where('application_id', $application->id)->where('compliance_id', $compliance->id)->orderby('id', 'desc')->first();
        if (!empty($amendment)) {
            $data['amendment'] = $amendment;
            $amendment_items   = AmendmentItem::where('amendment_id', $amendment->id)->get();
            if (!empty($amendment_items)) {
                $data['amendment_items'] = $amendment_items;
            }
        }
        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['compliance_feedback'] = $compliance_feedback;
        $data['user_officer']        = $user_officer;
        return view('officer.feedback')->with($data);
    }

    public function complete(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $requestor = Requestor::where('application_id', $application->id)->first();

        $application->license_name    = 'LESEN PERNIAGAAN';
        $application->expiration_date = date('Y-m-d', strtotime('last day of december'));
        $application->save();

        $sid    = config('app.twilio_sid');
        $token  = config('app.twilio_token');
        $twilio = new Twilio($sid, $token);
        $link   = url('/') . '/certificate' . '/' . $application->ref_no;
        $date   = date('d/m/Y', strtotime('now'));
        if (!empty($requestor)) {
            if (!empty($requestor->phone)) {
                $message = $twilio->messages
                    ->create("whatsapp:" . $requestor->phone, // to
                        array(
                            "from"             => "whatsapp:+60393880470", // from
                            "contentSid"       => "HX13d6da48570fc0449aa766ab20ea9bdb",
                            "contentVariables" => '{
                                "1":"' . $requestor->name . '",
                                "2":"' . $date . '",
                                "3":"' . $link . '"
                            }',
                            "body"             => "Your Message",
                        )
                    );
            }
            if (!empty($requestor->email)) {
                $content = [
                    'subject' => 'MPS ILesen',
                    'name'    => $requestor->name,
                    'date'    => $date,
                    'link'    => $link,
                    'sendTo'  => 'mail',
                ];
                $requestor->notify(new SendUpdatedCertificate($content));
            }
        }

        $compliance->is_notified = 1;
        $compliance->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Notifikasi Lesen Penuh telah diberi kepada peniaga');
        return redirect()->back();
    }

    public function cancel(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $requestor = Requestor::where('application_id', $application->id)->first();

        $application->terminated_at = now();
        $application->status        = 'terminated';
        $application->save();

        $sid     = config('app.twilio_sid');
        $token   = config('app.twilio_token');
        $twilio  = new Twilio($sid, $token);
        $company = $application->name . ' (' . $application->ssm_no . ')';
        $account = 'No Akaun: ' . $application->account_no;
        if (!empty($requestor)) {
            if (!empty($requestor->phone)) {
                $message = $twilio->messages
                    ->create("whatsapp:" . $requestor->phone, // to
                        array(
                            "from"             => "whatsapp:+60393880470", // from
                            "contentSid"       => "HXc77431a8bb26e5d32724e16938e5ec2c",
                            "contentVariables" => '{
                                "1":"' . $requestor->name . '",
                                "2":"' . $company . '",
                                "3":"' . $account . '"
                            }',
                            "body"             => "Your Message",
                        )
                    );
            }
            if (!empty($requestor->email)) {
                $content = [
                    'subject' => 'MPS ILesen',
                    'name'    => $requestor->name,
                    'company' => $company,
                    'account' => $account,
                    'sendTo'  => 'mail',
                ];
                $requestor->notify(new SendCertificateTerminate($content));
            }
        }

        $compliance->is_notified = 1;
        $compliance->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Lesen Perniagaan telah dibatalkan');
        return redirect()->back();
    }

    public function changeZone(Request $request)
    {
        $address       = Address::find($request->address_id);
        $address->zone = $request->zone;
        $address->save();

        return response()->json([
            'success' => true,
            'message' => 'Zone berjaya dikemaskini.',
        ]);
    }

    public function listKakiLima(Request $request)
    {
        $data['show'] = $request->show;
        return view('officer.kakilima.list')->with($data);
    }

    public function getDataKakiLima(Request $request)
    {
        $user_id      = Auth::user()->id;
        $user_officer = UserOfficer::where('user_id', $user_id)->first();

        $data = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'asc');

        if ($request->select_view == 'all') {
            //
        } else {
            $data = $data->where('zone', $user_officer->zone);
        }

        $data = $data->where('addresses.type', 'business')
            ->select(
                'applications.*',
                'addresses.zone'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/kakilima') . '/' . $data->ref_no . '/edit">Tambah Kaki Lima</a></div>';
            })
            ->addColumn('zone', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $zones   = [
                    1 => 'Gombak',
                    2 => 'Selayang',
                    3 => 'Kepong',
                    4 => 'Rawang',
                ];
                $html = '<select class="form-select form-select-sm zone-select" data-address-id="' . $address->id . '">';
                foreach ($zones as $value => $name) {
                    $selected = ($data->zone == $value) ? 'selected' : '';
                    $html .= '<option value="' . $value . '" ' . $selected . '>'
                        . $name
                        . '</option>';
                }
                $html .= '</select>';
                return $html;
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->generated_at));
            })
            ->rawColumns(['detail', 'name', 'address', 'zone'])
            ->toJson();
    }

    public function editKakiLima(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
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
        $licenses_info_array = collect($licenses_info_array);
        $action              = url('officer/kakilima') . '/' . $ref_no . '/update';

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['ref_no']              = $ref_no;
        $data['action']              = $action;
        return view('officer.kakilima.form')->with($data);
    }

    public function updateKakiLima(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $license = License::where('activity_code', $request->activity_code)->first();

        $ref_no                    = Amendment::refNo();
        $amendment                 = new Amendment;
        $amendment->application_id = $application->id;
        $amendment->ref_no         = $ref_no;
        if ($amendment->save()) {
            $amendment_item                 = new AmendmentItem;
            $amendment_item->amendment_id   = $amendment->id;
            $amendment_item->type           = 'kakilima';
            $amendment_item->operation      = 'add';
            $amendment_item->data           = json_encode($request->activity_code);
            $amendment_item->charge_price   = 0;
            $amendment_item->subtotal_price = $license->amount;
            $amendment_item->total_price    = $license->amount;
            $amendment_item->status         = 'process';
            $amendment_item->save();

            $amendment->charge_price   = 0;
            $amendment->subtotal_price = $license->amount;
            $amendment->total_price    = $license->amount;
            $amendment->status         = 'process';
            $amendment->payment_status = 'pending';
            if ($amendment->save()) {
                $sid       = config('app.twilio_sid');
                $token     = config('app.twilio_token');
                $twilio    = new Twilio($sid, $token);
                $link      = url('/pindaan/checkout') . '/' . $amendment->ref_no;
                $requestor = Requestor::where('application_id', $application->id)->first();
                if (!empty($requestor->phone)) {
                    $message = $twilio->messages
                        ->create("whatsapp:" . $requestor->phone, // to
                            array(
                                "from"             => "whatsapp:+60393880470", // from
                                "contentSid"       => "HX55c55ab2803f531cee23d01578d6e730",
                                "contentVariables" => '{
                                        "1":"' . $requestor->name . '",
                                        "2":"' . $link . '"
                                    }',
                                "body"             => "Your Message",
                            )
                        );
                }
                if (!empty($requestor->email)) {
                    $content = [
                        'subject' => 'MPS ILesen',
                        'name'    => $requestor->name,
                        'link'    => $link,
                        'sendTo'  => 'mail',
                    ];
                    $requestor->notify(new SendKakilimaPayment($content));
                }
                Session::flash('icon', 'success');
                Session::flash('message', 'Notification telah berjaya dihantar kepada peniaga');
                return redirect(url('officer/kakilima'));
            }
        }
    }

    public function listKeterangan(Request $request)
    {
        $data['show'] = $request->show;
        return view('officer.keterangan.list')->with($data);
    }

    public function getDataKeterangan(Request $request)
    {
        $user_id      = Auth::user()->id;
        $user_officer = UserOfficer::where('user_id', $user_id)->first();

        $data = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->orderBy('applications.generated_at', 'asc');

        if ($request->select_view == 'all') {
            //
        } else {
            $data = $data->where('zone', $user_officer->zone);
        }

        $data = $data->where('addresses.type', 'business')
            ->select(
                'applications.*',
                'addresses.zone'
            )
            ->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer/keterangan') . '/' . $data->ref_no . '/edit">Ubah Keterangan</a></div>';
            })
            ->addColumn('activity', function ($data) {
                $i                    = 1;
                $html                 = '';
                $application_licenses = ApplicationLicense::where('application_id', $data->id)->get();
                foreach ($application_licenses as $application_license) {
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
                        $description .= ' <b>(' . $application_license->description . ')</b>';
                    }
                    $html .= '<b>' . $i . '</b>' . '. ' . $description . '<br>';
                    $i++;
                }
                $store_signs = StoreSign::where('application_id', $data->id)->where('size', '>=', 0.01)->get();
                foreach ($store_signs as $store_sign) {
                    $description1 = '';
                    $description1 .= 'IKLAN PAPAN TANDA ' . $store_sign->size . ' M2';
                    if ($store_sign->double_side) {
                        $description1 .= ' DUA MUKA';
                    }
                    if (!empty($store_sign->description)) {
                        $description1 .= ' <b>(' . $store_sign->description . ')</b>';
                    }
                    $html .= '<b>' . $i . '</b>' . '. ' . $description1 . '<br>';
                    $i++;
                }
                return $html;
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= '<b>' . $data->ssm_no . '</b>';
                $html .= '<br>';
                $html .= $data->account_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                if (!empty($address)) {
                    $html .= '<span><b>Alamat</b>: ';
                    $html .= $address->unit . ' ' . $address->street . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode;
                    $html .= '</span>';
                }
                $html .= '<br>';
                $requestor = Requestor::where('application_id', $data->id)->first();
                if (!empty($requestor->phone)) {
                    $html .= '<span><b>Phone</b>: ';
                    $html .= $requestor->phone;
                }
                $representative = Representative::where('application_id', $data->id)->first();
                if (!empty($representative->phone)) {
                    $html .= ' / ';
                    $html .= $representative->phone;
                }
                $html .= '</span>';
                return $html;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->generated_at));
            })
            ->rawColumns(['detail', 'name', 'address', 'activity'])
            ->toJson();
    }

    public function editKeterangan(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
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
            if (!empty($application_license->description)) {
                $description .= ' (' . $application_license->description . ')';
            }
            $licenses_info_array[$i]['code']        = $license->activity_code;
            $licenses_info_array[$i]['desc']        = $description;
            $licenses_info_array[$i]['amount']      = $license->amount;
            $licenses_info_array[$i]['description'] = $application_license->description;
            $licenses_info_array[$i]['assign_name'] = '[application_license][' . $application_license->id . ']';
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
            $licenses_info_array[$i]['code']        = '27-002-01';
            $licenses_info_array[$i]['desc']        = $description1;
            $licenses_info_array[$i]['amount']      = $store_sign->price;
            $licenses_info_array[$i]['description'] = $store_sign->description;
            $licenses_info_array[$i]['assign_name'] = '[store_sign][' . $store_sign->id . ']';
            $i++;
        }
        $licenses_info_array = collect($licenses_info_array);
        $action              = url('officer/keterangan') . '/' . $ref_no . '/update';

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['ref_no']              = $ref_no;
        $data['action']              = $action;
        return view('officer.keterangan.form')->with($data);
    }

    public function updateKeterangan(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        if (!empty($request->description)) {
            foreach ($request->description as $type => $descriptions) {
                if ($type == 'application_license') {
                    foreach ($descriptions as $application_license_id => $description) {
                        $application_license              = ApplicationLicense::find($application_license_id);
                        $application_license->description = $description;
                        $application_license->save();
                    }
                }
                if ($type == 'store_sign') {
                    foreach ($descriptions as $store_sign_id => $description) {
                        $store_sign              = StoreSign::find($store_sign_id);
                        $store_sign->description = $description;
                        $store_sign->save();
                    }
                }
            }
        }

        $sid       = config('app.twilio_sid');
        $token     = config('app.twilio_token');
        $twilio    = new Twilio($sid, $token);
        $link      = url('/') . '/certificate' . '/' . $application->ref_no;
        $date      = date('d/m/Y', strtotime('now'));
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor->phone)) {
            $message = $twilio->messages
                ->create("whatsapp:" . $requestor->phone, // to
                    array(
                        "from"             => "whatsapp:+60393880470", // from
                        "contentSid"       => "HX13d6da48570fc0449aa766ab20ea9bdb",
                        "contentVariables" => '{
                            "1":"' . $requestor->name . '",
                            "2":"' . $date . '",
                            "3":"' . $link . '"
                        }',
                        "body"             => "Your Message",
                    )
                );
        }
        if (!empty($requestor->email)) {
            $content1 = [
                'subject' => 'MPS ILesen',
                'name'    => $requestor->name,
                'date'    => $date,
                'link'    => $link,
                'sendTo'  => 'mail',
            ];
            $requestor->notify(new SendUpdatedCertificate($content1));
        }
        Session::flash('icon', 'success');
        Session::flash('message', 'Notification telah berjaya dihantar kepada peniaga');
        return redirect(url('officer/keterangan'));
    }
}
