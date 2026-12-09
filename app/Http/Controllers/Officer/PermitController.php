<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\FileIC;
use App\Models\FilePermitDocument;
use App\Models\FileSSM;
use App\Models\Hawker;
use App\Models\Permit;
use App\Models\PermitType;
use App\Notifications\SendPermitApprove;
use App\Notifications\SendPermitReject;
use DataTables;
use DB;
use Illuminate\Http\Request;
use Session;
use Twilio\Rest\Client as Twilio;

class PermitController extends Controller
{
    public function indexSuccess(Request $request)
    {
        return view('officer1.success.index');
    }

    public function getDataSuccess(Request $request)
    {
        $data = Permit::where('status', 'success')->orderBy('id', 'desc')->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer1/permit/detail') . '/' . $data->ref_no . '">Lihat</a></div>';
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
            ->addColumn('zone', function ($data) {
                $address = Address::where('permit_id', $data->id)->first();
                return $address->unit;
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker'])
            ->toJson();
    }

    public function indexProcessing(Request $request)
    {
        return view('officer1.processing.index');
    }

    public function getDataProcessing(Request $request)
    {
        $data = Permit::where('status', 'processing')->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer1/permit/edit') . '/' . $data->ref_no . '">Semakan</a></div>';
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
            ->addColumn('zone', function ($data) {
                $address = Address::where('permit_id', $data->id)->first();
                $html    = '';
                $html .= $address->street . '<br>';
                $html .= $address->district . '<br>';
                $html .= $address->city . ', ' . $address->postcode . '<br>';
                $zones = [
                    1 => 'Gombak',
                    2 => 'Selayang',
                    3 => 'Kepong',
                    4 => 'Rawang',
                ];
                $html .= '<select class="form-select form-select-sm zone-select" data-address-id="' . $address->id . '" style="font-size: 100%;">';
                foreach ($zones as $value => $name) {
                    $selected = ($address->unit == $name) ? 'selected' : '';
                    $html .= '<option value="' . $name . '" ' . $selected . '>'
                        . $name
                        . '</option>';
                }
                $html .= '</select>';
                return $html;
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker', 'zone'])
            ->toJson();
    }

    public function detail(Request $request, $ref_no)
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
        return view('officer1.detail')->with($data);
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
        return view('officer1.processing.form')->with($data);
    }

    public function approve(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->first();
        if (empty($permit)) {
            abort(404);
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (empty($hawker)) {
            abort(404);
        }
        $address = Address::where('permit_id', $permit->id)->where('type', 'business')->first();
        if (empty($address)) {
            abort(404);
        }
        $hawker->name  = $request->hawker_name;
        $hawker->ic_no = $request->hawker_ic_no;
        $hawker->phone = $request->hawker_phone;
        $hawker->email = $request->hawker_email;
        $hawker->save();

        $address->street   = $request->address_street;
        $address->district = $request->address_district;
        $address->city     = $request->address_city;
        $address->postcode = $request->address_postcode;
        $address->unit     = $request->address_unit;
        $address->save();

        $permit->status                    = 'approved';
        $permit->tarikh_mula               = $request->permit_tarikh_mula;
        $permit->tarikh_tamat              = $request->permit_tarikh_tamat;
        $permit->name                      = $request->permit_name;
        $permit->ssm_no                    = $request->permit_ssm_no;
        $permit->activity_type             = $request->permit_activity_type;
        $permit->activity_description      = $request->permit_activity_description;
        $permit->waktu_operasi             = $request->permit_waktu_operasi;
        $permit->bilangan_hari             = $request->permit_bilangan_hari;
        $permit->bilangan_bulan            = $request->permit_bilangan_bulan;
        $permit->bilangan_meja             = $request->permit_bilangan_meja;
        $permit->bilangan_petak            = $request->permit_bilangan_petak;
        $permit->bilangan_unit_gegantung   = $request->permit_bilangan_unit_gegantung;
        $permit->bilangan_unit_pelekat     = $request->permit_bilangan_unit_pelekat;
        $permit->bilangan_tempoh           = $request->permit_bilangan_tempoh;
        $permit->bilangan_penjaja_kelompok = $request->permit_bilangan_penjaja_kelompok;
        $permit->charge_permit             = $request->permit_charge_permit;
        $permit->charge_sticker            = $request->permit_charge_sticker;
        $permit->charge_cagaran            = $request->permit_charge_cagaran;
        $permit->charge_parking            = $request->permit_charge_parking;
        $permit->charge_khemah             = $request->permit_charge_khemah;
        $permit->charge_assistant          = $request->permit_charge_assistant;
        $permit->charge_visualiklan        = $request->permit_charge_visualiklan;
        $permit->total_price               = $request->permit_charge_permit + $request->permit_charge_sticker + $request->permit_charge_cagaran + $request->permit_charge_parking + $request->permit_charge_khemah + $request->permit_charge_assistant + $request->permit_charge_visualiklan + $permit->charge_processing;
        $permit->mps_remark                = $request->mps_remark;
        $permit->save();

        $sid          = config('app.twilio_sid');
        $token        = config('app.twilio_token');
        $twilio       = new Twilio($sid, $token);
        $link_payment = url('/') . '/permit/permohonan/checkout/complete' . '/' . $permit->ref_no;
        $hawker       = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (!empty($hawker->phone)) {
            $message = $twilio->messages
                ->create("whatsapp:" . $hawker->phone, // to
                    array(
                        "from"             => "whatsapp:+60393880470", // from
                        "contentSid"       => "HXf114de13c17e1cf0f4dd5c8c6054c9e5",
                        "contentVariables" => '{
                            "1":"' . $hawker->name . '",
                            "2":"' . $link_payment . '"
                        }',
                        "body"             => "Your Message",
                    )
                );
        }
        if (!empty($hawker->email)) {
            $content1 = [
                'subject'      => 'MPS iLESEN',
                'name'         => $hawker->name,
                'link_payment' => $link_payment,
                'sendTo'       => 'mail',
            ];
            $hawker->notify(new SendPermitApprove($content1));
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Telah berjaya menghantar message pembayaran ke penjaja');
        return redirect(url('/officer1/home'));
    }

    public function reject(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->first();
        if (empty($permit)) {
            abort(404);
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (empty($hawker)) {
            abort(404);
        }

        $sid         = config('app.twilio_sid');
        $token       = config('app.twilio_token');
        $twilio      = new Twilio($sid, $token);
        $link_reject = url('/') . '/permit/rejected' . '/' . $permit->ref_no;

        if (!empty($hawker->phone)) {
            $message = $twilio->messages
                ->create("whatsapp:" . $hawker->phone, // to
                    array(
                        "from"             => "whatsapp:+60393880470", // from
                        "contentSid"       => "HX78d3a7384ab1bd291f1bd445197f9e4d",
                        "contentVariables" => '{
                            "1":"' . $hawker->name . '",
                            "2":"' . $link_reject . '"
                        }',
                        "body"             => "Your Message",
                    )
                );
        }
        if (!empty($hawker->email)) {
            $content1 = [
                'subject'     => 'MPS iLESEN',
                'name'        => $hawker->name,
                'link_reject' => $link_reject,
                'sendTo'      => 'mail',
            ];
            $hawker->notify(new SendPermitReject($content1));
        }

        $permit->status        = 'rejected';
        $permit->reject_remark = $request->reject_remark;
        $permit->rejected_at   = now();
        $permit->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Telah berjaya menghantar message permohonan ditolak ke penjaja');
        return redirect(url('/officer1/permit/processing'));
    }

    public function indexApproved(Request $request)
    {
        return view('officer1.approved.index');
    }

    public function getDataApproved(Request $request)
    {
        $data = Permit::where('status', 'approved')->where('permit_type_id', '!=', 8)->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer1/permit/detail') . '/' . $data->ref_no . '">Lihat</a></div>';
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
            ->addColumn('zone', function ($data) {
                $address = Address::where('permit_id', $data->id)->first();
                return $address->unit;
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker'])
            ->toJson();
    }

    public function indexRejected(Request $request)
    {
        return view('officer1.rejected.index');
    }

    public function getDataRejected(Request $request)
    {
        $data = Permit::where('status', 'rejected')->where('permit_type_id', '!=', 8)->get();
        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('detail', function ($data) {
                return '<div class="d-grid gap-2"><a class="btn btn-primary text-white btn-sm px-3" href="' . url('officer1/permit/detail') . '/' . $data->ref_no . '">Lihat</a></div>';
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
            ->addColumn('zone', function ($data) {
                $address = Address::where('permit_id', $data->id)->first();
                return $address->unit;
            })
            ->rawColumns(['detail', 'name', 'activity', 'hawker'])
            ->toJson();
    }

    public function changeZone(Request $request)
    {
        $address       = Address::find($request->address_id);
        $address->unit = $request->zone;
        $address->save();

        return response()->json([
            'success' => true,
            'message' => 'Zone berjaya dikemaskini.',
        ]);
    }
}
