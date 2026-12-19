<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\FileIC;
use App\Models\FilePermitDocument;
use App\Models\FileSSM;
use App\Models\FillingAssistance;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitDocument;
use App\Models\PermitType;
use App\Models\User;
use App\Notifications\SendPermitCertificate;
use App\Notifications\SendPermitProcessing;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Exception;
use Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Session;
use Spatie\Permission\Models\Role;
use Storage;
use Twilio\Rest\Client as Twilio;

class PermitController extends Controller
{
    public function step0(Request $request)
    {
        $permit_types         = PermitType::where('is_active', 1)->get()->groupBy('group');
        $data['permit_types'] = $permit_types;
        if (!empty($request->ptid)) {
            $ptid         = PermitType::find($request->ptid);
            $data['ptid'] = $ptid->code;
        }
        if (session()->has('ref_no')) {
            $ref_no = session()->get('ref_no');
            $permit = Permit::where('ref_no', $ref_no)->first();
            if (!empty($permit)) {
                $data['ref_no'] = $ref_no;
                $data['permit'] = $permit;
                return view('permit.step0')->with($data);
            } else {
                $permit               = new Permit;
                $permit->license_name = 'PERMIT PENJAJA SEMENTARA';
                $permit->ref_no       = session()->get('ref_no');
                $permit->step         = 1;
                $permit->save();
                $data['ref_no'] = session()->get('ref_no');
                return view('permit.step0')->with($data);
            }
        } else {
            $ref_no               = random_str(12);
            $permit               = new Permit;
            $permit->license_name = 'PERMIT PENJAJA SEMENTARA';
            $permit->ref_no       = $ref_no;
            $permit->step         = 1;
            $permit->save();
            session()->put('ref_no', $ref_no);
            $data['ref_no'] = $ref_no;
            return view('permit.step0')->with($data);
        }
    }

