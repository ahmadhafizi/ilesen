<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\Hawker;
use App\Models\License;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Notifications\SendCertificate;
use App\Notifications\SendPaylater;
use App\Notifications\SendUpdatedCertificate;
use App\Notifications\SendUpdatedPermit;
use App\Services\MpsLicense;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class PaymentController extends Controller
{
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

        $application = Application::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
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
        $business_address = Address::where('application_id', $application->id)->first();
        if ($business_address->location == 'KOMERSIAL') {
            $fee = 50;
        } else {
            $fee = 100;
        }
        $total_price = $license_price + $store_sign_price + $cagaran_price + $fee;

        // if ($application->id == 5789 || $application->id == 5084 || $application->id == 5726) {
        //     $total_price    = $total_price - 100;
        //     $data['deduct'] = 100;
        // } elseif ($application->id == 5760) {
        //     $total_price    = $total_price - 200;
        //     $data['deduct'] = 200;
        // } else {
        //     //
        // }
        $data['banks']            = $obj;
        $data['application']      = $application;
        $data['license_price']    = $license_price;
        $data['store_sign_price'] = $store_sign_price;
        $data['total_price']      = $total_price;
        $data['fee']              = $fee;
        $data['ref_no']           = $ref_no;
        $data['test']             = 0;
        $data['action']           = url('payment/proceed') . '/' . $ref_no;
        return view('payment.checkout')->with($data);
    }

    public function proceed(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($application)) {
            abort(404);
        }

        // START PAYLATER
        if ($request->pay == 'paylater') {
            $sid       = config('app.twilio_sid');
            $token     = config('app.twilio_token');
            $twilio    = new Twilio($sid, $token);
            $link      = url('/payment/checkout') . '/' . $application->ref_no;
            $requestor = Requestor::where('application_id', $application->id)->first();
            if (!empty($requestor->phone)) {
                send_whatsapp($requestor->phone, "HX24e5219a77e0fcfc44632109a4ae0a55", [
                    "1" => $requestor->name,
                    "2" => $link,
                ]);
            }
            if (!empty($requestor->email)) {
                $content1 = [
                    'subject' => 'MPS iLESEN',
                    'name'    => $requestor->name,
                    'link'    => $link,
                    'sendTo'  => 'mail',
                ];
                $requestor->notify(new SendPaylater($content1));
            }
            $representative = Representative::where('application_id', $application->id)->first();
            if (!empty($representative->phone)) {
                send_whatsapp($representative->phone, "HX24e5219a77e0fcfc44632109a4ae0a55", [
                    "1" => $representative->name,
                    "2" => $link,
                ]);
            }
            if (!empty($representative->email)) {
                $content2 = [
                    'subject' => 'MPS iLESEN',
                    'name'    => $representative->name,
                    'link'    => $link,
                    'sendTo'  => 'mail',
                ];
                $requestor->notify(new SendPaylater($content2));
            }
            return redirect('/');
        }
        // END PAYLATER

        // if ($application->id == 5789 || $application->id == 5084 || $application->id == 5726) {
        //     $amount = $application->total_price - 100;
        // } elseif ($application->id == 5760) {
        //     $amount = $application->total_price - 200;
        // } else {
        //     $amount = $application->total_price;
        // }

        $amount       = $application->total_price;
        $randStr      = date('Y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/payment/result/';
        $url_callback = config('app.url') . '/payment/callback/';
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

        $payment                 = new Payment;
        $payment->ref_no         = $refNo;
        $payment->application_id = $application->id;
        $payment->amount         = $amount;
        $payment->channel        = $request->bank_channel;
        $payment->status         = 0;
        $payment->save();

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
                    $application = Application::find($payment->application_id);
                    if ($application->payment_status == 'pending') {
                        $sid    = config('app.twilio_sid');
                        $token  = config('app.twilio_token');
                        $twilio = new Twilio($sid, $token);

                        $link         = url('/') . '/certificate' . '/' . $application->ref_no;
                        $link_receipt = url('/') . '/receipt' . '/' . $payment->ref_no;
                        $requestor    = Requestor::where('application_id', $application->id)->first();
                        if (!empty($requestor->phone)) {
                            send_whatsapp($requestor->phone, "HX211e089a71063862bd136a84ad221fbb", [
                                "1" => $requestor->name,
                                "2" => $link,
                                "3" => $link_receipt,
                            ]);
                        }
                        if (!empty($requestor->email)) {
                            $content1 = [
                                'subject'      => 'MPS iLESEN',
                                'name'         => $requestor->name,
                                'link'         => $link,
                                'link_receipt' => $link_receipt,
                                'sendTo'       => 'mail',
                            ];
                            $requestor->notify(new SendCertificate($content1));
                        }
                        $representative = Representative::where('application_id', $application->id)->first();
                        if (!empty($representative->phone)) {
                            send_whatsapp($representative->phone, "HX211e089a71063862bd136a84ad221fbb", [
                                "1" => $representative->name,
                                "2" => $link,
                                "3" => $link_receipt,
                            ]);
                        }
                        if (!empty($representative->email)) {
                            $content2 = [
                                'subject'      => 'MPS iLESEN',
                                'name'         => $representative->name,
                                'link'         => $link,
                                'link_receipt' => $link_receipt,
                                'sendTo'       => 'mail',
                            ];
                            $representative->notify(new SendCertificate($content2));
                        }
                        $application->expiration_date = date('Y-m-d', strtotime('+6 months'));
                        $application->notification    = 1;
                    }
                    $address = Address::where('application_id', $application->id)->first();
                    if ($address->zone == 1) {
                        $fail_no_end = '(G)';
                    } elseif ($address->zone == 2) {
                        $fail_no_end = '(S)';
                    } elseif ($address->zone == 3) {
                        $fail_no_end = '(K)';
                    } else {
                        $fail_no_end = '(R)';
                    }

                    $application->status         = 'Success';
                    $application->payment_status = 'success';
                    if ($application->id != 3908 && empty(Application::where('id', $application->id)->value('mps_status'))) {
                        $application->account_no   = 'LO-' . rand(100000, 999999);
                        $application->series_no    = date('Y') . rand(10000000, 99999999);
                        $application->file_no      = 'MPS 2/6-' . rand(100, 999) . ' ' . $fail_no_end;
                        $application->generated_at = now();
                    }
                    $application->save();

                    app(MpsLicense::class)->send($payment);
                } else {
                    $application                 = Application::find($payment->application_id);
                    $application->payment_status = 'failed';
                    $application->save();
                }
            }
        } else {
            abort(404);
        }
        $data['payment'] = $payment;
        return view('payment.receipt')->with($data);
    }

    public function result1(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->where('type', MpsLicense::PAYMENT_TYPE)->where('status', 1)->first();
        if (empty($payment)) {
            abort(404);
        }

        app(MpsLicense::class)->send($payment);

        $data['payment'] = $payment;
        return view('payment.receipt')->with($data);
    }

    public function result2(Request $request, $payment_ref_no)
    {
        // $payment     = Payment::where('ref_no', $payment_ref_no)->first();
        // $application = Application::find($payment->application_id);
        // // START MPS API SAVERESIT //
        // $secret_key1 = 'L3S3NO32O2G_';
        // $payload1    = 'L' . '83639' . '#' . $payment->amount . '_L3S3N_' . 'MYL000000003';
        // $token1      = hash_hmac('sha256', $payload1, $secret_key1);

        // $somedata1 = array(
        //     'datePayment' => '2026-04-07',
        //     'timePayment' => '09:49:00',
        //     'noakaun'     => '83639',
        //     'amnt'        => '650.00',
        //     'rstno'       => 'MYL000000003',
        //     'refno'       => $payment->ref_no,
        //     'token'       => $token1,
        // );
        // \Log::info($somedata1);

        // $curl1 = curl_init();
        // curl_setopt($curl1, CURLOPT_URL, 'https://apisim.mps.gov.my/api/ilesen/saveresit');
        // curl_setopt($curl1, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($curl1, CURLOPT_POST, true);
        // curl_setopt($curl1, CURLOPT_POSTFIELDS, $somedata1);

        // $response1 = curl_exec($curl1);
        // $info1     = curl_getinfo($curl1);
        // $err1      = curl_error($curl1);
        // curl_close($curl1);

        // $response1 = json_decode($response1, true);
        // \Log::info($response1, $info1, $err1);
        // $payment->mps_status  = $response1['status'];
        // $payment->mps_message = $response1['message'];
        // $payment->save();
        // // END MPS API SAVERESIT //
    }

    public function sendUpdatedCertificate(Request $request, $ref_no)
    {
        $sid    = config('app.twilio_sid');
        $token  = config('app.twilio_token');
        $twilio = new Twilio($sid, $token);

        $application = Application::where('ref_no', $ref_no)->first();
        $link        = url('/') . '/certificate' . '/' . $application->ref_no;
        $date        = date('d/m/Y', strtotime('now'));

        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor->phone)) {
            send_whatsapp($requestor->phone, "HX13d6da48570fc0449aa766ab20ea9bdb", [
                "1" => $requestor->name,
                "2" => $date,
                "3" => $link,
            ]);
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
        $representative = Representative::where('application_id', $application->id)->first();
        if (!empty($representative->phone)) {
            send_whatsapp($representative->phone, "HX13d6da48570fc0449aa766ab20ea9bdb", [
                "1" => $representative->name,
                "2" => $date,
                "3" => $link,
            ]);
        }
        if (!empty($representative->email)) {
            $content2 = [
                'subject' => 'MPS ILesen',
                'name'    => $representative->name,
                'date'    => $date,
                'link'    => $link,
                'sendTo'  => 'mail',
            ];
            $representative->notify(new SendUpdatedCertificate($content2));
        }

        $application->notification = 2;
        $application->save();
    }

    public function sendUpdatedPermit(Request $request, $ref_no)
    {
        $sid    = config('app.twilio_sid');
        $token  = config('app.twilio_token');
        $twilio = new Twilio($sid, $token);

        $permit = Permit::where('ref_no', $ref_no)->first();
        $link   = url('/') . '/permit/certificate' . '/' . $permit->ref_no;
        $date   = date('d/m/Y', strtotime('now'));

        $hawker = Hawker::where('permit_id', $permit->id)->first();
        if (!empty($hawker->phone)) {
            send_whatsapp($hawker->phone, "HX330dfd6f61922c22bf843ede022112e9", [
                "1" => $hawker->name,
                "2" => $date,
                "3" => $link,
            ]);
        }
        if (!empty($hawker->email)) {
            $content1 = [
                'subject' => 'MPS ILesen',
                'name'    => $hawker->name,
                'date'    => $date,
                'link'    => $link,
                'sendTo'  => 'mail',
            ];
            $hawker->notify(new SendUpdatedPermit($content1));
        }
    }

    public function sendPaymentFailed(Request $request)
    {
        // 5789 5084 5726
        // 5760
        $amount = 'RM100';
        // $amount      = 'RM200';
        $application = Application::find(5084);
        $sid         = config('app.twilio_sid');
        $token       = config('app.twilio_token');
        $twilio      = new Twilio($sid, $token);
        $requestor   = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor->phone)) {
            send_whatsapp($requestor->phone, "HXab5d5132fee3eb367cfd34bce220565f", [
                "1" => $requestor->name,
                "2" => $amount,
                "3" => url('/payment/checkout/') . '/' . $application->ref_no,
            ]);
        }
    }

    public function proceedTest(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($application)) {
            abort(404);
        }
        $amount                  = $application->total_price;
        $randStr                 = date('Y') . strtotime('now') . rand(10, 99);
        $refNo                   = 'LO' . $randStr;
        $payment                 = new Payment;
        $payment->ref_no         = $refNo;
        $payment->application_id = $application->id;
        $payment->amount         = $amount;
        $payment->channel        = $request->bank_channel;
        $payment->status         = 0;
        $payment->save();

        header('Location: http://ilesen.test/api/payment/result/' . $refNo);
        exit();
    }

    public function resultTest(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->first();
        if (empty($payment)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                $application = Application::find($payment->application_id);
                if ($application->payment_status == 'pending') {
                    $sid    = config('app.twilio_sid');
                    $token  = config('app.twilio_token');
                    $twilio = new Twilio($sid, $token);

                    $link         = url('/') . '/certificate' . '/' . $application->ref_no;
                    $link_receipt = url('/') . '/receipt' . '/' . $payment->ref_no;
                    $requestor    = Requestor::where('application_id', $application->id)->first();
                    if (!empty($requestor->phone)) {
                        send_whatsapp($requestor->phone, "HX211e089a71063862bd136a84ad221fbb", [
                            "1" => $requestor->name,
                            "2" => $link,
                            "3" => $link_receipt,
                        ]);
                    }
                }
                $address = Address::where('application_id', $application->id)->first();
                if ($address->zone == 1) {
                    $fail_no_end = '(G)';
                } elseif ($address->zone == 2) {
                    $fail_no_end = '(S)';
                } elseif ($address->zone == 3) {
                    $fail_no_end = '(K)';
                } else {
                    $fail_no_end = '(R)';
                }

                $application->status         = 'Success';
                $application->payment_status = 'success';
                if ($application->id != 3908) {
                    $application->account_no   = 'LO-' . rand(100000, 999999);
                    $application->series_no    = date('Y') . rand(10000000, 99999999);
                    $application->file_no      = 'MPS 2/6-' . rand(100, 999) . ' ' . $fail_no_end;
                    $application->generated_at = now();
                }
                $application->save();
            } else {
                $application                 = Application::find($payment->application_id);
                $application->payment_status = 'failed';
                $application->save();
            }
        }
        $data['payment'] = $payment;
        return view('payment.receipt')->with($data);
    }
}
