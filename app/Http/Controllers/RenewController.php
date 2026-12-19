<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Payment;
use App\Models\Renew;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Notifications\SendRenewCertificate;
use DataTables;
use DB;
use Exception;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class RenewController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        return view('renew.index')->with($data);
    }

    public function getData(Request $request)
    {
        $data = Application::whereIn('status', ['Success', 'migrated'])->where('file_no', 'not like', '%ktk%')
        // ->whereYear('expiration_date', now()->year)
            ->orderBy('generated_at', 'desc');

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
                if (date('Y', strtotime($data->expiration_date)) == date('Y')) {
                    return '<div class="d-grid gap-2"><a class="btn btn-success text-white btn-sm" href="' . url('pembaharuan/application/detail') . '/' . $data->ref_no . '/edit' . '">Buat Pembaharuan</a></div>';
                } else {
                    return '<span class="badge bg-success text-white">Lesen Telah Diperbaharui</span>';
                }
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
        if ($business_address->location == 'KOMERSIAL') {
            // $licenses_info_array[$i]['code']   = '';
            // $licenses_info_array[$i]['desc']   = 'FI PEMPROSESAN';
            // $licenses_info_array[$i]['amount'] = '50.00';
            $data['processing_charge'] = '50.00';
        } elseif ($business_address->location == 'INDUSTRI') {
            // $licenses_info_array[$i]['code']   = '';
            // $licenses_info_array[$i]['desc']   = 'FI PEMPROSESAN';
            // $licenses_info_array[$i]['amount'] = '100.00';
            $data['processing_charge'] = '100.00';
        } else {
            // for the one migrated from mps system
            $data['processing_charge'] = '0.00';
        }
        $licenses_info_array = collect($licenses_info_array);
        $activity_descs      = License::groupBy('activity_desc')->where('is_active', 1)->get();

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['activity_descs']      = $activity_descs;

        return view('renew.form')->with($data);
    }

    public function update(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $application->company_size           = $request->company_size;
        $application->total_employees        = $request->total_employees;
        $application->foreign_employees      = $request->foreign_employees;
        $application->expected_new_employees = $request->expected_new_employees;
        $application->save();

        if (substr($request->requestor_phone, 0, 1) === '0') {
            $requestor_phone = '+6' . $request->requestor_phone;
        } else {
            $requestor_phone = '+60' . $request->requestor_phone;
        }
        $requestor        = Requestor::where('application_id', $application->id)->first();
        $requestor->phone = $requestor_phone;
        $requestor->email = strtolower($request->requestor_email);
        $requestor->save();

        $expiration_date = date('d-m-Y', strtotime($application->expiration_date));
        if ($application->license_name === 'LESEN PERNIAGAAN') {
            $new_expiration_date = date('d-m-Y', strtotime('last day of December next year', strtotime($application->expiration_date)));
        } else {
            $new_expiration_date = date('d-m-Y', strtotime('+6 months', strtotime($application->expiration_date)));
        }
        $ref_no                     = Renew::refNo();
        $renew                      = new Renew;
        $renew->ref_no              = $ref_no;
        $renew->model_type          = 'application';
        $renew->model_id            = $application->id;
        $renew->type                = 'lesen perniagaan';
        $renew->old_expiration_date = $application->expiration_date;
        $renew->new_expiration_date = $new_expiration_date;
        $renew->total_price         = $application->total_price;
        $renew->status              = 'pending';
        $renew->payment_status      = 'pending';
        $renew->save();

        return redirect(url('pembaharuan/checkout/' . $ref_no));
    }

    public function checkout(Request $request, $ref_no)
    {
        $bankList = 'https://payment.mps.gov.my/fpx/bankList.php';
        $curl     = curl_init();
        curl_setopt($curl, CURLOPT_POST, 0);
        curl_setopt($curl, CURLOPT_URL, $bankList);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $resultbank = curl_exec($curl);
        $info       = curl_getinfo($curl);
        curl_close($curl);
        $obj = json_decode($resultbank);

        $renew = Renew::where('ref_no', $ref_no)->first();
        if (empty($renew)) {
            abort(404);
        }
        if ($renew->model_type == 'application') {
            $application = Application::find($renew->model_id);
            if (empty($application)) {
                abort(404);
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
            if ($business_address->location == 'KOMERSIAL') {
                // $licenses_info_array[$i]['code']   = '';
                // $licenses_info_array[$i]['desc']   = 'FI PEMPROSESAN';
                // $licenses_info_array[$i]['amount'] = '50.00';
                $data['processing_charge'] = '50.00';
            } elseif ($business_address->location == 'INDUSTRI') {
                // $licenses_info_array[$i]['code']   = '';
                // $licenses_info_array[$i]['desc']   = 'FI PEMPROSESAN';
                // $licenses_info_array[$i]['amount'] = '100.00';
                $data['processing_charge'] = '100.00';
            } else {
                // for the one migrated from mps system
                $data['processing_charge'] = '0.00';
            }
            $licenses_info_array         = collect($licenses_info_array);
            $data['licenses_info_array'] = $licenses_info_array;
            $data['application']         = $application;
        }

        $data['banks']  = $obj;
        $data['ref_no'] = $ref_no;
        $data['test']   = 0;
        $data['action'] = url('pembaharuan/payment/proceed') . '/' . $ref_no;
        return view('renew.payment.checkout')->with($data);
    }

    public function proceed(Request $request, $ref_no)
    {
        $renew = Renew::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($renew)) {
            abort(404);
        }
        $application = Application::find($renew->model_id);
        if (empty($application)) {
            abort(404);
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if ($business_address->location == 'KOMERSIAL') {
            $processing_charge = 50;
        } elseif ($business_address->location == 'INDUSTRI') {
            $processing_charge = 100;
        } else {
            $processing_charge = 0;
        }
        $amount       = $application->total_price - $processing_charge;
        $randStr      = '60' . date('y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/pembaharuan/payment/result/';
        $url_callback = config('app.url') . '/pembaharuan/payment/callback/';
        $url          = config('app.mpspay_url');

        if ($request->bank_channel == 01) {
            $api      = 'admin/api_generator.php?api_name=register_payment';
            $somedata = array(
                'payment_ref_no'             => $refNo,
                'payment_description'        => 'Payment for ' . substr($refNo, 4),
                'payment_amount'             => $amount,
                'channel'                    => $request->bank_channel,
                'web_return_address'         => $url_result . $refNo,
                'web_service_return_address' => $url_callback . $refNo,
                'buyer_bank'                 => $request->bank_id,
                'vcode'                      => $vcode,
                'merchant_id'                => $merchantID,
            );
        } elseif ($request->bank_channel == 05) {
            $api      = 'mpgs/payment.php';
            $somedata = array(
                'payment_ref_no'             => $refNo,
                'payment_description'        => 'Payment for ' . substr($refNo, 4),
                'payment_amount'             => $amount,
                'channel'                    => $request->bank_channel,
                'web_return_address'         => $url_result . $refNo,
                'web_service_return_address' => $url_callback . $refNo,
            );
        } else {
            abort(404);
        }

        if (!payment_bypassed()) {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url . $api);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_ENCODING, '');
            curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
            curl_setopt($curl, CURLOPT_TIMEOUT, 0);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($curl, CURLOPT_POSTFIELDS, $somedata);

            $response = curl_exec($curl);
            $info     = curl_getinfo($curl);
            $err      = curl_error($curl);
            curl_close($curl);
        }

        $payment             = new Payment;
        $payment->type       = 'pembaharuan lesen perniagaan';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'renew';
        $payment->model_id   = $renew->id;
        $payment->amount     = $amount;
        $payment->channel    = $request->bank_channel;
        $payment->status     = 0;
        $payment->save();

        // Local: skip MPS Pay and go straight to the result page as paid
        if (payment_bypassed()) {
            return payment_bypass_redirect($url_result . $refNo);
        }

        if ($request->bank_channel == 05) {
            echo $response;
        } else {
            $responseArray = json_decode($response, true);
            if ($responseArray["status"] == "success") {
                header('Location: ' . $url . 'fpx/payment_secure.php?code=' . $responseArray["code"]);
                exit();
            } else {
                Session::flash('icon', 'error');
                Session::flash('message', 'Sorry there is an error, please try again. ' . $responseArray["message"]);
                return redirect()->back();
            }
        }
    }

    public function result(Request $request, $payment_ref_no)
    {
        $billNo   = array($payment_ref_no);
        $somedata = array(
            'invoiceNo' => json_encode($billNo),
        );
        if (payment_bypassed()) {
            $result = payment_bypass_result($payment_ref_no);
        } else {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, config('app.mpspay_url') . 'admin/api_generator.php?api_name=requery_mypay');
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_ENCODING, '');
            curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
            curl_setopt($curl, CURLOPT_TIMEOUT, 0);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, 'POST');
            curl_setopt($curl, CURLOPT_POSTFIELDS, $somedata);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);

            $result = curl_exec($curl);
            $info   = curl_getinfo($curl);
            $err    = curl_error($curl);
            curl_close($curl);
        }

        $result_payment = json_decode($result);
        $result_payment = json_encode($result_payment[0][0]);
        $result_payment = json_decode($result_payment, true);

        if (!empty($result_payment)) {
            $payment = Payment::where('ref_no', $payment_ref_no)->first();
            if (empty($payment)) {
                abort(404);
            }
            $payment->description          = (!empty($result_payment['PAYMENT_DESCRIPTION'])) ? $result_payment['PAYMENT_DESCRIPTION'] : null;
            $payment->amount               = (!empty($result_payment['PAYMENT_AMOUNT'])) ? $result_payment['PAYMENT_AMOUNT'] : null;
            $payment->channel              = (!empty($result_payment['CHANNEL'])) ? $result_payment['CHANNEL'] : null;
            $payment->transaction_id       = (!empty($result_payment['TRANSACTION_ID'])) ? $result_payment['TRANSACTION_ID'] : null;
            $payment->transaction_order_no = (!empty($result_payment['TRANSACTION_ORDER_NO'])) ? $result_payment['TRANSACTION_ORDER_NO'] : null;
            $payment->transaction_time     = (!empty($result_payment['TRANSACTION_TIME'])) ? $result_payment['TRANSACTION_TIME'] : null;
            $payment->transaction_amount   = (!empty($result_payment['TRANSACTION_AMOUNT'])) ? $result_payment['TRANSACTION_AMOUNT'] : null;
            $payment->status               = (!empty($result_payment['STATUS'])) ? $result_payment['STATUS'] : null;
            $payment->status_description   = (!empty($result_payment['STATUS_DESCRIPTION'])) ? $result_payment['STATUS_DESCRIPTION'] : null;
            $payment->buyer_bank_id        = (!empty($result_payment['BUYER_BANK_ID'])) ? $result_payment['BUYER_BANK_ID'] : null;
            $payment->buyer_bank_name      = (!empty($result_payment['BUYER_BANK_NAME'])) ? $result_payment['BUYER_BANK_NAME'] : null;
            $payment->skey                 = (!empty($result_payment['SKEY'])) ? $result_payment['SKEY'] : null;
            if ($payment->save()) {
                if ($payment->status == 1) {
                    $renew = Renew::find($payment->model_id);
                    if (empty($renew)) {
                        abort(404);
                    }
                    $application = Application::find($renew->model_id);
                    if (empty($application)) {
                        abort(404);
                    }
                    if ($renew->payment_status == 'pending') {
                        $sid    = config('app.twilio_sid');
                        $token  = config('app.twilio_token');
                        $twilio = new Twilio($sid, $token);

                        $link      = url('/') . '/certificate' . '/' . $application->ref_no;
                        $requestor = Requestor::where('application_id', $application->id)->first();
                        if (!empty($requestor->phone)) {
                            $message = $twilio->messages
                                ->create("whatsapp:" . $requestor->phone, // to
                                    array(
                                        "from"             => "whatsapp:+60393880470", // from
                                        "contentSid"       => "HX735c13716d89e0469d14115be6ad0878",
                                        "contentVariables" => '{
                                            "1":"' . $requestor->name . '",
                                            "2":"' . $link . '"
                                    }',
                                        "body"             => "Your Message",
                                    )
                                );
                        }
                        if (!empty($requestor->email)) {
                            $content1 = [
                                'subject' => 'MPS iLESEN',
                                'name'    => $requestor->name,
                                'link'    => $link,
                                'sendTo'  => 'mail',
                            ];
                            $requestor->notify(new SendRenewCertificate($content1));
                        }
                    }
                    $renew->status         = 'success';
                    $renew->payment_status = 'success';
                    $renew->save();

                    if ($application->status == 'migrated') {
                        $application->status = 'Success';
                    }
                    $application->expiration_date = $renew->new_expiration_date;
                    $application->save();

                    if (empty($application->mps_status)) {
                        // START MPS API SAVELESEN //
                        // END MPS API SAVELESEN //
                    }
                } else {
                    $renew->payment_status = 'failed';
                    $renew->save();
                }
            }
        } else {
            abort(404);
        }
        $data['payment'] = $payment;
        return view('renew.payment.receipt')->with($data);
    }

    public function proceed1(Request $request, $ref_no)
    {
        $renew = Renew::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($renew)) {
            abort(404);
        }
        $application = Application::find($renew->model_id);
        if (empty($application)) {
            abort(404);
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if ($business_address->location == 'KOMERSIAL') {
            $processing_charge = 50;
        } elseif ($business_address->location == 'INDUSTRI') {
            $processing_charge = 100;
        } else {
            $processing_charge = 0;
        }
        $amount  = $application->total_price - $processing_charge;
        $randStr = '60' . date('y') . strtotime('now') . rand(10, 99);
        $refNo   = 'LO' . $randStr;

        $payment             = new Payment;
        $payment->type       = 'pembaharuan lesen perniagaan';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'renew';
        $payment->model_id   = $renew->id;
        $payment->amount     = $amount;
        $payment->channel    = 01;
        $payment->status     = 0;
        $payment->save();

        header('Location: http://ilesen.test/api/pembaharuan/payment/result/' . $refNo);
        exit();
    }

    public function result1(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->first();
        if (empty($payment)) {
            abort(404);
        }
        $renew = Renew::find($payment->model_id);
        if (empty($renew)) {
            abort(404);
        }
        $application = Application::find($renew->model_id);
        if (empty($application)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                if ($renew->payment_status == 'pending') {
                    $sid       = config('app.twilio_sid');
                    $token     = config('app.twilio_token');
                    $twilio    = new Twilio($sid, $token);
                    $link      = url('/') . '/certificate' . '/' . $application->ref_no;
                    $requestor = Requestor::where('application_id', $application->id)->first();
                    if (!empty($requestor->phone)) {
                        $message = $twilio->messages
                            ->create("whatsapp:" . $requestor->phone, // to
                                array(
                                    "from"             => "whatsapp:+60393880470", // from
                                    "contentSid"       => "HX735c13716d89e0469d14115be6ad0878",
                                    "contentVariables" => '{
                                        "1":"' . $requestor->name . '",
                                        "2":"' . $link . '"
                                    }',
                                    "body"             => "Your Message",
                                )
                            );
                    }
                    $renew->status         = 'success';
                    $renew->payment_status = 'success';
                    $renew->save();

                    if ($application->status == 'migrated') {
                        $application->status = 'Success';
                    }
                    $application->expiration_date = $renew->new_expiration_date;
                    $application->save();
                }
            } else {
                $renew->payment_status = 'failed';
                $renew->save();
            }
        }
        $data['payment'] = $payment;
        return view('renew.payment.receipt')->with($data);
    }
}