    public function step0submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($request->permit_type_id)) {
            $permit->permit_type_id = $request->permit_type_id;
            $permit->step           = 1;
            $permit->save();
            return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step1'));
        } else {
            Session::flash('icon', 'error');
            Session::flash('message', 'Tiada pilihan jenis permit');
            return redirect()->back();
        }
    }

    public function step1(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $permit_documents = PermitDocument::where('permit_type_id', $permit->permit_type_id)->get();
        if (!empty($permit_documents)) {
            $data['permit_documents'] = $permit_documents;
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        return view('permit.step1')->with($data);
    }

    public function step1submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->step = 2;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step2'));
    }

    public function step2(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        return view('permit.step2')->with($data);
    }

    public function step2submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->step = 3;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step3'));
    }

    public function step3(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $file_ic = FileIC::where('permit_id', $permit->id)->orderBy('id', 'desc')->first();
        if (empty($file_ic)) {
            abort(404);
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (!empty($hawker)) {
            $data['hawker'] = $hawker;
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['file_ic']     = $file_ic;
        return view('permit.step3')->with($data);
    }

    public function step3submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (empty($request->fNama) && empty($request->fNoIC) && empty($request->fWarganegara) && empty($request->fTelefon) && empty($request->fEmail)) {
            return redirect()->back();
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (empty($hawker)) {
            $hawker            = new Hawker;
            $hawker->permit_id = $permit->id;
            $hawker->role      = 'owner';
        }
        if (substr($request->fTelefon, 0, 1) === '0') {
            $fTelefon = '+6' . $request->fTelefon;
        } else {
            $fTelefon = '+60' . $request->fTelefon;
        }
        $hawker->name    = $request->fNama;
        $hawker->ic_no   = $request->fNoIC;
        $hawker->citizen = $request->fWarganegara;
        $hawker->phone   = $fTelefon;
        $hawker->email   = $request->fEmail;
        $hawker->save();
        $permit->step = 4;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step4'));
    }

    public function step4(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $file_ic = FileIC::where('permit_id', $permit->id)->orderBy('id', 'desc')->first();
        if (empty($file_ic)) {
            abort(404);
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['file_ic']     = $file_ic;
        return view('permit.step4')->with($data);
    }

    public function step4submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->name                       = $request->company_name;
        $permit->ssm_no                     = $request->ssm_no;
        $permit->activity_type              = $request->pAktiviti;
        $permit->activity_description       = $request->pKeterangan;
        $permit->tarikh_mula                = $request->pTarikhMula;
        $permit->tarikh_tamat               = $request->pTarikhTamat;
        $permit->bilangan_hari              = $request->pHari;
        $permit->bilangan_bulan             = $request->pBulan;
        $permit->bilangan_di_kaki_lima      = (!empty($request->pDiKakiLima)) ? $request->pDiKakiLima . '-' . $request->pWaktuMulaDiKakiLima . '-' . $request->pWaktuTamatDiKakiLima : null;
        $permit->bilangan_di_parking        = (!empty($request->pDiParking)) ? $request->pDiParking . '-' . $request->pWaktuMulaDiParking . '-' . $request->pWaktuTamatDiParking : null;
        $permit->bilangan_di_kawasan_lapang = (!empty($request->pDiKawasanLapang)) ? $request->pDiKawasanLapang . '-' . $request->pWaktuMulaDiKawasanLapang . '-' . $request->pWaktuTamatDiKawasanLapang : null;
        $permit->bilangan_meja              = $request->pMeja;
        $permit->bilangan_tapak             = $request->pTapak;
        $permit->bilangan_petak             = $request->pPetak;
        $permit->bilangan_unit_gegantung    = $request->pGegantung;
        $permit->bilangan_unit_pelekat      = $request->pPelekat;
        $permit->bilangan_tempoh            = $request->pTempoh;
        $permit->bilangan_penjaja_kelompok  = $request->pPenjaja;
        $permit->bilangan_pembantu          = $request->pJumlahPembantu;
        $permit->bilangan_visualiklan       = $request->pVisualIklan;
        $permit->saiz_harga_gegantung       = $request->pHargaGegantung;
        $permit->waktu_operasi              = $request->pWaktuMula . ' - ' . $request->pWaktuTamat;
        $permit->ada_makanan_minuman        = $request->pMakanan;
        $permit->ada_gunting_rambut         = $request->pGunting;
        $permit->dalam_bangunan             = $request->pBangunan;
        $permit->atas_parking               = $request->pParking;
        $permit->ada_permit_khemah          = $request->pPermitKhemah;
        $permit->charge_cagaran             = $request->cagaran;
        $permit->charge_sticker             = $request->caj_sticker;
        $permit->charge_parking             = $request->caj_parking;
        $permit->charge_permit              = $request->caj_permit;
        $permit->charge_assistant           = $request->caj_staff;
        $permit->charge_khemah              = $request->caj_khemah;
        $permit->charge_visualiklan         = $request->caj_visualiklan;
        $permit->charge_processing          = $request->fi_proses;
        $permit->total_price                = $request->jumlah;
        $permit->save();

        $hawkers = Hawker::where('permit_id', $permit->id)->where('role', 'helper')->get();
        if (!empty($hawkers)) {
            foreach ($hawkers as $hawker) {
                $hawker->delete();
            }
        }
        if (!empty($request->pembantu)) {
            foreach ($request->pembantu as $hawker_helper) {
                $hawker            = new Hawker;
                $hawker->permit_id = $permit->id;
                $hawker->role      = 'helper';
                $hawker->name      = ucwords($hawker_helper['name']);
                $hawker->ic_no     = $hawker_helper['id'];
                $hawker->save();
            }
        }
        $permit->step = 5;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step5'));
    }

    public function step5(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        return view('permit.step5')->with($data);
    }

    public function step5submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $address = Address::where('permit_id', $permit->id)->where('type', 'business')->first();
        if (empty($address)) {
            $address            = new Address;
            $address->permit_id = $permit->id;
            $address->type      = 'business';
        }
        $address->street   = ucwords($request->resJalan);
        $address->district = ucwords($request->resTaman);
        $address->postcode = ucwords($request->resPoskod);
        $address->city     = ucwords($request->resBandar);
        $address->unit     = ucwords($request->resNegeri);
        $address->lat      = ucwords($request->gpsLat);
        $address->lng      = ucwords($request->gpsLng);
        $address->save();

        $permit_type = PermitType::find($permit->permit_type_id);
        if ($permit_type->is_ssm) {
            $permit->step = 6;
            $permit->save();
            return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step6'));
        } else {
            $permit->step = 7;
            $permit->save();
            return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step7'));
        }
    }

    public function step6(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        if (!$permit_type->is_ssm) {
            return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step7'));
        }
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        return view('permit.step6')->with($data);
    }

    public function step6submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->name   = $request->fNamaSyarikat;
        $permit->ssm_no = $request->fNoSSM;
        $permit->step   = 7;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step7'));
    }

    public function step7(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $permit_documents         = PermitDocument::where('permit_type_id', $permit_type->id)->where('document_category', 'simpan')->where('is_active', 1)->get();
        $data['ref_no']           = $ref_no;
        $data['permit']           = $permit;
        $data['permit_type']      = $permit_type;
        $data['permit_documents'] = $permit_documents;
        return view('permit.step7')->with($data);
    }

    public function step7submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->step = 8;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step8'));
    }

    public function step8(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        if (!empty($permit->permit_type_id)) {
            $permit_type = PermitType::find($permit->permit_type_id);
            if (empty($permit_type)) {
                abort(404);
            }
        }
        $permit_documents         = PermitDocument::where('permit_type_id', $permit_type->id)->where('is_active', 1)->where('document_category', 'upload')->get();
        $data['ref_no']           = $ref_no;
        $data['permit']           = $permit;
        $data['permit_type']      = $permit_type;
        $data['permit_documents'] = $permit_documents;
        return view('permit.step8')->with($data);
    }

    public function step8submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);
        if (empty($permit_type)) {
            abort(404);
        }
        foreach ($request->upload as $document_code => $uploads) {
            $permit_document = PermitDocument::where('permit_type_id', $permit_type->id)->where('document_code', $document_code)->first();
            $json_file_path  = [];
            foreach ($uploads['file'] as $file) {
                $permit_document_ext       = $file->getClientOriginalExtension();
                $permit_document_name      = random_str(5) . strtotime("now") . '-file-' . $document_code . '.' . $permit_document_ext;
                $permit_document_path      = 'permit/' . $permit_document_name;
                $permit_document_path      = $file->storeAs('permit', $permit_document_name, 'public');
                $permit_document_full_path = Storage::disk('public')->path($permit_document_path);
                array_push($json_file_path, $permit_document_path);
            }
            if (!empty($uploads['info'])) {
                $json_info = json_encode($uploads['info']);
            } else {
                $json_info = null;
            }
            $file_permit_document = FilePermitDocument::where('permit_id', $permit->id)->where('permit_document_id', $permit_document->id)->first();
            if (empty($file_permit_document)) {
                $file_permit_document                     = new FilePermitDocument;
                $file_permit_document->permit_id          = $permit->id;
                $file_permit_document->permit_document_id = $permit_document->id;
            }
            $file_permit_document->json_file_path = json_encode($json_file_path);
            $file_permit_document->json_info      = $json_info;
            $file_permit_document->save();
        }
        $permit->step = 9;
        $permit->save();
        return redirect(url('/permit/permohonan' . '/' . $ref_no . '/step9'));
    }

    public function step9(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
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
        $data['ref_no']      = $ref_no;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        return view('permit.step9')->with($data);
    }

    public function step9submit(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit->step           = 9;
        $permit->status         = 'pending';
        $permit->payment_status = 'pending';
        $permit->save();

        session()->forget('ref_no');

        $permit_type = PermitType::find($permit->permit_type_id);
        if ($permit_type->approval_type == 'auto') {
            $permit->status = 'approved';
            $permit->save();
            return redirect(url('/permit/permohonan/checkout/complete' . '/' . $ref_no));
        } else {
            return redirect(url('/permit/permohonan/checkout/processing' . '/' . $ref_no));
        }
    }

    public function processIC(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }

        // TEST
        // $ic = FileIC::where('permit_id', $permit->id)->where('role', 'hawker owner')->first();
        // if (empty($ic)) {
        //     $ic            = new FileIC;
        //     $ic->role      = 'hawker owner';
        //     $ic->permit_id = $permit->id;
        // }
        // $ic->name  = 'AHMAD HAFIZI BIN ADBUL NASIR KAMAL';
        // $ic->ic_no = '960205105657';
        // $ic->save();
        // $data_ic['status'] = 'success';
        // return $data_ic;
        // END TEST

        $apiKey   = config('app.chatgpt_api_key');
        $endpoint = config('app.chatgpt_endpoint');
        $model    = config('app.chatgpt_model');
        DB::beginTransaction();
        try {
            if ($request->hasFile('fileIC') || $request->input('fileIC')) {
                $file_ic           = $request->file('fileIC');
                $file_ic_ext       = $file_ic->getClientOriginalExtension();
                $file_ic_name      = random_str(5) . strtotime("now") . '-file-ic.' . $file_ic_ext;
                $file_ic_path      = '/hawker/ic/' . $file_ic_name;
                $file_ic_path      = $file_ic->storeAs('ic', $file_ic_name, 'public');
                $file_ic_full_path = Storage::disk('public')->path($file_ic_path);

                $imageSize = getimagesize($file_ic_full_path);
                if ($imageSize === false) {
                    throw new Exception('The uploaded file is not an image');
                }

                $input_message_ic = "";
                $content_ic       = [];
                $image_data_ic    = 'data:image/png;base64,' . base64_encode(file_get_contents($file_ic_full_path));
                $content_ic[]     = [
                    "type"      => "image_url",
                    "image_url" => [
                        "url" => $image_data_ic,
                    ],
                ];
                $filling_assistances = FillingAssistance::where('type', 'ic')->get();
                $rules               = "rules:\n";

                foreach ($filling_assistances as $filling_assistance) {
                    $rules = $rules . $filling_assistance->rule . "\n";
                }

                $input_message_ic = "Find me the person name, the IC number, the gender whether it is Lelaki or Perempuan, and the postcode of the address. Verify the picture validity based on these $rules. Please response in the following json format:
                {
                    'person_name': put the person name here,
                    'identification_number': put the identification number here in this format XXXXXX-XX-XXXX,
                    'person_gender': put the gender here as either Lelaki or Perempuan,
                    'address_postcode': put the postcode of the address here,
                    'is_valid': if valid return true, else return false
                }
                    Otherwise, leave the person_name, identification_number, person_gender, and address_postcode empty/blank.
                ";
                $content_ic[] = [
                    "type" => "text",
                    "text" => $input_message_ic,
                ];
                $response_ic = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type'  => 'application/json',
                ])->post($endpoint, [
                    'model'    => $model,
                    'messages' => [
                        [
                            'role'    => 'user',
                            'content' => $content_ic,
                        ],
                    ],
                ]);
                if ($response_ic->successful()) {
                    $data_ic = $response_ic->json()['choices'][0]['message']['content'] ?? 'No response';
                    $data_ic = json_decode(trim($data_ic, "`json"), true);

                    if ($data_ic['person_name'] != "" && $data_ic['identification_number'] != "" && $data_ic['is_valid'] == "true") {
                        $ic = FileIC::where('permit_id', $permit->id)->where('role', 'hawker owner')->first();
                        if (empty($ic)) {
                            $ic            = new FileIC;
                            $ic->role      = 'hawker owner';
                            $ic->permit_id = $permit->id;
                        }
                        $ic->file_path = $file_ic_path;
                        $ic->name      = $data_ic['person_name'];
                        $ic->ic_no     = $data_ic['identification_number'];
                        $ic->save();
                        $data_ic['status'] = 'success';
                        DB::commit();
                        return $data_ic;
                    } else {
                        throw new Exception('Couldn’t verify the file as an identity card.');
                    };
                } else {
                    throw new Exception('Couldn’t verify the file as an identity card.');
                };
            } else {
                throw new Exception('No file was found');
            }
        } catch (Exception $ex) {
            DB::rollback();
            \Log::info($ex->getMessage());
            return $ex->getMessage();
        }
    }

    public function existingIC(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $data_ic['status'] = 'failed';
        $data_ic['name']   = '';
        $ic                = preg_replace('/[^0-9]/', '', $request->ic);
        $existing_ic       = FileIC::whereRaw("REGEXP_REPLACE(ic_no, '[^0-9]', '') = ?", [$ic])->first();
        if (!empty($existing_ic)) {
            $ic = FileIC::where('permit_id', $permit->id)->first();
            if (empty($ic)) {
                $ic            = new FileIC;
                $ic->role      = 'hawker owner';
                $ic->permit_id = $permit->id;
            }
            $ic->file_path = $existing_ic->file_path;
            $ic->name      = $existing_ic->name;
            $ic->ic_no     = $existing_ic->ic_no;
            $ic->save();
            $data_ic['status'] = 'success';
            $data_ic['name']   = $existing_ic->name;
        }
        return $data_ic;
    }

    public function processSSM(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }

        // TEST
        // $ssm                      = new FileSSM;
        // $ssm->permit_id           = $permit->id;
        // $ssm->company_name        = 'Roketz SDN BHD';
        // $ssm->registration_number = '1235349';
        // $ssm->business_address    = 'A-1-8, JALAN PU 7, PUCHONG UTAMA COURT 1, 47100, PUCHONG';
        // $ssm->business_type       = 'Syarikat Sendirian Berhad';
        // $ssm->save();

        // $data_ssm['nama_syarikat']    = 'Roketz SDN BHD';
        // $data_ssm['no_ssm']           = '1235349-W';
        // $data_ssm['alamat_syarikat']  = 'A-1-8, JALAN PU 7, PUCHONG UTAMA COURT 1, 47100, PUCHONG';
        // $data_ssm['jenis_perniagaan'] = 'Syarikat Sendirian Berhad';
        // $data_ssm['status']           = 'success';
        // return $data_ssm;
        // END TEST

        $apiKey          = config('app.chatgpt_api_key');
        $endpoint        = config('app.chatgpt_endpoint');
        $model           = config('app.chatgpt_model');
        $file_path_array = [];
        $pdfPath         = null;
        DB::beginTransaction();
        try {
            if (!$request->hasFile('fileSSM')) {
                throw new Exception('No file was found');
            }
            $file = $request->file('fileSSM');
            if (strtolower($file->getClientOriginalExtension()) != 'pdf') {
                // process images
                $images   = [];
                $file_ssm = $request->fileSSM;
                // foreach ($request->fileSSM as $file_ssm) {
                // $file_ssm          = base64ToFile($file_ssm);
                $name              = 'p-' . random_str(5) . strtotime("now") . '-file-ssm.png';
                $path              = $file_ssm->storeAs('ssm', $name, 'public');
                $full              = Storage::disk('public')->path($path);
                $file_path_array[] = $path;
                $data              = file_get_contents($full);
                $base64            = 'data:image/png;base64,' . base64_encode($data);
                $images[]          = $base64;
                // }
                $pdf = Pdf::loadView('pdf.ssm-images', [
                    'images' => $images,
                ])->setPaper('a4', 'portrait');
                $pdf->setOptions([
                    'isRemoteEnabled' => true,
                ]);
                $pdfName = 'ssm_combined_' . time() . '.pdf';
                $pdfPath = storage_path('app/public/ssm/' . $pdfName);
                $pdf->save($pdfPath);
            } else {
                // process pdf
                $file_ssm = $request->fileSSM;
                // foreach ($request->fileSSM as $file_ssm) {
                $ext               = $file_ssm->getClientOriginalExtension();
                $name              = random_str(5) . strtotime("now") . '-file-ssm.' . $ext;
                $path              = $file_ssm->storeAs('ssm', $name, 'public');
                $full              = Storage::disk('public')->path($path);
                $file_path_array[] = $path;
                if (!$pdfPath) {
                    $pdfPath = $full; // use first PDF only
                }
                // }
            }

            $uploadResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
            ])->attach(
                'file',
                fopen($pdfPath, 'r'),
                basename($pdfPath)
            )->post('https://api.openai.com/v1/files', [
                'purpose' => 'assistants',
            ]);

            if (!$uploadResponse->successful()) {
                throw new Exception('Failed to upload PDF to OpenAI.');
            }

            $response_file_upload = $uploadResponse->json()['id'];

            $prompt = "You are an AI document verification and information extraction system specializing in Malaysian registration documents.
                Examine ALL pages and images of the uploaded PDF to determine whether it is an official registration or corporate information document issued by ANY of these THREE Malaysian authorities:
                    SSM – Suruhanjaya Syarikat Malaysia (Companies Commission of Malaysia).
                    ROS – Jabatan Pendaftaran Pertubuhan Malaysia (JPPM / Registry of Societies).
                    ROC – Suruhanjaya Koperasi Malaysia (SKM / Cooperative Commission of Malaysia).
                IMPORTANT: All three document types are equally valid. Do not prioritize SSM over ROS or ROC.
                1. Document Verification
                    Identify the issuing authority by examining official logos, headings, registration numbers, document titles, layout and contents.
                    SSM – Companies Commission of Malaysia
                        Look for the SSM logo and company/business registration information.
                        Documents may include company profiles, business profiles or registration certificates.
                    ROS – Registry of Societies (JPPM)
                        Look for the Malaysian Coat of Arms.
                        Common headings include AKTA PERTUBUHAN 1966, PERATURAN-PERATURAN PERTUBUHAN 1984, BORANG 3 (Peraturan 5) and SIJIL PENDAFTARAN.
                        Registration numbers may begin with PPM-.
                        Issuing authority may mention Pendaftar Pertubuhan or Jabatan Pendaftaran Pertubuhan Malaysia.
                    ROC – Registry of Cooperatives (SKM)
                        Look for the Malaysian Coat of Arms.
                        Common headings include Perakuan Pendaftaran, KOPERASI and references to Ordinan Koperasi 1948 or relevant cooperative legislation.
                        Registration information may include Bil. Koop., Bil. Daftar or No. Daftar.
                        Issuing authority may mention Ketua Pendaftar Koperasi, Malaysia or Suruhanjaya Koperasi Malaysia.
                    IMPORTANT VERIFICATION RULES:
                        ROS and ROC certificates may use the Malaysian Coat of Arms instead of their respective authority logos.
                        Do not require an explicit ROS, JPPM, ROC or SKM logo.
                        Do not reject older certificates simply because they use historical legislation or registration formats.
                        Do not rely on logos alone. Verify the document using its headings, registration information and issuing authority.
                        Examine ALL pages and images, including scanned documents.
                        If the document cannot be verified as an official SSM, ROS or ROC document, return is_ssm_document as false and all other fields as null.
                2. Information Extraction
                    A. Registration Information
                    company_name: Extract the registered company, business, society, association or cooperative name exactly as stated.
                    registration_number: Extract the official registration number, preserving its original format.
                    B. Business / Organization Address
                        Extract the registered address, preferably from the first page, and separate it into:
                        unit_number: Unit, lot or building number.
                        road_name: Road or street name.
                        taman_building_name: Taman, building or commercial area name.
                        city: City or town.
                        postcode: Malaysian five-digit postcode.
                        IMPORTANT:
                        The postcode may appear within the address itself or in the next row immediately following it.
                        Examine surrounding rows to identify the correct postcode.
                        Do not confuse registration numbers or other numbers with postcodes.
                        Do not invent missing address information.
                    C. Nature of Business
                        nature_of_business: Extract the registered nature of business, activities, objectives or purposes.
                        SSM: Use the registered business activity description.
                        ROS: Use the registered society's objectives or activities.
                        ROC: Use the cooperative's registered objectives or business activities.
                    Preserve the original meaning and wording. Return null if unavailable.
                    D. Financial Information
                        Extract the following financial information if available:
                        retained_earning: Retained earnings or accumulated surplus.
                        revenue: Revenue or turnover.
                        profit_loss_before_tax: Profit or loss before tax.
                        profit_loss_after_tax: Profit or loss after tax.
                        For ROS and ROC, extract equivalent financial figures only when explicitly available in financial statements or annual reports.
                        Do not calculate, estimate or invent financial figures. Return null if unavailable.
                    E. Directors / Office Bearers / Committee Members / Board Members
                        Extract the relevant individuals according to the document type:
                            SSM: All company directors.
                            ROS: All office bearers, committee members or governing body members.
                            ROC: All cooperative board members or directors.
                        For each individual, extract:
                        director_name: Full name.
                        director_ic_passport: IC or passport number.
                        Do not include ordinary members, shareholders, auditors or company secretaries unless they are explicitly identified in the relevant governing role.
                        If no relevant individuals are identified, return an empty array.
                    F. Business Type
                        Return ONLY one of these values according to the registration type:
                            SSM Sole Proprietorship / Partnership = Perniagaan
                            SSM Private Limited Company = Syarikat Sdn Bhd
                            SSM Public Limited Company = Syarikat Berhad
                            ROS = Pertubuhan
                            ROC = Koperasi
                    G. Business Activity Type
                        Classify the activity into ONLY ONE of the following categories:
                            Kedai alat ganti kenderaan
                            Pusat Servis dan Alat Ganti Kenderaan
                            Pusat Jualan, Servis dan Alat Ganti Kenderaan
                            Kedai Aksesori Kereta
                            Perkhidmatan Ekzos
                            Pusat Beli-belah
                            Pasar Raya
                            Pasar Segar
                            Pasar Borong
                            Pasar Raya Borong dan Runcit
                            Restoran
                            Kafe
                            Kafeteria
                            Kedai Makanan
                            Bistro
                        Choose the closest matching category based on the registered activities. If none matches, return null. Do not force an unrelated activity into a category.
                3. Output Requirements
                    Return ONLY a valid JSON object.
                    Use double quotes for all JSON keys and string values.
                    Do not include Markdown, explanations or additional text.
                    If any individual value cannot be found, return null.
                    If the document is valid under SSM, ROS or ROC, set is_ssm_document to true.
                    If the document is invalid or unrecognized, set is_ssm_document to false and all other fields to null.
                    The director_list array size depends on the number of relevant individuals identified.
                    Do not add, remove or rename any JSON fields.
                4. Required JSON Output Format
                    {
                        'is_ssm_document': verify if it is a valid SSM, ROS or ROC document and return true/false,
                        'company_name': put the company name here,
                        'registration_number': put the registration number here,
                        'business_address': {
                            'unit_number': put the unit number here,
                            'road_name': put the road name here,
                            'taman_building_name': put the taman/building name here,
                            'city': put the city name here,
                            'postcode': put the postcode here,
                        },
                        'nature_of_business': put the nature of business here,
                        'retained_earning': put the retained earning here,
                        'revenue': put the revenue here,
                        'profit_loss_before_tax': put the profit/loss before tax here,
                        'profit_loss_after_tax': put the profit/loss after tax here,
                        'director_list': [
                        {
                            'director_name': put the director name here,
                            'director_ic_passport': put the director IC/passport here,
                        },
                        {
                            'director_name': put the director name here,
                            'director_ic_passport': put the director IC/passport here,
                        },
                        ],
                        'business_type': put the business type here,
                        'business_activity_type': put the business activity type here,
                    }
                The above is the required field structure. Replace all placeholder values with extracted information. Use null when information is unavailable.
            ";

            $content = [
                [
                    'type'    => 'input_file',
                    'file_id' => $response_file_upload,
                ],
                [
                    "type" => "input_text",
                    "text" => $prompt,
                ],
            ];

            $response_pdf_input = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->post('https://api.openai.com/v1/responses', [
                'model' => $model,
                'input' => [
                    [
                        'role'    => 'user',
                        'content' => $content,
                    ],
                ],
            ]);

            if (!$response_pdf_input->successful()) {
                throw new Exception('AI analysis failed: ' . json_encode($response_pdf_input->json()));
            }

            $response_json = $response_pdf_input->json();
            $data_ssm      = $response_json['output'][0]['content'][0]['text'] ?? null;

            if (!$data_ssm) {
                throw new Exception('Couldn’t verify the file as an SSM file.');
            }

            $data_ssm = preg_replace('/^```json|```$/', '', $data_ssm);
            $data_ssm = json_decode(trim($data_ssm), true);

            if (!$data_ssm || $data_ssm['is_ssm_document'] == false) {
                throw new Exception('Couldn’t verify the file as an SSM file.');
            }

            if ($data_ssm['company_name'] != "" && $data_ssm['registration_number'] != "") {
                $ssm = FileSSM::where('permit_id', $permit->id)->first();
                if (empty($ssm)) {
                    $ssm            = new FileSSM;
                    $ssm->permit_id = $permit->id;
                }
                $ssm->file_path_array     = json_encode($file_path_array);
                $ssm->company_name        = $data_ssm['company_name'];
                $ssm->registration_number = $data_ssm['registration_number'];
                $ssm->business_address    = (!empty($data_ssm['business_address'])) ? $data_ssm['business_address']['unit_number'] . ' ' . $data_ssm['business_address']['road_name'] . ' ' . $data_ssm['business_address']['taman_building_name'] . ' ' . $data_ssm['business_address']['city'] . ' ' . $data_ssm['business_address']['postcode'] : '';
                $ssm->business_type       = (!empty($data_ssm['business_type'])) ? $data_ssm['business_type'] : '';
                $ssm->save();

                $data_ssm['status']           = 'success';
                $data_ssm['nama_syarikat']    = $data_ssm['company_name'];
                $data_ssm['no_ssm']           = $data_ssm['registration_number'];
                $data_ssm['alamat_syarikat']  = (!empty($data_ssm['business_address'])) ? $data_ssm['business_address']['unit_number'] . ' ' . $data_ssm['business_address']['road_name'] . ' ' . $data_ssm['business_address']['taman_building_name'] . ' ' . $data_ssm['business_address']['city'] . ' ' . $data_ssm['business_address']['postcode'] : '';
                $data_ssm['jenis_perniagaan'] = (!empty($data_ssm['business_type'])) ? $data_ssm['business_type'] : '';
                DB::commit();
                return $data_ssm;
            } else {
                throw new Exception('Couldn’t verify the file as an identity card.');
            };
        } catch (Exception $ex) {
            DB::rollback();
            \Log::info($ex->getMessage());
            return $ex->getMessage();
        }
    }

    public function existingSSM(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->whereNull('payment_status')->first();
        if (empty($permit)) {
            abort(404);
        }
        $data_ssm['status']        = 'failed';
        $data_ssm['name_syarikat'] = '';
        $existing_ssm              = FileSSM::where('registration_number', $request->ssm_no)->first();
        if (!empty($existing_ssm)) {
            $ssm = FileSSM::where('permit_id', $permit->id)->first();
            if (empty($ssm)) {
                $ssm            = new FileSSM;
                $ssm->permit_id = $permit->id;
            }
            $ssm->file_path_array     = $existing_ssm->file_path_array;
            $ssm->company_name        = $existing_ssm->company_name;
            $ssm->registration_number = $existing_ssm->registration_number;
            $ssm->business_address    = $existing_ssm->business_address;
            $ssm->save();
            $data_ssm['status']          = 'success';
            $data_ssm['nama_syarikat']   = $existing_ssm->company_name;
            $data_ssm['no_ssm']          = $existing_ssm->registration_number;
            $data_ssm['alamat_syarikat'] = $existing_ssm->business_address;
        }
        return $data_ssm;
    }

    public function checkoutProcessing(Request $request, $ref_no)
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

        $permit = Permit::where('ref_no', $ref_no)->where('status', 'pending')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        $data['banks']       = $obj;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['ref_no']      = $ref_no;
        $data['test']        = 0;
        $data['action']      = url('permit/permohonan/payment/processing/proceed') . '/' . $ref_no;
        return view('permit.payment.checkout')->with($data);
    }

    public function proceedProcessing(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->where('status', 'pending')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }

        $amount       = $permit->charge_processing;
        $randStr      = '40' . date('y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/permit/processing/payment/result/';
        $url_callback = config('app.url') . '/permit/processing/payment/callback/';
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
        $payment->type       = 'permit penjaja processing';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'permit';
        $payment->model_id   = $permit->id;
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

    public function resultProcessing(Request $request, $payment_ref_no)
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
                    $permit = Permit::find($payment->model_id);
                    if (empty($permit)) {
                        abort(404);
                    }
                    if ($permit->payment_status == 'pending') {
                        $sid    = config('app.twilio_sid');
                        $token  = config('app.twilio_token');
                        $twilio = new Twilio($sid, $token);
                        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
                        if (!empty($hawker->phone)) {
                            $message = $twilio->messages
                                ->create("whatsapp:" . $hawker->phone, // to
                                    array(
                                        "from"             => "whatsapp:+60393880470", // from
                                        "contentSid"       => "HX83ff4d0a0176b8edefcc1c937e26c2c8",
                                        "contentVariables" => '{
                                            "1":"' . $hawker->name . '"
                                    }',
                                        "body"             => "Your Message",
                                    )
                                );
                        }
                        if (!empty($hawker->email)) {
                            $content = [
                                'subject' => 'MPS ILesen',
                                'name'    => $hawker->name,
                                'sendTo'  => 'mail',
                            ];
                            $hawker->notify(new SendPermitProcessing($content));
                        }
                    }
                    $permit->status = 'processing';
                    $permit->save();
                } else {
                    //
                }
            }
        } else {
            abort(404);
        }
        $data['payment'] = $payment;
        return view('permit.payment.receipt')->with($data);
    }

    public function checkoutComplete(Request $request, $ref_no)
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

        $permit = Permit::where('ref_no', $ref_no)->where('status', 'approved')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        $data['banks']       = $obj;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['ref_no']      = $ref_no;
        $data['test']        = 0;
        $data['action']      = url('permit/permohonan/payment/complete/proceed') . '/' . $ref_no;
        return view('permit.payment.checkout')->with($data);
    }

    public function proceedComplete(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->where('status', 'approved')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        if ($permit_type->approval_type == 'auto') {
            $amount = $permit->total_price;
        } else {
            $amount = $permit->total_price - 20;
        }

        $randStr      = '50' . date('y') . strtotime('now') . rand(10, 99);
        $refNo        = 'LO' . $randStr;
        $vkey         = config('app.mpspay_vkey');
        $merchantID   = config('app.mpspay_merchant_id');
        $vcode        = hash('sha256', $amount . $refNo . $vkey . $merchantID);
        $url_result   = config('app.url') . '/api/permit/complete/payment/result/';
        $url_callback = config('app.url') . '/permit/complete/payment/callback/';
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
        $payment->type       = 'permit penjaja complete';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'permit';
        $payment->model_id   = $permit->id;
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

    public function resultComplete(Request $request, $payment_ref_no)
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
                    $permit = Permit::find($payment->model_id);
                    if (empty($permit)) {
                        abort(404);
                    }
                    if ($permit->status == 'approved') {
                        $sid              = config('app.twilio_sid');
                        $token            = config('app.twilio_token');
                        $twilio           = new Twilio($sid, $token);
                        $link_certificate = url('/') . '/permit/certificate' . '/' . $permit->ref_no;
                        $link_receipt     = url('/') . '/permit/receipt' . '/' . $permit->ref_no;
                        $hawker           = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
                        if (!empty($hawker->phone)) {
                            $message = $twilio->messages
                                ->create("whatsapp:" . $hawker->phone, // to
                                    array(
                                        "from"             => "whatsapp:+60393880470", // from
                                        "contentSid"       => "HX49b6b74a058b4a10e9faaff444e316ad",
                                        "contentVariables" => '{
                                            "1":"' . $hawker->name . '",
                                            "2":"' . $link_certificate . '",
                                            "3":"' . $link_receipt . '"
                                    }',
                                        "body"             => "Your Message",
                                    )
                                );
                        }
                        if (!empty($hawker->email)) {
                            $content1 = [
                                'subject'          => 'MPS iLESEN',
                                'name'             => $hawker->name,
                                'link_certificate' => $link_certificate,
                                'link_receipt'     => $link_receipt,
                                'sendTo'           => 'mail',
                            ];
                            $hawker->notify(new SendPermitCertificate($content1));
                        }
                        $permit->account_no     = 'PO-' . rand(100000, 999999);
                        $permit->series_no      = date('Y') . rand(10000000, 99999999);
                        $permit->file_no        = 'MPS 2/6-' . rand(100, 999) . ' ' . ' (G)';
                        $permit->status         = 'success';
                        $permit->payment_status = 'success';
                        $permit->save();
                    }
                } else {
                    //
                }
            }
        } else {
            abort(404);
        }
        $data['payment'] = $payment;
        return view('permit.payment.receipt')->with($data);
    }

    public function indexReceipt(Request $request, $ref_no)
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
        // return view('permit.receipt.index')->with($data);
        return Pdf::loadView('permit.receipt.index', $data)->setPaper('a4', 'portrait')->stream();
    }

    public function checkoutProcessing1(Request $request, $ref_no)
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

        $permit = Permit::where('ref_no', $ref_no)->where('status', 'pending')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        $data['banks']       = $obj;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['ref_no']      = $ref_no;
        $data['test']        = 1;
        $data['action']      = url('permit/permohonan/payment/processing/proceed') . '/' . $ref_no;
        return view('permit.payment.checkout')->with($data);
    }

    public function proceedProcessing1(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->where('status', 'pending')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }

        $amount  = $permit->charge_processing;
        $randStr = '40' . date('y') . strtotime('now') . rand(10, 99);
        $refNo   = 'LO' . $randStr;

        $payment             = new Payment;
        $payment->type       = 'permit penjaja processing';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'permit';
        $payment->model_id   = $permit->id;
        $payment->amount     = $amount;
        $payment->channel    = 01;
        $payment->status     = 0;
        $payment->save();

        header('Location: ' . env('APP_URL') . '/api/permit/processing/payment/result/' . $refNo);
        exit();
    }

    public function resultProcessing1(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->first();
        if (empty($payment)) {
            abort(404);
        }
        $permit = Permit::find($payment->model_id);
        if (empty($permit)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                if ($permit->status == 'pending') {
                    $sid    = config('app.twilio_sid');
                    $token  = config('app.twilio_token');
                    $twilio = new Twilio($sid, $token);
                    $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
                    if (!empty($hawker->phone)) {
                        $message = $twilio->messages
                            ->create("whatsapp:" . $hawker->phone, // to
                                array(
                                    "from"             => "whatsapp:+60393880470", // from
                                    "contentSid"       => "HX83ff4d0a0176b8edefcc1c937e26c2c8",
                                    "contentVariables" => '{
                                        "1":"' . $hawker->name . '"
                                    }',
                                    "body"             => "Your Message",
                                )
                            );
                    }
                    $permit->status = 'processing';
                    $permit->save();
                }
            }
        }
        $data['payment'] = $payment;
        return view('permit.payment.receipt')->with($data);
    }

    public function checkoutComplete1(Request $request, $ref_no)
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

        $permit = Permit::where('ref_no', $ref_no)->where('status', 'approved')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);

        $data['banks']       = $obj;
        $data['permit']      = $permit;
        $data['permit_type'] = $permit_type;
        $data['ref_no']      = $ref_no;
        $data['test']        = 1;
        $data['action']      = url('permit/permohonan/payment/complete/proceed') . '/' . $ref_no;
        return view('permit.payment.checkout')->with($data);
    }

    public function proceedComplete1(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->where('status', 'approved')->where('payment_status', 'pending')->first();
        if (empty($permit)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);
        if ($permit_type->approval_type == 'auto') {
            $amount = $permit->total_price;
        } else {
            $amount = $permit->total_price - 20;
        }
        $randStr = '50' . date('y') . strtotime('now') . rand(10, 99);
        $refNo   = 'LO' . $randStr;

        $payment             = new Payment;
        $payment->type       = 'permit penjaja complete';
        $payment->ref_no     = $refNo;
        $payment->model_type = 'permit';
        $payment->model_id   = $permit->id;
        $payment->amount     = $amount;
        $payment->channel    = 01;
        $payment->status     = 0;
        $payment->save();

        header('Location: ' . env('APP_URL') . '/api/permit/complete/payment/result/' . $refNo);
        exit();
    }

    public function resultComplete1(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->first();
        if (empty($payment)) {
            abort(404);
        }
        $permit = Permit::find($payment->model_id);
        if (empty($permit)) {
            abort(404);
        }
        $payment->description = 'test';
        $payment->status      = 1;
        if ($payment->save()) {
            if ($payment->status == 1) {
                if ($permit->status == 'approved') {
                    $sid              = config('app.twilio_sid');
                    $token            = config('app.twilio_token');
                    $twilio           = new Twilio($sid, $token);
                    $link_certificate = url('/') . '/permit/certificate' . '/' . $permit->ref_no;
                    $link_receipt     = url('/') . '/permit/receipt' . '/' . $permit->ref_no;
                    $hawker           = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
                    if (!empty($hawker->phone)) {
                        $message = $twilio->messages
                            ->create("whatsapp:" . $hawker->phone, // to
                                array(
                                    "from"             => "whatsapp:+60393880470", // from
                                    "contentSid"       => "HX49b6b74a058b4a10e9faaff444e316ad",
                                    "contentVariables" => '{
                                        "1":"' . $hawker->name . '",
                                        "2":"' . $link_certificate . '",
                                        "3":"' . $link_receipt . '"
                                    }',
                                    "body"             => "Your Message",
                                )
                            );
                    }
                    if (!empty($hawker->email)) {
                        $content1 = [
                            'subject'          => 'MPS iLESEN',
                            'name'             => $hawker->name,
                            'link_certificate' => $link_certificate,
                            'link_receipt'     => $link_receipt,
                            'sendTo'           => 'mail',
                        ];
                        $hawker->notify(new SendPermitCertificate($content1));
                    }
                    $permit->status         = 'success';
                    $permit->payment_status = 'success';
                    $permit->save();
                }
            }
        }
        $data['payment'] = $payment;
        return view('permit.payment.receipt')->with($data);
    }

    public function addDocument()
    {
        $documents = [
            [
                'permit_type_id'    => 10,
                'document_code'     => 'SPSDPP',
                'document_name'     => 'Surat Perjanjian/Kebenaran Sewa/Geran Tapak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 11,
                'document_code'     => 'SPSDPP',
                'document_name'     => 'Surat Perjanjian/Kebenaran Sewa/Geran Tapak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 12,
                'document_code'     => 'SPSDPP',
                'document_name'     => 'Surat Perjanjian/Kebenaran Sewa/Geran Tapak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 11,
                'document_code'     => 'DBP',
                'document_name'     => 'Sijil Pengesahan DBP',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => 'Sekiranya terdapat papan iklan.',
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 10,
                'document_code'     => 'PM',
                'document_name'     => 'Perangkap Minyak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => 1,
                'file_count_type'   => 'single',
                'notes'             => 'Wajib memuat naik dokumen bagi aktiviti kedai makan & bengkel.',
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 11,
                'document_code'     => 'PM',
                'document_name'     => 'Perangkap Minyak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => 1,
                'file_count_type'   => 'single',
                'notes'             => 'Wajib memuat naik dokumen bagi aktiviti kedai makan & bengkel.',
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 12,
                'document_code'     => 'PM',
                'document_name'     => 'Perangkap Minyak',
                'document_category' => 'upload',
                'is_required'       => 0,
                'trigger_field'     => null,
                'trigger_value'     => 1,
                'file_count_type'   => 'single',
                'notes'             => 'Wajib memuat naik dokumen bagi aktiviti kedai makan & bengkel.',
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 10,
                'document_code'     => 'RPA',
                'document_name'     => 'Resit Pemadan Api',
                'document_category' => 'upload',
                'is_required'       => 1,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 11,
                'document_code'     => 'RPA',
                'document_name'     => 'Resit Pemadan Api',
                'document_category' => 'upload',
                'is_required'       => 1,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
            [
                'permit_type_id'    => 12,
                'document_code'     => 'RPA',
                'document_name'     => 'Resit Pemadan Api',
                'document_category' => 'upload',
                'is_required'       => 1,
                'trigger_field'     => null,
                'trigger_value'     => null,
                'file_count_type'   => 'single',
                'notes'             => null,
                'sort_order'        => 1,
                'is_active'         => 1,
            ],
        ];

        foreach ($documents as $data) {
            $permit_document                    = new PermitDocument;
            $permit_document->permit_type_id    = $data['permit_type_id'];
            $permit_document->document_code     = $data['document_code'];
            $permit_document->document_name     = $data['document_name'];
            $permit_document->document_category = $data['document_category'];
            $permit_document->is_required       = $data['is_required'];
            $permit_document->trigger_field     = $data['trigger_field'];
            $permit_document->trigger_value     = $data['trigger_value'];
            $permit_document->file_count_type   = $data['file_count_type'];
            $permit_document->notes             = $data['notes'];
            $permit_document->sort_order        = $data['sort_order'];
            $permit_document->is_active         = $data['is_active'];
            $permit_document->save();
        }
    }

    public function rejectedMessage(Request $request, $ref_no)
    {
        $permit = Permit::where('ref_no', $ref_no)->first();
        if (empty($permit)) {
            abort(404);
        }
        $hawker = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();
        if (empty($hawker)) {
            abort(404);
        }
        $permit_type = PermitType::find($permit->permit_type_id);
        if (empty($permit_type)) {
            abort(404);
        }
        $address = Address::where('permit_id', $permit->id)->where('type', 'business')->first();
        if (empty($address)) {
            abort(404);
        }

        $data['permit']      = $permit;
        $data['hawker']      = $hawker;
        $data['permit_type'] = $permit_type;
        $data['address']     = $address;
        return view('permit.rejected.index')->with($data);
    }
}
