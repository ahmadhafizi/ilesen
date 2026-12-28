<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\OneTimePassword;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Notifications\SendCancellationCertificate;
use App\Notifications\SendOtpCode;
use App\Services\MpsCancellation;
use DataTables;
use DB;
use Exception;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class ApplicationTerminateController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        return view('application.terminate.index')->with($data);
    }

    public function getData(Request $request)
    {
        $data = Application::where('status', 'Success')->orderBy('generated_at', 'desc');

        if (!empty($request->ssm)) {
            $search = trim($request->ssm);
            $data   = $data->where(function ($q) use ($search) {
                $q->where('ssm_no', $search)
                    ->orWhereRaw("SUBSTRING_INDEX(ssm_no, ' ', 1) = ?", [$search])
                    ->orWhereRaw("
                        TRIM(
                            BOTH ')' FROM
                            SUBSTRING_INDEX(
                                SUBSTRING_INDEX(ssm_no, '(', -1),
                                ')',
                                1
                            )
                        ) = ?
                ", [$search]);
            });
        } else {
            $data = $data->where('ssm_no', 'A1234567890');
        }
        $data = $data->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('company', function ($data) {
                $html = '';
                $html .= $data->name;
                $html .= '<br>';
                $html .= $data->ssm_no;
                return $html;
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('application_id', $data->id)->where('type', 'business')->first();
                $html    = '';
                $html .= $address->unit;
                $html .= '<br>';
                $html .= $address->street;
                $html .= '<br>';
                $html .= $address->district;
                $html .= '<br>';
                $html .= $address->postcode . ' ' . $address->city;
                $html .= '<br>';

                return $html;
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
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-success text-white btn-sm" href="' . url('pembatalan/application/detail') . '/' . $data->ref_no . '/edit' . '">Buat Pembatalan</a></div>';
            })
            ->rawColumns(['company', 'address', 'detail'])
            ->toJson();
    }

    public function edit(Request $request, $ref_no)
    {
        $data        = [];
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $representative = Representative::where('application_id', $application->id)->first();
        if (!empty($representative)) {
            $data['representative'] = $representative;
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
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
        $activity_descs      = License::groupBy('activity_desc')->where('is_active', 1)->get();

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['activity_descs']      = $activity_descs;

        return view('application.terminate.form')->with($data);
    }

    public function update(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->where('status', 'Success')->first();
        if (empty($application)) {
            abort(404);
        }

        $otp_session = 'pembatalan_otp.' . $application->id;
        if ((int) $request->session()->get($otp_session) < now()->subMinutes(30)->timestamp) {
            Session::flash('icon', 'error');
            Session::flash('message', 'Sila sahkan kod OTP sebelum meneruskan pembatalan lesen.');
            return redirect()->back()->withInput();
        }
        $reason = trim((string) $request->cancellation_reason);
        if ($reason === '') {
            Session::flash('icon', 'error');
            Session::flash('message', 'Sila nyatakan alasan pembatalan lesen');
            return redirect()->back();
        }

        $application->terminated_at = now();
        $application->status        = 'terminated';
        $application->remark        = $reason;
        $application->save();
        $request->session()->forget($otp_session);
        app(MpsCancellation::class)->send($application);
        \Log::info('Public batalkan lesen id:' . $application->id . ' - ref_no:' . $application->ref_no);

        $sid       = config('app.twilio_sid');
        $token     = config('app.twilio_token');
        $twilio    = new Twilio($sid, $token);
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor->phone)) {
            send_whatsapp($requestor->phone, "HX065be8b92261ac514879090f89e70512", [
                "1" => $requestor->name,
            ]);
        }
        if (!empty($requestor->email)) {
            $content = [
                'subject' => 'MPS ILesen',
                'name'    => $requestor->name,
                'sendTo'  => 'mail',
            ];
            $requestor->notify(new SendCancellationCertificate($content));
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Lesen anda telah dibatalkan');
        return redirect('/');
    }

    public function requestOtp(Request $request, $ref_no)
    {
        DB::beginTransaction();
        try {
            $application = Application::where('ref_no', $ref_no)->where('status', 'Success')->first();
            if (empty($application)) {
                throw new Exception('Lesen tidak ditemui');
            }
            $otp_code        = OneTimePassword::generateCode('pembatalan lesen');
            $otp             = new OneTimePassword;
            $otp->model_type = 'application';
            $otp->model_id   = $application->id;
            $otp->type       = 'pembatalan lesen';
            $otp->code       = $otp_code;
            $otp->duration   = 5;
            if ($otp->save()) {
                $sid       = config('app.twilio_sid');
                $token     = config('app.twilio_token');
                $twilio    = new Twilio($sid, $token);
                $requestor = Requestor::where('application_id', $application->id)->first();
                if (!empty($requestor->phone)) {
                    send_whatsapp($requestor->phone, "HXd22adb767546f98eca0be5a61846cf95", [
                        "1" => $otp_code,
                    ]);
                }
                if (!empty($requestor->email)) {
                    $content = [
                        'subject'  => 'MPS ILesen',
                        'otp_code' => $otp_code,
                        'sendTo'   => 'mail',
                    ];
                    $requestor->notify(new SendOtpCode($content));
                }
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Kod OTP telah berjaya dihantar ke nombor telefon berdaftar anda.',
                ]);

            } else {
                throw new Exception('Error');
            }
        } catch (Exception $ex) {
            DB::rollback();
            return response()->json([
                'success'  => false,
                'verified' => false,
                'message'  => $ex->getMessage(),
            ]);
        }
    }

    public function verifyOtp(Request $request, $ref_no)
    {
        try {
            $application = Application::where('ref_no', $ref_no)->where('status', 'Success')->first();
            if (empty($application)) {
                throw new Exception('Lesen tidak ditemui');
            }
            $otp = OneTimePassword::where('code', $request->otp_code)
                ->where('type', 'pembatalan lesen')
                ->where('model_type', 'application')
                ->where('model_id', $application->id)
                ->first();
            if (empty($otp)) {
                throw new Exception('OTP code tidak ditemui');
            }
            if ($otp->created_at->lt(now()->subMinutes(5))) {
                throw new Exception('Kod OTP telah tamat tempoh. Sila mohon kod OTP baharu.');
            }
            $request->session()->put('pembatalan_otp.' . $application->id, now()->timestamp);
            return response()->json([
                'success'  => true,
                'verified' => true,
                'message'  => 'Kod OTP berjaya disahkan.',
            ]);
        } catch (Exception $ex) {
            DB::rollback();
            return response()->json([
                'success'  => false,
                'verified' => false,
                'message'  => $ex->getMessage(),
            ]);
        }
    }
}
