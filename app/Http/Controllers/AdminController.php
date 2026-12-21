<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\Compliance;
use App\Models\FileIC;
use App\Models\FilePermitDocument;
use App\Models\FileSSM;
use App\Models\Hawker;
use App\Models\License;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\SSM;
use App\Models\StoreSign;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Session;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $application_id_array            = Application::where('status', 'Success')->pluck('id');
        $data['zone1']                   = Address::whereIn('application_id', $application_id_array)->where('zone', 1)->where('type', 'business')->distinct('application_id')->count();
        $data['zone2']                   = Address::whereIn('application_id', $application_id_array)->where('zone', 2)->where('type', 'business')->distinct('application_id')->count();
        $data['zone3']                   = Address::whereIn('application_id', $application_id_array)->where('zone', 3)->where('type', 'business')->distinct('application_id')->count();
        $data['zone4']                   = Address::whereIn('application_id', $application_id_array)->where('zone', 4)->where('type', 'business')->distinct('application_id')->count();
        $data['ttl_application_success'] = Application::where('status', 'Success')->count();
        $data['ttl_payment_success']     = Payment::where('status', 1)->where('type', 'lesen baharu perniagaan')->sum('amount');
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $applications = Application::where('status', 'Success')
            ->whereRaw('generated_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(generated_at)'))->orderBy('generated_at')
            ->get(\DB::raw('generated_at AS title, count(id) AS total'))
        ;

        $bc_daily_application_index = [];
        $bc_daily_application_total = [];
        foreach ($applications as $application) {
            array_push($bc_daily_application_index, "'" . date('d M', strtotime($application->title)) . "'");
            array_push($bc_daily_application_total, $application->total);
        }
        $data['bc_daily_application_index'] = implode(',', $bc_daily_application_index);
        $data['bc_daily_application_total'] = implode(',', $bc_daily_application_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $applications = Application::where('status', 'Success')
            ->groupBy(\DB::raw('MONTH(generated_at)'))->orderBy('generated_at')
            ->get(\DB::raw('generated_at AS title, count(id) AS total'))
        ;

        $bc_monthly_application_index = [];
        $bc_monthly_application_total = [];
        foreach ($applications as $application) {
            array_push($bc_monthly_application_index, "'" . date('F', strtotime($application->title)) . "'");
            array_push($bc_monthly_application_total, $application->total);
        }
        $data['bc_monthly_application_index'] = implode(',', $bc_monthly_application_index);
        $data['bc_monthly_application_total'] = implode(',', $bc_monthly_application_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('type', 'lesen baharu perniagaan')
            ->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_daily_payment_index = [];
        $bc_daily_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_daily_payment_index, "'" . date('d M', strtotime($payment->title)) . "'");
            array_push($bc_daily_payment_total, $payment->total);
        }
        $data['bc_daily_payment_index'] = implode(',', $bc_daily_payment_index);
        $data['bc_daily_payment_total'] = implode(',', $bc_daily_payment_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('type', 'lesen baharu perniagaan')
            ->groupBy(\DB::raw('MONTH(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_monthly_payment_index = [];
        $bc_monthly_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_monthly_payment_index, "'" . date('F', strtotime($payment->title)) . "'");
            array_push($bc_monthly_payment_total, $payment->total);
        }
        $data['bc_monthly_payment_index'] = implode(',', $bc_monthly_payment_index);
        $data['bc_monthly_payment_total'] = implode(',', $bc_monthly_payment_total);

        return view('admin.index')->with($data);
    }

    public function list(Request $request)
    {
        return view('admin.list');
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
        return view('admin.detail')->with($data);
    }

    public function getData(Request $request)
    {
        $data = Application::where('status', 'Success')->orderBy('generated_at', 'desc')->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('admin/application/detail') . '/' . $data->ref_no . '" target="_blank">Maklumat</a></div>';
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
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->generated_at));
            })
            ->rawColumns(['detail'])
            ->toJson();
    }

    public function indexCompliance(Request $request)
    {
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_green'] = Application::whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->where('status', 'Success')
            ->where('generated_at', '>', now()->subDays(30))
            ->count('applications.id');
        $data['total_yellow'] = Application::whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->where('status', 'Success')
            ->where('generated_at', '<=', now()->subDays(30))
            ->where('generated_at', '>=', now()->subDays(45))
            ->count('applications.id');
        $data['total_red'] = Application::whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')
            ->where('status', 'Success')
            ->where('generated_at', '<', now()->subDays(45))
            ->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_new'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array   = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_audited'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_completed'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_terminated'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('status', 'terminated')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_new_1'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 1)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled_1'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 1)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_audited_1'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 1)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_completed_1'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 1)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_terminated_1'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 1)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('status', 'terminated')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_new_2'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 2)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled_2'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 2)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_audited_2'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 2)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_completed_2'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 2)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_terminated_2'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 2)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('status', 'terminated')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_new_3'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 3)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled_3'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 3)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_audited_3'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 3)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_completed_3'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 3)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_terminated_3'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 3)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('status', 'terminated')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array = Compliance::pluck('application_id');
        $data['total_new_4'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 4)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereNotIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNull('is_notified')->pluck('application_id');
        $data['total_scheduled_4'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 4)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array     = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_audited_4'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('zone', 4)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('license_name', 'LESEN PERNIAGAAN SEMENTARA')->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $compliance_id_array       = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data['total_completed_4'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 4)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where(function ($query) {
                $query->where('license_name', 'LESEN PERNIAGAAN')
                    ->orWhere('status', 'terminated');
            })->count('applications.id');
        //////////////////////////////////////////////////////////////////
        $data['total_terminated_4'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('zone', 4)
            ->where('addresses.type', 'business')
            ->orderBy('applications.updated_at', 'desc')
            ->whereIn('applications.id', $compliance_id_array)
            ->where('status', 'terminated')->count('applications.id');
        //////////////////////////////////////////////////////////////////

        $data['addresses'] = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->where('status', 'Success')
            ->where('addresses.type', 'business')
            ->select(
                'addresses.*'
            )
            ->get();
        return view('admin.compliance.index')->with($data);
    }

    public function listAudited(Request $request)
    {
        return view('admin.compliance.list');
    }

    public function getDataAudited(Request $request)
    {
        $compliance_id_array = Compliance::whereNotNull('is_notified')->pluck('application_id');
        $data                = Application::leftJoin('addresses', 'addresses.application_id', '=', 'applications.id')
            ->leftJoin('compliances', 'compliances.application_id', '=', 'applications.id')
            ->where('applications.status', 'Success')
            ->where('addresses.type', 'business')
            ->orderBy('compliances.datetime_end', 'desc')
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
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('admin/compliance/report') . '/' . $compliance->id . '/' . $data->ref_no . '">Laporan</a></div>';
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
                $html .= $data->ssm_no;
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
                    $text = 'bg-success';
                } elseif ($status == 'Medium') {
                    $text = 'bg-primary';
                } elseif ($status == 'High') {
                    $text = 'bg-warning';
                } else {
                    $text = 'bg-danger';
                }
                return '<span class="badge ' . $text . ' text-white">' . $compliance->total_score . ' (' . $status . ')</span>';
            })
            ->rawColumns(['detail', 'score', 'name', 'address'])
            ->toJson();
    }

    public function indexAmendment(Request $request)
    {
        $amendment_id_array            = Amendment::where('status', 'success')->pluck('id');
        $data['ttl_amendment_success'] = Amendment::where('status', 'success')->count();
        $data['ttl_payment_success']   = Payment::where('status', 1)->where('type', 'pindaan lesen perniagaan')->sum('amount');
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $amendments = Amendment::where('status', 'success')
            ->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, count(id) AS total'))
        ;

        $bc_daily_amendment_index = [];
        $bc_daily_amendment_total = [];
        foreach ($amendments as $amendment) {
            array_push($bc_daily_amendment_index, "'" . date('d M', strtotime($amendment->title)) . "'");
            array_push($bc_daily_amendment_total, $amendment->total);
        }
        $data['bc_daily_amendment_index'] = implode(',', $bc_daily_amendment_index);
        $data['bc_daily_amendment_total'] = implode(',', $bc_daily_amendment_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $amendments = Amendment::where('status', 'success')
            ->groupBy(\DB::raw('MONTH(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, count(id) AS total'))
        ;

        $bc_monthly_amendment_index = [];
        $bc_monthly_amendment_total = [];
        foreach ($amendments as $amendment) {
            array_push($bc_monthly_amendment_index, "'" . date('F', strtotime($amendment->title)) . "'");
            array_push($bc_monthly_amendment_total, $amendment->total);
        }
        $data['bc_monthly_amendment_index'] = implode(',', $bc_monthly_amendment_index);
        $data['bc_monthly_amendment_total'] = implode(',', $bc_monthly_amendment_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('type', 'pindaan lesen perniagaan')
            ->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_daily_payment_index = [];
        $bc_daily_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_daily_payment_index, "'" . date('d M', strtotime($payment->title)) . "'");
            array_push($bc_daily_payment_total, $payment->total);
        }
        $data['bc_daily_payment_index'] = implode(',', $bc_daily_payment_index);
        $data['bc_daily_payment_total'] = implode(',', $bc_daily_payment_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('type', 'pindaan lesen perniagaan')
            ->groupBy(\DB::raw('MONTH(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_monthly_payment_index = [];
        $bc_monthly_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_monthly_payment_index, "'" . date('F', strtotime($payment->title)) . "'");
            array_push($bc_monthly_payment_total, $payment->total);
        }
        $data['bc_monthly_payment_index'] = implode(',', $bc_monthly_payment_index);
        $data['bc_monthly_payment_total'] = implode(',', $bc_monthly_payment_total);

        return view('admin.amendment.index')->with($data);
    }

    public function listAmendment(Request $request)
    {
        return view('admin.amendment.list');
    }

    public function getDataAmendment(Request $request)
    {
        $data = Amendment::where('status', 'success')->orderBy('created_at', 'desc')->get();

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white px-3" href="' . url('admin/amendment/detail') . '/' . $data->ref_no . '">Maklumat</a></div>';
            })
            ->addColumn('name', function ($data) {
                $application = Application::find($data->application_id);
                $html        = '';
                $html .= $application->name;
                $html .= '<br>';
                $html .= $application->ssm_no;
                return $html;
            })
            ->addColumn('status', function ($data) {
                if ($data->status == 'success') {
                    return '<span class="badge bg-success">Success</span>';
                } else {
                    return '<span class="badge bg-warning text-white">' . ucwords($data->status) . '</span>';
                }
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->created_at));
            })
            ->rawColumns(['detail', 'name', 'status'])
            ->toJson();
    }

    public function detailAmendment(Request $request, $ref_no)
    {
        $amendment = Amendment::where('ref_no', $ref_no)->first();
        if (empty($amendment)) {
            abort(404);
        }
        $application = Application::find($amendment->application_id);
        if (empty($application)) {
            abort(404);
        }
        $amendment_items = AmendmentItem::where('amendment_id', $amendment->id)->get();
        if (!empty($amendment_items)) {
            $data['amendment_items'] = $amendment_items;
        }

        $data['amendment']   = $amendment;
        $data['application'] = $application;
        $data['ref_no']      = $application->ref_no;
        return view('admin.amendment.detail')->with($data);
    }

    public function indexPermit(Request $request)
    {
        $permit_types         = PermitType::where('is_active', 1)->get();
        $data['permit_types'] = $permit_types;

        $permit_8_approved_array = Permit::whereIn('status', ['approved'])->where('permit_type_id', 8)->pluck('id');

        $permit_id_success_array = Permit::where('status', 'success');
        if (!empty($request->permit_type_id)) {
            $permit_id_success_array = $permit_id_success_array->where('permit_type_id', $request->permit_type_id);
        }
        $permit_id_success_array = $permit_id_success_array->pluck('id');

        $permit_id_processing_array = Permit::whereIn('status', ['processing', 'approved'])
            ->whereNotIn('id', $permit_8_approved_array);
        if (!empty($request->permit_type_id)) {
            $permit_id_processing_array = $permit_id_processing_array->where('permit_type_id', $request->permit_type_id);
        }
        $permit_id_processing_array = $permit_id_processing_array->pluck('id');

        $permit_id_rejected_array = Permit::whereIn('status', ['rejected'])
            ->whereNotIn('id', $permit_8_approved_array);
        if (!empty($request->permit_type_id)) {
            $permit_id_rejected_array = $permit_id_rejected_array->where('permit_type_id', $request->permit_type_id);
        }
        $permit_id_rejected_array = $permit_id_rejected_array->pluck('id');

        $permit_id_all_array = Permit::whereIn('status', ['processing', 'approved', 'success', 'rejected'])
            ->whereNotIn('id', $permit_8_approved_array);
        if (!empty($request->permit_type_id)) {
            $permit_id_all_array = $permit_id_all_array->where('permit_type_id', $request->permit_type_id);
        }
        $permit_id_all_array = $permit_id_all_array->pluck('id');

        $data['ttl_permit_all']        = Permit::whereIn('id', $permit_id_all_array)->count();
        $data['ttl_permit_success']    = Permit::whereIn('id', $permit_id_success_array)->count();
        $data['ttl_permit_processing'] = Permit::whereIn('id', $permit_id_processing_array)->count();
        $data['ttl_permit_rejected']   = Permit::whereIn('id', $permit_id_rejected_array)->count();

        $ttl_payment_all                = Payment::where('status', 1)->where('model_type', 'permit')->whereIn('model_id', $permit_id_all_array)->sum('amount');
        $ttl_payment_success            = Payment::where('status', 1)->where('model_type', 'permit')->whereIn('model_id', $permit_id_success_array)->sum('amount');
        $ttl_payment_processing         = $ttl_payment_all - $ttl_payment_success;
        $data['ttl_payment_success']    = $ttl_payment_success;
        $data['ttl_payment_processing'] = $ttl_payment_processing;

        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $permits = Permit::whereIn('id', $permit_id_all_array)
            ->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, count(id) AS total'))
        ;

        $bc_daily_permit_index = [];
        $bc_daily_permit_total = [];
        foreach ($permits as $permit) {
            array_push($bc_daily_permit_index, "'" . date('d M', strtotime($permit->title)) . "'");
            array_push($bc_daily_permit_total, $permit->total);
        }
        $data['bc_daily_permit_index'] = implode(',', $bc_daily_permit_index);
        $data['bc_daily_permit_total'] = implode(',', $bc_daily_permit_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $permits = Permit::whereIn('id', $permit_id_all_array)
            ->groupBy(\DB::raw('MONTH(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, count(id) AS total'))
        ;

        $bc_monthly_permit_index = [];
        $bc_monthly_permit_total = [];
        foreach ($permits as $permit) {
            array_push($bc_monthly_permit_index, "'" . date('F', strtotime($permit->title)) . "'");
            array_push($bc_monthly_permit_total, $permit->total);
        }
        $data['bc_monthly_permit_index'] = implode(',', $bc_monthly_permit_index);
        $data['bc_monthly_permit_total'] = implode(',', $bc_monthly_permit_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('model_type', 'permit')->whereIn('model_id', $permit_id_all_array)
            ->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY')
            ->groupBy(\DB::raw('DAY(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_daily_payment_index = [];
        $bc_daily_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_daily_payment_index, "'" . date('d M', strtotime($payment->title)) . "'");
            array_push($bc_daily_payment_total, $payment->total);
        }
        $data['bc_daily_payment_index'] = implode(',', $bc_daily_payment_index);
        $data['bc_daily_payment_total'] = implode(',', $bc_daily_payment_total);
        ////////////////////////////////////////////////////////////////////////////////////////////////////////////////
        $payments = Payment::where('status', 1)->where('model_type', 'permit')->whereIn('model_id', $permit_id_all_array)
            ->groupBy(\DB::raw('MONTH(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, sum(amount) AS total'))
        ;

        $bc_monthly_payment_index = [];
        $bc_monthly_payment_total = [];
        foreach ($payments as $payment) {
            array_push($bc_monthly_payment_index, "'" . date('F', strtotime($payment->title)) . "'");
            array_push($bc_monthly_payment_total, $payment->total);
        }
        $data['bc_monthly_payment_index'] = implode(',', $bc_monthly_payment_index);
        $data['bc_monthly_payment_total'] = implode(',', $bc_monthly_payment_total);

        return view('admin.permit.index')->with($data);
    }

    public function listPermit(Request $request)
    {
        $permit_types           = PermitType::where('is_active', 1)->get();
        $data['permit_types']   = $permit_types;
        $data['permit_type_id'] = $request->permit_type_id;
        return view('admin.permit.list')->with($data);
    }

    public function getDataPermit(Request $request)
    {
        $permit_id_array = Permit::where('status', 'success');
        if (!empty($request->permit_type_id)) {
            $permit_id_array = $permit_id_array->where('permit_type_id', $request->permit_type_id);
        }
        $permit_id_array = $permit_id_array->pluck('id');

        $data = Permit::whereIn('id', $permit_id_array)->orderBy('created_at', 'desc')->get();

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white px-3" href="' . url('admin/permit/detail') . '/' . $data->ref_no . '">Maklumat</a></div>';
            })
            ->addColumn('name', function ($data) {
                $html = '';
                $html .= '<b>' . strtoupper($data->name) . '</b>';
                $html .= '<br>';
                $html .= $data->ssm_no;
                return $html;
            })
            ->addColumn('hawker', function ($data) {
                $hawker = Hawker::where('permit_id', $data->id)->where('role', 'owner')->first();
                $html   = '';
                $html .= '<b>' . strtoupper($hawker->name) . '</b>';
                $html .= '<br>';
                $html .= $hawker->ic_no;
                return $html;
            })
            ->addColumn('activity', function ($data) {
                $html = '';
                $html .= '<b>' . ucwords(strtolower($data->activity_type)) . '</b>';
                $html .= '<br>';
                $html .= ucwords(strtolower($data->activity_description));
                return $html;
            })
            ->addColumn('permit_type', function ($data) {
                $permit_type = PermitType::find($data->permit_type_id);
                return $permit_type->name;
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->created_at));
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker'])
            ->toJson();
    }

    public function detailPermit(Request $request, $ref_no)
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
        $documents = FilePermitDocument::leftJoin('permit_documents', 'permit_documents.id', '=', 'file_permit_documents.permit_document_id')
            ->where('permit_id', $permit->id)->get();
        if (!empty($documents)) {
            $data['documents'] = $documents;
        }
        $file_ic  = FileIC::where('permit_id', $permit->id)->orderBy('id', 'desc')->first();
        $file_ssm = FileSSM::where('permit_id', $permit->id)->orderBy('id', 'desc')->first();

        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['file_ic']     = $file_ic;
        $data['file_ssm']    = $file_ssm;
        return view('admin.permit.detail')->with($data);
    }

    public function getDataPermitType(Request $request)
    {
        $data = PermitType::where('is_active', 1)->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('all', function ($data) use ($request) {
                $ttl_permit_all = Permit::where('permit_type_id', $data->id)->whereIn('status', ['processing', 'approved', 'success', 'rejected']);
                if ($data->id == 8) {
                    $ttl_permit_all = Permit::where('permit_type_id', $data->id)->whereIn('status', ['success']);
                }
                if (!empty($request->daterange)) {
                    $date_range     = explode(' - ', $request->daterange);
                    $ttl_permit_all = $ttl_permit_all->where('created_at', '>=', $date_range[0]);
                    $ttl_permit_all = $ttl_permit_all->where('created_at', '<=', $date_range[1]);
                }
                return $ttl_permit_all->count();
            })
            ->addColumn('processing', function ($data) use ($request) {
                $ttl_permit_processing = Permit::where('permit_type_id', $data->id)->whereIn('status', ['processing', 'approved'])->where('permit_type_id', '!=', 8);
                if (!empty($request->daterange)) {
                    $date_range            = explode(' - ', $request->daterange);
                    $ttl_permit_processing = $ttl_permit_processing->where('created_at', '>=', $date_range[0]);
                    $ttl_permit_processing = $ttl_permit_processing->where('created_at', '<=', $date_range[1]);
                }
                return $ttl_permit_processing->count();
            })
            ->addColumn('success', function ($data) use ($request) {
                $ttl_permit_success = Permit::where('permit_type_id', $data->id)->where('status', 'success');
                if (!empty($request->daterange)) {
                    $date_range         = explode(' - ', $request->daterange);
                    $ttl_permit_success = $ttl_permit_success->where('created_at', '>=', $date_range[0]);
                    $ttl_permit_success = $ttl_permit_success->where('created_at', '<=', $date_range[1]);
                }
                return $ttl_permit_success->count();
            })
            ->addColumn('rejected', function ($data) use ($request) {
                $ttl_permit_rejected = Permit::where('permit_type_id', $data->id)->whereIn('status', ['rejected'])->where('permit_type_id', '!=', 8);
                if (!empty($request->daterange)) {
                    $date_range          = explode(' - ', $request->daterange);
                    $ttl_permit_rejected = $ttl_permit_rejected->where('created_at', '>=', $date_range[0]);
                    $ttl_permit_rejected = $ttl_permit_rejected->where('created_at', '<=', $date_range[1]);
                }
                return $ttl_permit_rejected->count();
            })
            ->rawColumns([''])
            ->toJson();
    }

    public function indexrenew(Request $request)
    {
        $types = $this->renewLicenseTypes($request->jenis);

        $data['filters']      = $this->renewLicenseFilters();
        $data['filter_param'] = 'jenis';
        $data['filter_value'] = $request->jenis;
        $data['filter_label'] = 'Semua Pembaharuan & Lanjut Tempoh';
        $data['filter_url']   = url('admin/renew');

        $renews   = Renew::where('status', 'success')->where('model_type', 'application')->whereIn('type', array_keys($types));
        $payments = Payment::where('status', 1)->whereIn('type', array_values($types));

        $data['ttl_renew_success']   = (clone $renews)->count();
        $data['ttl_payment_success'] = (clone $payments)->sum('amount');
        if (count($types) > 1) {
            $counts            = (clone $renews)->groupBy('type')->selectRaw('type, count(*) AS total')->pluck('total', 'type');
            $data['breakdown'] = [
                'Pembaharuan'   => $counts['lesen perniagaan'] ?? 0,
                'Lanjut Tempoh' => $counts[\App\Http\Controllers\RenewController::EXTENSION_TYPE] ?? 0,
            ];
        }

        [$data['bc_daily_renew_index'], $data['bc_daily_renew_total']]         = $this->chartSeries((clone $renews)->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY'), 'DAY', 'd M', 'count(id)');
        [$data['bc_monthly_renew_index'], $data['bc_monthly_renew_total']]     = $this->chartSeries(clone $renews, 'MONTH', 'F', 'count(id)');
        [$data['bc_daily_payment_index'], $data['bc_daily_payment_total']]     = $this->chartSeries((clone $payments)->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY'), 'DAY', 'd M', 'sum(amount)');
        [$data['bc_monthly_payment_index'], $data['bc_monthly_payment_total']] = $this->chartSeries(clone $payments, 'MONTH', 'F', 'sum(amount)');

        return view('admin.renew.index')->with($data);
    }

    public function listRenew(Request $request)
    {
        return view('admin.renew.list')->with([
            'filters' => $this->renewLicenseFilters(),
            'jenis'   => $request->jenis,
        ]);
    }

    public function getDataRenew(Request $request)
    {
        $types = $this->renewLicenseTypes($request->jenis);
        $data  = Renew::where('status', 'success')->where('model_type', 'application')->whereIn('type', array_keys($types))
            ->orderBy('created_at', 'desc')->get();

        $applications = Application::whereIn('id', $data->pluck('model_id'))->get()->keyBy('id');
        $requestors   = Requestor::whereIn('application_id', $data->pluck('model_id'))->get()->keyBy('application_id');
        $paid         = Payment::where('model_type', 'renew')->where('status', 1)->whereIn('model_id', $data->pluck('id'))
            ->groupBy('model_id')->selectRaw('model_id, sum(amount) AS total')->pluck('total', 'model_id');

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('jenis', function ($data) {
                if ($data->type == \App\Http\Controllers\RenewController::EXTENSION_TYPE) {
                    return '<span class="badge bg-warning text-dark">Lanjut Tempoh</span>';
                }
                return '<span class="badge bg-primary text-white">Pembaharuan</span>';
            })
            ->addColumn('name', function ($data) use ($applications) {
                $application = $applications[$data->model_id] ?? null;
                if (empty($application)) {
                    return '-';
                }
                return '<b>' . e($application->name) . '</b><br>' . e($application->ssm_no);
            })
            ->addColumn('requestor', function ($data) use ($requestors) {
                $requestor = $requestors[$data->model_id] ?? null;
                if (empty($requestor)) {
                    return '-';
                }
                return '<b>' . e(strtoupper($requestor->name)) . '</b><br>' . e($requestor->ic_no);
            })
            ->addColumn('paid', function ($data) use ($paid) {
                return number_format($paid[$data->id] ?? 0, 2);
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->created_at));
            })
            ->addColumn('expiration_date', function ($data) {
                return '<span class="text-nowrap">' . date('d-m-Y', strtotime($data->old_expiration_date)) . ' <i class="fa-solid fa-circle-arrow-right text-success"></i> ' . date('d-m-Y', strtotime($data->new_expiration_date)) . '</span>';
            })
            ->addColumn('detail', function ($data) use ($applications) {
                $application = $applications[$data->model_id] ?? null;
                if (empty($application)) {
                    return '';
                }
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white px-3" href="' . url('admin/application/detail') . '/' . $application->ref_no . '">Maklumat</a></div>';
            })
            ->rawColumns(['jenis', 'name', 'requestor', 'expiration_date', 'detail'])
            ->toJson();
    }

    private function renewLicenseFilters()
    {
        return ['pembaharuan' => 'Pembaharuan', 'lanjut' => 'Lanjut Tempoh'];
    }

    private function renewLicenseTypes($jenis)
    {
        $types = [
            'pembaharuan' => ['lesen perniagaan' => 'pembaharuan lesen perniagaan'],
            'lanjut'      => [\App\Http\Controllers\RenewController::EXTENSION_TYPE => \App\Http\Controllers\RenewController::EXTENSION_PAYMENT_TYPE],
        ];
        return $types[$jenis] ?? array_merge($types['pembaharuan'], $types['lanjut']);
    }

    public function indexRenewPermit(Request $request)
    {
        $data['filters']      = PermitType::where('is_active', 1)->pluck('name', 'id')->all();
        $data['filter_param'] = 'permit_type_id';
        $data['filter_value'] = $request->permit_type_id;
        $data['filter_label'] = 'Semua Permit';
        $data['title']        = 'Pembaharuan Permit Penjaja';
        $data['filter_url']   = url('admin/renew_permit');

        $renew_id_array = $this->renewPermitQuery($request->permit_type_id)->pluck('renews.id');

        $data['ttl_renew_success']   = $renew_id_array->count();
        $data['ttl_payment_success'] = Payment::where('status', 1)->where('type', 'pembaharuan permit penjaja')->whereIn('model_id', $renew_id_array)->sum('amount');

        $renews   = Renew::whereIn('id', $renew_id_array);
        $payments = Payment::where('status', 1)->where('type', 'pembaharuan permit penjaja')->whereIn('model_id', $renew_id_array);

        [$data['bc_daily_renew_index'], $data['bc_daily_renew_total']]       = $this->chartSeries((clone $renews)->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY'), 'DAY', 'd M', 'count(id)');
        [$data['bc_monthly_renew_index'], $data['bc_monthly_renew_total']]   = $this->chartSeries(clone $renews, 'MONTH', 'F', 'count(id)');
        [$data['bc_daily_payment_index'], $data['bc_daily_payment_total']]   = $this->chartSeries((clone $payments)->whereRaw('created_at >= DATE(NOW()) - INTERVAL 15 DAY'), 'DAY', 'd M', 'sum(amount)');
        [$data['bc_monthly_payment_index'], $data['bc_monthly_payment_total']] = $this->chartSeries(clone $payments, 'MONTH', 'F', 'sum(amount)');

        return view('admin.renew.index')->with($data);
    }

    public function listRenewPermit(Request $request)
    {
        $data['permit_types']   = PermitType::where('is_active', 1)->get();
        $data['permit_type_id'] = $request->permit_type_id;
        return view('admin.renew_permit.list')->with($data);
    }

    public function getDataRenewPermit(Request $request)
    {
        $data = $this->renewPermitQuery($request->permit_type_id)
            ->select('renews.*')
            ->orderBy('renews.created_at', 'desc')
            ->get();

        $permits      = Permit::whereIn('id', $data->pluck('model_id'))->get()->keyBy('id');
        $owners       = Hawker::whereIn('permit_id', $data->pluck('model_id'))->where('role', 'owner')->get()->keyBy('permit_id');
        $permit_types = PermitType::pluck('name', 'id');

        $period = function ($value) {
            $dates = array_filter(explode(',', (string) $value));
            return '<span class="text-nowrap">' . implode(' - ', array_map(function ($date) {
                return date('d-m-Y', strtotime($date));
            }, $dates)) . '</span>';
        };

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('name', function ($data) use ($permits) {
                $permit = $permits[$data->model_id] ?? null;
                if (empty($permit)) {
                    return '-';
                }
                return '<b>' . e(strtoupper($permit->name)) . '</b><br>' . e($permit->ref_no);
            })
            ->addColumn('hawker', function ($data) use ($owners) {
                $hawker = $owners[$data->model_id] ?? null;
                if (empty($hawker)) {
                    return '-';
                }
                return '<b>' . e(strtoupper($hawker->name)) . '</b><br>' . e($hawker->ic_no);
            })
            ->addColumn('permit_type', function ($data) use ($permits, $permit_types) {
                $permit = $permits[$data->model_id] ?? null;
                return $permit ? ($permit_types[$permit->permit_type_id] ?? '-') : '-';
            })
            ->addColumn('period', function ($data) use ($period) {
                return $period($data->old_expiration_date) . '<br><i class="fa-solid fa-circle-arrow-down text-success"></i><br>' . $period($data->new_expiration_date);
            })
            ->addColumn('date', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->created_at));
            })
            ->addColumn('detail', function ($data) use ($permits) {
                $permit = $permits[$data->model_id] ?? null;
                if (empty($permit)) {
                    return '';
                }
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white px-3" href="' . url('admin/permit/detail') . '/' . $permit->ref_no . '">Maklumat</a></div>';
            })
            ->rawColumns(['name', 'hawker', 'period', 'detail'])
            ->toJson();
    }

    private function renewPermitQuery($permit_type_id = null)
    {
        $query = Renew::where('renews.status', 'success')->where('renews.model_type', 'permit');
        if (!empty($permit_type_id)) {
            $query->join('permits', 'permits.id', '=', 'renews.model_id')
                ->where('permits.permit_type_id', $permit_type_id);
        }
        return $query;
    }

    private function chartSeries($query, $period, $format, $aggregate)
    {
        $rows = $query->groupBy(\DB::raw($period . '(created_at)'))->orderBy('created_at')
            ->get(\DB::raw('created_at AS title, ' . $aggregate . ' AS total'));

        return [
            $rows->map(function ($row) use ($format) {
                return "'" . date($format, strtotime($row->title)) . "'";
            })->implode(','),
            $rows->pluck('total')->implode(','),
        ];
    }
}
