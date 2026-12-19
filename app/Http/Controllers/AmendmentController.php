<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Payment;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Notifications\SendAmendmentCertificate;
use DataTables;
use DB;
use Exception;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class AmendmentController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        return view('amendment.index')->with($data);
    }

    public function list(Request $request)
    {
        $data        = [];
        $data['ssm'] = $request->ssm;
        return view('amendment.list')->with($data);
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
                return '<div class="d-grid gap-2"><a class="btn btn-success text-white btn-sm" href="' . url('pindaan/application/detail') . '/' . $data->ref_no . '/edit' . '">Buat Pindaan</a></div>';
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
        $licenses_info_array = collect($licenses_info_array);
        $activity_descs      = License::groupBy('activity_desc')->where('is_active', 1)->get();

        $data['application']         = $application;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['activity_descs']      = $activity_descs;

        return view('amendment.form')->with($data);
    }

    public function update(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (empty($requestor)) {
            abort(404);
        }
        $representative = Representative::where('application_id', $application->id)->first();

        $highest_activity_amount = ApplicationLicense::leftJoin('licenses', function ($join) use ($application) {
            $join->on('licenses.id', 'application_licenses.license_id');
            $join->where('application_licenses.application_id', $application->id);
        })
            ->where('application_licenses.application_id', $application->id)
            ->max('licenses.amount');
        $charge_price = $highest_activity_amount * 0.2;

        DB::beginTransaction();
        try {
            $ref_no                     = Amendment::refNo();
            $amendment1                 = new Amendment;
            $amendment1->application_id = $application->id;
            $amendment1->ref_no         = $ref_no;

            $total_charge   = 0;
            $total_subtotal = 0;
            $total_price    = 0;
            if ($amendment1->save()) {
                $amendment_company    = 0;
                $amendment_ownership  = 0;
                $amendment_activity   = 0;
                $amendment_store_sign = 0;
                $amendment            = [];
                $old                  = [];
                if (!empty($request->bus_name)) {
                    if ($application->name != $request->bus_name) {
                        $amendment_company            = 1;
                        $amendment['company']['name'] = strtoupper($request->bus_name);
                        $old['company']['name']       = $application->name;
                    }
                }
                if (!empty($request->ssm_no)) {
                    if ($application->ssm_no != $request->ssm_no) {
                        $amendment_company              = 1;
                        $amendment['company']['ssm_no'] = strtoupper($request->ssm_no);
                        $old['company']['ssm_no']       = $application->ssm_no;
                    }
                }
                if (!empty($request->requestor_name)) {
                    if ($requestor->name != $request->requestor_name) {
                        $amendment_ownership                      = 1;
                        $amendment['ownership']['requestor_name'] = strtoupper($request->requestor_name);
                        $old['ownership']['requestor_name']       = $requestor->name;
                    }
                }
                if (!empty($request->requestor_ic_no)) {
                    if ($requestor->ic_no != $request->requestor_ic_no) {
                        $amendment_ownership                       = 1;
                        $amendment['ownership']['requestor_ic_no'] = strtoupper($request->requestor_ic_no);
                        $old['ownership']['requestor_ic_no']       = $requestor->ic_no;
                    }
                }
                if (!empty($request->requestor_phone)) {
                    if (substr($request->requestor_phone, 0, 1) === '0') {
                        $request->requestor_phone = '+6' . $request->requestor_phone;
                    } else {
                        $request->requestor_phone = '+60' . $request->requestor_phone;
                    }
                    if ($requestor->phone != $request->requestor_phone) {
                        $amendment_ownership                       = 1;
                        $amendment['ownership']['requestor_phone'] = strtoupper($request->requestor_phone);
                        $old['ownership']['requestor_phone']       = $requestor->phone;
                    }
                }
                if (!empty($request->requestor_email)) {
                    if ($requestor->email != $request->requestor_email) {
                        $amendment_ownership                       = 1;
                        $amendment['ownership']['requestor_email'] = strtolower($request->requestor_email);
                        $old['ownership']['requestor_email']       = $requestor->email;
                    }
                }
                if (!empty($request->representative_name)) {
                    if ($representative->name != $request->representative_name) {
                        $amendment_ownership                           = 1;
                        $amendment['ownership']['representative_name'] = strtoupper($request->representative_name);
                        $old['ownership']['representative_name']       = $representative->name;
                    }
                }
                if (!empty($request->representative_ic_no)) {
                    if ($representative->ic_no != $request->representative_ic_no) {
                        $amendment_ownership                            = 1;
                        $amendment['ownership']['representative_ic_no'] = strtoupper($request->representative_ic_no);
                        $old['ownership']['representative_ic_no']       = $representative->ic_no;
                    }
                }
                if (!empty($request->representative_phone)) {
                    if (substr($request->representative_phone, 0, 1) === '0') {
                        $request->representative_phone = '+6' . $request->representative_phone;
                    } else {
                        $request->representative_phone = '+60' . $request->representative_phone;
                    }
                    if ($representative->phone != $request->representative_phone) {
                        $amendment_ownership                            = 1;
                        $amendment['ownership']['representative_phone'] = strtoupper($request->representative_phone);
                        $old['ownership']['representative_phone']       = $representative->phone;
                    }
                }
                if (!empty($request->representative_email)) {
                    if ($representative->email != $request->representative_email) {
                        $amendment_ownership                            = 1;
                        $amendment['ownership']['representative_email'] = strtolower($request->representative_email);
                        $old['ownership']['representative_email']       = $representative->email;
                    }
                }
                if (!empty($request->licenses)) {
                    $amendment_activity    = 1;
                    $amendment['activity'] = json_encode($request->licenses);
                }
                if (!empty($request->signs)) {
                    $amendment_store_sign    = 1;
                    $amendment['store_sign'] = json_encode($request->signs);
                }
                if ($amendment_company || $amendment_ownership || $amendment_activity || $amendment_store_sign) {
                    if ($amendment_company) {
                        $amendment_item                 = new AmendmentItem;
                        $amendment_item->amendment_id   = $amendment1->id;
                        $amendment_item->type           = 'company';
                        $amendment_item->operation      = 'change';
                        $amendment_item->old_data       = json_encode($old['company']);
                        $amendment_item->data           = json_encode($amendment['company']);
                        $amendment_item->charge_price   = $charge_price;
                        $amendment_item->subtotal_price = 0;
                        $amendment_item->total_price    = $charge_price;
                        $amendment_item->status         = 'process';
                        $amendment_item->save();

                        $total_charge = $total_charge + $charge_price;
                    }
                    if ($amendment_ownership) {
                        $amendment_item                 = new AmendmentItem;
                        $amendment_item->amendment_id   = $amendment1->id;
                        $amendment_item->type           = 'ownership';
                        $amendment_item->operation      = 'change';
                        $amendment_item->old_data       = json_encode($old['ownership']);
                        $amendment_item->data           = json_encode($amendment['ownership']);
                        $amendment_item->charge_price   = $charge_price;
                        $amendment_item->subtotal_price = 0;
                        $amendment_item->total_price    = $charge_price;
                        $amendment_item->status         = 'process';
                        $amendment_item->save();

                        $total_charge = $total_charge + $charge_price;
                    }
                    if ($amendment_activity) {
                        $license_price = 0.00;
                        foreach ($request->licenses as $license) {
                            $activity_desc = $license['activity_desc'];
                            if (!empty($activity_desc)) {
                                if (!empty($license['activity'])) {
                                    foreach ($license['activity'] as $activity) {
                                        if (!empty($activity['size'])) {
                                            $activity_name = $activity['activity'];
                                            $size          = (int) $activity['size'];
                                            if (!empty($activity_name)) {
                                                if ($activity_name == 'PEJABAT URUSAN') {
                                                    $license_find = License::where('activity_desc', $activity_name);
                                                } else {
                                                    $license_find = License::where('activity_desc', $activity_desc);
                                                }
                                                if ($activity_name != 'MENIAGA' && $activity_name != 'PEJABAT URUSAN') {
                                                    $license_find = $license_find->where('activity', $activity_name);
                                                }
                                                $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                                $license_find = $license_find->first();

                                                $license_price = $license_price + $license_find->amount;
                                            } else {
                                                throw new Exception('Aktiviti tidak dipilih');
                                            }
                                        } else {
                                            throw new Exception('Saiz keluasan premis tidak di isi');
                                        }
                                    }
                                } else {
                                    throw new Exception('Aktiviti tidak dipilih');
                                }
                            } else {
                                throw new Exception('Aktiviti tidak dipilih');
                            }
                        }
                        $amendment_item                 = new AmendmentItem;
                        $amendment_item->amendment_id   = $amendment1->id;
                        $amendment_item->type           = 'activity';
                        $amendment_item->operation      = 'add';
                        $amendment_item->data           = json_encode($amendment['activity']);
                        $amendment_item->charge_price   = 0;
                        $amendment_item->subtotal_price = $license_price;
                        $amendment_item->total_price    = $license_price;
                        $amendment_item->status         = 'process';
                        $amendment_item->save();

                        $total_subtotal = $total_subtotal + $license_price;
                    }
                    if ($amendment_store_sign) {
                        $store_sign_price = 0.00;
                        foreach ($request->signs as $sign) {
                            $store_sign_price = $store_sign_price + $sign['price'];
                        }
                        $amendment_item                 = new AmendmentItem;
                        $amendment_item->amendment_id   = $amendment1->id;
                        $amendment_item->type           = 'store_sign';
                        $amendment_item->operation      = 'add';
                        $amendment_item->data           = json_encode($amendment['store_sign']);
                        $amendment_item->charge_price   = 0;
                        $amendment_item->subtotal_price = $store_sign_price;
                        $amendment_item->total_price    = $store_sign_price;
                        $amendment_item->status         = 'process';
                        $amendment_item->save();

                        $total_subtotal = $total_subtotal + $store_sign_price;
                    }
                    $amendment_item                 = new AmendmentItem;
                    $amendment_item->amendment_id   = $amendment1->id;
                    $amendment_item->type           = 'charge';
                    $amendment_item->operation      = 'charge';
                    $amendment_item->data           = '';
                    $amendment_item->charge_price   = 20.00;
                    $amendment_item->subtotal_price = 0.00;
                    $amendment_item->total_price    = 20.00;
                    $amendment_item->status         = 'process';
                    $amendment_item->save();

                    $total_subtotal = $total_subtotal + 20.00;

                    $amendment1->charge_price   = $total_charge;
                    $amendment1->subtotal_price = $total_subtotal;
                    $amendment1->total_price    = $total_charge + $total_subtotal;
                    $amendment1->status         = 'process';
                    $amendment1->payment_status = 'pending';
                    $amendment1->save();
                } else {
                    DB::rollback();
                    Session::flash('icon', 'success');
                    Session::flash('message', 'No changes were made');
                    return redirect()->back();
                }
            }
            DB::commit();
            Session::flash('icon', 'success');
            Session::flash('message', 'Pindaan telah berjaya direkod, Sila semak semula info sebelum buat bayaran');
            return redirect(url('/pindaan/detail' . '/' . $ref_no));
        } catch (Exception $ex) {
            DB::rollback();
            Session::flash('icon', 'error');
            Session::flash('message', $ex->getMessage());
            return redirect()->back();
        }
    }

    public function detail(Request $request, $ref_no)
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

        $data['amendment'] = $amendment;
        $data['ref_no']    = $application->ref_no;
        return view('amendment.detail')->with($data);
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

        $amendment = Amendment::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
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

        $data['banks']       = $obj;
        $data['amendment']   = $amendment;
        $data['application'] = $application;
        $data['ref_no']      = $ref_no;
        $data['test']        = 0;
        $data['action']      = url('pindaan/payment/proceed') . '/' . $ref_no;
        return view('amendment.payment.checkout')->with($data);
    }

    public function proceed1(Request $request, $ref_no)
    {
        $amendment = Amendment::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($amendment)) {
            abort(404);
        }
        $application = Application::find($amendment->application_id);
        if (empty($application)) {
            abort(404);
        }
        $amount  = $amendment->total_price;
        $randStr = '30' . date('y') . strtotime('now') . rand(10, 99);
        $refNo   = 'LO' . $randStr;

        $payment                 = new Payment;
        $payment->type           = 'pindaan lesen perniagaan';
        $payment->ref_no         = $refNo;
        $payment->application_id = $application->id;
        $payment->amendment_id   = $amendment->id;
        $payment->amount         = $amount;
        $payment->channel        = 01;
        $payment->status         = 0;
        $payment->save();

        header('Location: http://ilesen.test/api/pindaan/payment/result/' . $refNo);
        exit();
    }

    public function result1(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->first();
        if (empty($payment)) {
            abort(404);
        }
        $application = Application::find($payment->application_id);
        if (empty($application)) {
            abort(404);
        }
        $amendment = Amendment::find($payment->amendment_id);
        if (empty($amendment)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                if ($amendment->payment_status == 'pending') {
                    $this->processAmendment($application->id, $amendment->id);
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
                                    "contentSid"       => "HXadc5cc31e5d6142042d897ca5940761d",
                                    "contentVariables" => '{
                                        "1":"' . $requestor->name . '",
                                        "2":"' . $link . '"
                                    }',
                                    "body"             => "Your Message",
                                )
                            );
                    }
                    $amendment->status         = 'success';
                    $amendment->payment_status = 'success';
                    $amendment->save();
                    $application->total_price = $application->total_price + $amendment->subtotal_price;
                    $application->save();
                }
            } else {
                $amendment                 = Amendment::find($payment->amendment_id);
                $amendment->payment_status = 'failed';
                $application->save();
            }
        }
        $data['payment'] = $payment;
        return view('amendment.payment.receipt')->with($data);
    }

    public function processAmendment($application_id, $amendment_id)
    {
        $application = Application::find($application_id);
        if (empty($application)) {
            abort(404);
        }
        $amendment = Amendment::find($amendment_id);
        if (empty($amendment)) {
            abort(404);
        }
        $amendment_items = AmendmentItem::where('amendment_id', $amendment->id)->get();
        if (empty($amendment_items)) {
            abort(404);
        }
        foreach ($amendment_items as $amendment_item) {
            if ($amendment_item->type == 'company') {
                $amendment_company = json_decode($amendment_item['data'], true);
                if (array_key_exists('name', $amendment_company)) {
                    $application->name = $amendment_company['name'];
                    $application->save();
                }
                if (array_key_exists('ssm_no', $amendment_company)) {
                    $application->ssm_no = $amendment_company['ssm_no'];
                    $application->save();
                }
            } elseif ($amendment_item->type == 'ownership') {
                $requestor           = Requestor::where('application_id', $application->id)->first();
                $amendment_ownership = json_decode($amendment_item['data'], true);
                if (array_key_exists('requestor_name', $amendment_ownership)) {
                    $requestor->name = $amendment_ownership['requestor_name'];
                    $requestor->save();
                }
                if (array_key_exists('requestor_ic_no', $amendment_ownership)) {
                    $requestor->ic_no = $amendment_ownership['requestor_ic_no'];
                    $requestor->save();
                }
                if (array_key_exists('requestor_email', $amendment_ownership)) {
                    $requestor->email = $amendment_ownership['requestor_email'];
                    $requestor->save();
                }
                if (array_key_exists('requestor_phone', $amendment_ownership)) {
                    $requestor->phone = $amendment_ownership['requestor_phone'];
                    $requestor->save();
                }
                $representative = Representative::where('application_id', $application->id)->first();
                if (!empty($representative)) {
                    if (array_key_exists('representative_name', $amendment_ownership)) {
                        $representative->name = $amendment_ownership['representative_name'];
                        $representative->save();
                    }
                    if (array_key_exists('representative_ic_no', $amendment_ownership)) {
                        $representative->ic_no = $amendment_ownership['representative_ic_no'];
                        $representative->save();
                    }
                    if (array_key_exists('representative_email', $amendment_ownership)) {
                        $representative->email = $amendment_ownership['representative_email'];
                        $representative->save();
                    }
                    if (array_key_exists('representative_phone', $amendment_ownership)) {
                        $representative->phone = $amendment_ownership['representative_phone'];
                        $representative->save();
                    }
                }
            } elseif ($amendment_item->type == 'activity') {
                if ($amendment_item->operation == 'add') {
                    $amendment_activity = json_decode($amendment_item['data'], true);
                    $licenses           = json_decode($amendment_activity, true);
                    foreach ($licenses as $license) {
                        $activity_desc = $license['activity_desc'];
                        foreach ($license['activity'] as $activity) {
                            if (!empty($activity['size'])) {
                                $activity_name = $activity['activity'];
                                $size          = (int) $activity['size'];
                                if ($activity_name == 'PEJABAT URUSAN') {
                                    $license_find = License::where('activity_desc', $activity_name);
                                } else {
                                    $license_find = License::where('activity_desc', $activity_desc);
                                }
                                if ($activity_name != 'MENIAGA' && $activity_name != 'PEJABAT URUSAN') {
                                    $license_find = $license_find->where('activity', $activity_name);
                                }
                                $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                $license_find = $license_find->first();

                                if (!empty($license_find)) {
                                    $application_license                 = new ApplicationLicense;
                                    $application_license->application_id = $application->id;
                                    $application_license->license_id     = $license_find->id;
                                    $application_license->size           = $size;
                                    $application_license->save();
                                } else {
                                    \Log::info($amendment_item->id . ' not found');
                                }
                            }
                        }
                    }
                }
            } elseif ($amendment_item->type == 'store_sign') {
                if ($amendment_item->operation == 'add') {
                    $amendment_store_sign = json_decode($amendment_item['data'], true);
                    $signs                = json_decode($amendment_store_sign, true);
                    foreach ($signs as $sign) {
                        $store_sign                 = new StoreSign;
                        $store_sign->application_id = $application->id;
                        $store_sign->size           = $sign['size'];
                        $store_sign->description    = $sign['description'];
                        $store_sign->price          = $sign['price'];
                        if (!empty($sign['double_side'])) {
                            $store_sign->double_side = $sign['double_side'];
                        } else {
                            $store_sign->double_side = 0;
                        }
                        $store_sign->save();
                    }
                }
            } elseif ($amendment_item->type == 'kakilima') {
                if ($amendment_item->operation == 'add') {
                    $kakilimas = json_decode($amendment_item['data'], true);
                    foreach ($kakilimas as $kakilima) {
                        $license_find = License::where('activity_code', $kakilima)->first();
                        if (!empty($license_find)) {
                            $application_license                 = new ApplicationLicense;
                            $application_license->application_id = $application->id;
                            $application_license->license_id     = $license_find->id;
                            $application_license->size           = 100;
                            $application_license->save();
                        }
                    }
                }
            }
            $amendment_item->status = 'success';
            $amendment_item->save();
        }
    }

    public function proceed(Request $request, $ref_no)
    {
        $amendment = Amendment::where('ref_no', $ref_no)->where('payment_status', 'pending')->first();
        if (empty($amendment)) {
            abort(404);
        }
        $application = Application::find($amendment->application_id);
        if (empty($application)) {
            abort(404);
        }
        $amount       = $amendment->total_price;
        $randStr      = '30' . date('y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/pindaan/payment/result/';
        $url_callback = config('app.url') . '/pindaan/payment/callback/';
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
        $payment->type           = 'pindaan lesen perniagaan';
        $payment->ref_no         = $refNo;
        $payment->application_id = $application->id;
        $payment->amendment_id   = $amendment->id;
        $payment->amount         = $amount;
        $payment->channel        = $request->bank_channel;
        $payment->status         = 0;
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
                    $application = Application::find($payment->application_id);
                    if (empty($application)) {
                        abort(404);
                    }
                    $amendment = Amendment::find($payment->amendment_id);
                    if (empty($amendment)) {
                        abort(404);
                    }
                    if ($amendment->payment_status == 'pending') {
                        $this->processAmendment($application->id, $amendment->id);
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
                                        "contentSid"       => "HXadc5cc31e5d6142042d897ca5940761d",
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
                            $requestor->notify(new SendAmendmentCertificate($content1));
                        }
                        $representative = Representative::where('application_id', $application->id)->first();
                        if (!empty($representative->phone)) {
                            $message = $twilio->messages
                                ->create("whatsapp:" . $representative->phone, // to
                                    array(
                                        "from"             => "whatsapp:+60393880470", // from
                                        "contentSid"       => "HXadc5cc31e5d6142042d897ca5940761d",
                                        "contentVariables" => '{
                                            "1":"' . $representative->name . '",
                                            "2":"' . $link . '"
                                    }',
                                        "body"             => "Your Message",
                                    )
                                );
                        }
                        if (!empty($representative->email)) {
                            $content2 = [
                                'subject' => 'MPS iLESEN',
                                'name'    => $representative->name,
                                'link'    => $link,
                                'sendTo'  => 'mail',
                            ];
                            $representative->notify(new SendAmendmentCertificate($content2));
                        }
                    }
                    $amendment->status         = 'success';
                    $amendment->payment_status = 'success';
                    $amendment->save();
                    $application->total_price = $application->total_price + $amendment->subtotal_price;
                    $application->save();

                    if (empty($amendment->mps_status)) {
                        // START MPS API SAVELESEN //
                        // END MPS API SAVELESEN //
                    }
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
}
