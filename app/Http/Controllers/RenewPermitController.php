<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Notifications\SendRenewPermitCertificate;
use Carbon\Carbon;
use DataTables;
use DB;
use Exception;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class RenewPermitController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        return view('renew.permit.index')->with($data);
    }

    public function getData(Request $request)
    {
        $ic              = preg_replace('/[^0-9]/', '', $request->ic);
        $permit_id_array = Hawker::whereRaw("REGEXP_REPLACE(ic_no, '[^0-9]', '') = ?", [$ic])->pluck('permit_id');
        $data            = Permit::whereIn('id', $permit_id_array)
            ->whereIn('permit_type_id', [1, 7, 9, 10, 12])
            ->where('status', 'success')
            ->where('payment_status', 'success')
            ->get();

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                if (strtotime($data->tarikh_tamat) <= now()->addMonths(1)->timestamp) {
                    return '<div class="d-grid gap-2"><a class="btn btn-success text-white btn-sm" href="' . url('permit/pembaharuan/detail') . '/' . $data->ref_no . '/edit' . '">Buat Pembaharuan</a></div>';
                } else {
                    return '<span class="badge bg-success text-white">Lesen Masih Sah<br><br>Pembaharuan Belum Diperlukan</span>';
                }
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
                return date('d/m/Y', strtotime($data->tarikh_mula)) . ' - ' . date('d/m/Y', strtotime($data->tarikh_tamat));
            })
            ->addColumn('address', function ($data) {
                $address = Address::where('permit_id', $data->id)->first();
                $html    = '';
                $html .= $address->street . '<br>';
                $html .= $address->district . '<br>';
                $html .= $address->city . ', ' . $address->postcode . '<br>';
                $html .= $address->unit;
                return $html;
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker', 'address'])
            ->toJson();
    }

    public function edit(Request $request, $ref_no)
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

        $duration = Carbon::parse($permit->tarikh_mula)->diffInDays($permit->tarikh_tamat);

        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['duration']    = $duration;

        return view('renew.permit.form')->with($data);
    }

    public function update(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->first();
        if (empty($permit)) {
            abort(404);
        }

        $ref_no                     = Renew::refNo();
        $renew                      = new Renew;
        $renew->ref_no              = $ref_no;
        $renew->model_type          = 'permit';
        $renew->model_id            = $permit->id;
        $renew->type                = 'permit penjaja';
        $renew->old_expiration_date = $permit->tarikh_mula . ',' . $permit->tarikh_tamat;
        $renew->new_expiration_date = $request->new_tarikh_mula . ',' . $request->new_tarikh_tamat;
        $renew->total_price         = $permit->total_price;
        $renew->status              = 'pending';
        $renew->payment_status      = 'pending';
        $renew->save();

        return redirect(url('permit/pembaharuan/checkout/' . $ref_no));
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
        if ($renew->model_type == 'permit') {
            $permit = Permit::find($renew->model_id);
            if (empty($permit)) {
                abort(404);
            }
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['banks']       = $obj;
        $data['ref_no']      = $ref_no;
        $data['test']        = 0;
        $data['action']      = url('permit/pembaharuan/payment/proceed') . '/' . $ref_no;

        return view('renew.permit.payment.checkout')->with($data);
    }

    public function proceed(Request $request, $ref_no)
    {
        $renew = Renew::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($renew)) {
            abort(404);
        }
        $permit = Permit::find($renew->model_id);
        if (empty($permit)) {
            abort(404);
        }
        $amount       = $permit->total_price;
        $randStr      = '70' . date('y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/permit/pembaharuan/payment/result/';
        $url_callback = config('app.url') . '/permit/pembaharuan/payment/callback/';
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
        $payment->type       = 'pembaharuan permit penjaja';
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
                    $permit = Permit::find($renew->model_id);
                    if (empty($permit)) {
                        abort(404);
                    }
                    if ($renew->payment_status == 'pending') {
                        $sid    = config('app.twilio_sid');
                        $token  = config('app.twilio_token');
                        $twilio = new Twilio($sid, $token);

                        $link   = url('/') . '/permit/certificate' . '/' . $permit->ref_no;
                        $hawker = Hawker::where('permit_id', $permit->id)->first();
                        if (!empty($hawker->phone)) {
                            $message = $twilio->messages
                                ->create("whatsapp:" . $hawker->phone, // to
                                    array(
                                        "from"             => "whatsapp:+60393880470", // from
                                        "contentSid"       => "HX2b659e8cde232e80e0cb8d3a1d354c42",
                                        "contentVariables" => '{
                                            "1":"' . $hawker->name . '",
                                            "2":"' . $link . '"
                                    }',
                                        "body"             => "Your Message",
                                    )
                                );
                        }
                        if (!empty($hawker->email)) {
                            $content1 = [
                                'subject' => 'MPS iLESEN',
                                'name'    => $hawker->name,
                                'link'    => $link,
                                'sendTo'  => 'mail',
                            ];
                            $hawker->notify(new SendRenewPermitCertificate($content1));
                        }
                    }
                    $renew->status         = 'success';
                    $renew->payment_status = 'success';
                    $renew->save();

                    $new_expiration_date  = explode(',', $renew->new_expiration_date);
                    $permit->tarikh_mula  = $new_expiration_date[0];
                    $permit->tarikh_tamat = $new_expiration_date[1];
                    $permit->save();

                    if (empty($permit->mps_status)) {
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
        return view('renew.permit.payment.receipt')->with($data);
    }

    public function proceed1(Request $request, $ref_no)
    {
        $renew = Renew::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($renew)) {
            abort(404);
        }
        $permit = Permit::find($renew->model_id);
        if (empty($permit)) {
            abort(404);
        }
        $amount  = $permit->total_price;
        $randStr = '70' . date('y') . strtotime('now') . rand(10, 99);
        $refNo   = 'LO' . $randStr;

        $payment             = new Payment;
        $payment->type       = 'pembaharuan permit penjaja';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'renew';
        $payment->model_id   = $renew->id;
        $payment->amount     = $amount;
        $payment->channel    = 01;
        $payment->status     = 0;
        $payment->save();

        header('Location: http://ilesen.test/api/permit/pembaharuan/payment/result/' . $refNo);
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
        $permit = Permit::find($renew->model_id);
        if (empty($permit)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                if ($renew->payment_status == 'pending') {
                    $sid    = config('app.twilio_sid');
                    $token  = config('app.twilio_token');
                    $twilio = new Twilio($sid, $token);
                    $link   = url('/') . '/permit/certificate' . '/' . $permit->ref_no;
                    $hawker = Hawker::where('permit_id', $permit->id)->first();
                    if (!empty($hawker->phone)) {
                        $message = $twilio->messages
                            ->create("whatsapp:" . $hawker->phone, // to
                                array(
                                    "from"             => "whatsapp:+60393880470", // from
                                    "contentSid"       => "HX2b659e8cde232e80e0cb8d3a1d354c42",
                                    "contentVariables" => '{
                                        "1":"' . $hawker->name . '",
                                        "2":"' . $link . '"
                                    }',
                                    "body"             => "Your Message",
                                )
                            );
                    }
                    $renew->status         = 'success';
                    $renew->payment_status = 'success';
                    $renew->save();

                    $new_expiration_date  = explode(',', $renew->new_expiration_date);
                    $permit->tarikh_mula  = $new_expiration_date[0];
                    $permit->tarikh_tamat = $new_expiration_date[1];
                    $permit->save();
                }
            } else {
                $renew->payment_status = 'failed';
                $renew->save();
            }
        }
        $data['payment'] = $payment;
        return view('renew.permit.payment.receipt')->with($data);
    }
}
