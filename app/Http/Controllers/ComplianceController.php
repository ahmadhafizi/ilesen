<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Amendment;
use App\Models\AmendmentItem;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\Compliance;
use App\Models\ComplianceImage;
use App\Models\ComplianceRisk;
use App\Models\FileIC;
use App\Models\FileSSM;
use App\Models\License;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use App\Models\UserOfficer;
use App\Notifications\SendCertificateTerminate;
use App\Notifications\SendComplianceResult;
use App\Notifications\SendUpdatedCertificate;
use DB;
use Exception;
use Illuminate\Http\Request;
use Session;
use Storage;
use Twilio\Rest\Client as Twilio;

class ComplianceController extends Controller
{
    public function applicantDetail(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($business_address)) {
            $data['business_address'] = $business_address;
        }
        $licenses_info_array   = [];
        $extra_documents_array = [];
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

            if ($license->activity_code == '26-006-01' || $license->activity_code == '26-006-02' || $license->activity_code == '26-006-03') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[2]  = 'Salinan sijil kursus pengendalian makanan pemilik dan pembantu';
                $extra_documents_array[3]  = 'Salinan perakuan lantikan kontraktor pest control';
                $extra_documents_array[4]  = 'Perakuan Pendaftaran FoSim Kementerian Kesihatan Malaysia';
                $extra_documents_array[13] = 'Gambar perangkap minyak yang telah dipasang';
            }
            if ($license->activity_code == '23-038-01' || $license->activity_code == '22-004-01') {
                $extra_documents_array[5] = 'Lesen Mesin Cetak Kementerian Dalam Negeri (KDN)';
            }
            if ($license->object_desc == 'LESEN PERINDUSTRIAN BAHAN KIMIA') {
                $extra_documents_array[6] = 'Kelulusan Jabatan Alam Sekitar Selangor';
                $extra_documents_array[7] = 'Kelulusan Jabatan Bomba Dan Penyelamat';
                $extra_documents_array[8] = 'Kelulusan (JKKP) Jabatan Keselamatan Kesihatan Pekerja';
            }
            if ($license->activity_desc == 'UBAT FARMASI & PRODUK BERKAITAN' || $license->activity_desc == 'FARMASI') {
                $extra_documents_array[9] = 'Perakuan Pendaftaran Lembaga Farmasi Malaysia';
            }
            if ($license->object_desc == 'LESEN PENJAGAAN KESIHATAN & KECANTIKAN') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[10] = 'Pemeriksaan Kesihatan';
            }
            if ($license->activity_code == '09-014-01') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[11] = 'Pemeriksaan perubatan termasuk ujian darah (HIV, Hepetitis & VDRL)';
                $extra_documents_array[3]  = 'Salinan perakuan lantikan kontraktor pest control';
                $extra_documents_array[12] = 'Kelulusan ulasan teknikal Polis dan Bomba';
            }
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
        $licenses_info_array   = collect($licenses_info_array);
        $extra_documents_array = collect($extra_documents_array);

        $data['application']           = $application;
        $data['compliance']            = $compliance;
        $data['licenses_info_array']   = $licenses_info_array;
        $data['extra_documents_array'] = $extra_documents_array;
        return view('compliance.applicant.detail')->with($data);
    }

    public function applicantResult(Request $request, $compliance_id, $ref_no)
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

        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['user_officer']        = $user_officer;
        $data['requestor']           = $requestor;
        $data['business_address']    = $business_address;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('compliance.applicant.result')->with($data);
    }

    public function index(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $file_ic = FileIC::where('application_id', $application->id)->orderBy('id', 'desc')->first();
        if (!empty($file_ic)) {
            $data['file_ic'] = $file_ic;
        }
        $file_ssm = FileSSM::where('application_id', $application->id)->orderBy('id', 'desc')->first();
        if (!empty($file_ssm)) {
            $data['file_ssm'] = $file_ssm;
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
        $compliance_image    = ComplianceImage::where('compliance_id', $compliance->id)->where('risk', 0)->first();

        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['user_officer']        = $user_officer;
        $data['requestor']           = $requestor;
        $data['business_address']    = $business_address;
        $data['licenses_info_array'] = $licenses_info_array;
        $data['compliance_image']    = $compliance_image;
        return view('compliance.officer.index')->with($data);
    }

    public function indexStore(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }

        if (substr($request->requestor_phone, 0, 1) === '0') {
            $requestor_phone = '+6' . $request->requestor_phone;
        } else {
            $requestor_phone = '+60' . $request->requestor_phone;
        }
        $requestor            = Requestor::where('application_id', $application->id)->first();
        $requestor_ic_no      = preg_replace("/[^a-zA-Z0-9]/", "", $request->requestor_ic_no);
        $lastDigit            = (int) substr($requestor_ic_no, -1);
        $gender               = ($lastDigit % 2 === 0) ? 'female' : 'male';
        $yearPart             = (int) substr($requestor_ic_no, 0, 2);
        $currentYear          = (int) date('y');
        $currentFullYear      = (int) date('Y');
        $birthyear            = ($yearPart <= $currentYear) ? 2000 + $yearPart : 1900 + $yearPart;
        $requestor->name      = $request->requestor_name;
        $requestor->ic_no     = $requestor_ic_no;
        $requestor->phone     = $requestor_phone;
        $requestor->email     = $request->requestor_email;
        $requestor->birthyear = $birthyear;
        $requestor->gender    = $gender;
        $requestor->save();

        $compliance->other_officer     = $request->other_officer;
        $compliance->license_remark    = $request->license_remark;
        $compliance->store_sign_remark = $request->store_sign_remark;
        $compliance->save();

        if (!empty($request->compliance_images)) {
            $compliance_image = ComplianceImage::where('compliance_id', $compliance->id)->where('risk', 0)->first();
            if (!empty($compliance_image->file_path_array)) {
                $file_path_array = json_decode($compliance_image->file_path_array);
            } else {
                $file_path_array = [];
            }
            foreach ($request->compliance_images as $compliance_image1) {
                $compliance_image1 = base64ToFile($compliance_image1);
                $name              = random_str(5) . strtotime("now") . '-compliance_image.png';
                $path              = $compliance_image1->storeAs('compliance', $name, 'public');
                $full              = Storage::disk('public')->path($path);
                $file_path_array[] = $path;
            }
            if (empty($compliance_image)) {
                $compliance_image                = new ComplianceImage;
                $compliance_image->compliance_id = $compliance->id;
                $compliance_image->risk          = '0';
            }
            $compliance_image->file_path_array = json_encode($file_path_array);
            $compliance_image->save();
        }

        if (empty($compliance->datetime_start1)) {
            $compliance->datetime_start1 = date('Y-m-d H:i:s', strtotime('now'));
            $compliance->save();
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Success');
        return redirect(url('/pematuhan/officer' . '/' . $compliance_id . '/' . $ref_no . '/amendment'));
    }

    public function amendment(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $amendment = Amendment::where('application_id', $application->id)->where('compliance_id', $compliance->id)->orderby('id', 'desc')->first();
        if (!empty($amendment)) {
            $data['amendment'] = $amendment;
            $amendment_items   = AmendmentItem::where('amendment_id', $amendment->id)->get();
            if (!empty($amendment_items)) {
                $data['amendment_items'] = $amendment_items;
            }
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

        $data['activity_descs']      = $activity_descs;
        $data['application']         = $application;
        $data['compliance']          = $compliance;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('compliance.officer.amendment')->with($data);
    }

    public function amendmentStore(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        if (!empty($request->licenses) || !empty($request->signs)) {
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
                $ref_no1                    = Amendment::refNo();
                $amendment1                 = new Amendment;
                $amendment1->application_id = $application->id;
                $amendment1->compliance_id  = $compliance->id;
                $amendment1->ref_no         = $ref_no1;

                $total_charge   = 0;
                $total_subtotal = 0;
                $total_price    = 0;
                if ($amendment1->save()) {
                    $amendment_activity   = 0;
                    $amendment_store_sign = 0;
                    $amendment            = [];
                    $old                  = [];

                    if (!empty($request->licenses)) {
                        $amendment_activity    = 1;
                        $amendment['activity'] = json_encode($request->licenses);
                    }
                    if (!empty($request->signs)) {
                        $amendment_store_sign    = 1;
                        $amendment['store_sign'] = json_encode($request->signs);
                    }
                    if ($amendment_activity || $amendment_store_sign) {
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
                Session::flash('message', 'Pindaan telah berjaya direkod');
                return redirect(url('/pematuhan/officer' . '/' . $compliance_id . '/' . $ref_no . '/amendment'));
            } catch (Exception $ex) {
                DB::rollback();
                Session::flash('icon', 'error');
                Session::flash('message', 'There is an error');
                return redirect()->back();
            }
        } else {
            Session::flash('icon', 'success');
            Session::flash('message', 'Tiada pindaan');
            return redirect(url('/pematuhan/officer' . '/' . $compliance_id . '/' . $ref_no . '/document'));
        }
    }

    public function amendmentDelete(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $amendment = Amendment::where('application_id', $application->id)->where('compliance_id', $compliance->id)->orderby('id', 'desc')->first();
        if (!empty($amendment)) {
            $amendment_items = AmendmentItem::where('amendment_id', $amendment->id)->get();
            foreach ($amendment_items as $amendment_item) {
                $amendment_item->delete();
            }
            $amendment->delete();
        }
    }

    public function document(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        if (!empty($compliance->document_array)) {
            $data['document_array'] = json_decode($compliance->document_array);
        }
        $extra_documents_array = [];
        $application_licenses1 = ApplicationLicense::where('application_id', $application->id)->get();
        foreach ($application_licenses1 as $application_license) {
            $license = License::find($application_license->license_id);

            if ($license->activity_code == '26-006-01' || $license->activity_code == '26-006-02' || $license->activity_code == '26-006-03') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[2]  = 'Salinan sijil kursus pengendalian makanan pemilik dan pembantu';
                $extra_documents_array[3]  = 'Salinan perakuan lantikan kontraktor pest control';
                $extra_documents_array[4]  = 'Perakuan Pendaftaran FoSim Kementerian Kesihatan Malaysia';
                $extra_documents_array[13] = 'Gambar perangkap minyak yang telah dipasang';
            }
            if ($license->activity_code == '23-038-01' || $license->activity_code == '22-004-01') {
                $extra_documents_array[5] = 'Lesen Mesin Cetak Kementerian Dalam Negeri (KDN)';
            }
            if ($license->object_desc == 'LESEN PERINDUSTRIAN BAHAN KIMIA') {
                $extra_documents_array[6] = 'Kelulusan Jabatan Alam Sekitar Selangor';
                $extra_documents_array[7] = 'Kelulusan Jabatan Bomba Dan Penyelamat';
                $extra_documents_array[8] = 'Kelulusan (JKKP) Jabatan Keselamatan Kesihatan Pekerja';
            }
            if ($license->activity_desc == 'UBAT FARMASI & PRODUK BERKAITAN' || $license->activity_desc == 'FARMASI') {
                $extra_documents_array[9] = 'Perakuan Pendaftaran Lembaga Farmasi Malaysia';
            }
            if ($license->object_desc == 'LESEN PENJAGAAN KESIHATAN & KECANTIKAN') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[10] = 'Pemeriksaan Kesihatan';
            }
            if ($license->activity_code == '09-014-01') {
                $extra_documents_array[1]  = 'Salinan suntikan tifoid pemilik dan pembantu';
                $extra_documents_array[11] = 'Pemeriksaan perubatan termasuk ujian darah (HIV, Hepetitis & VDRL)';
                $extra_documents_array[3]  = 'Salinan perakuan lantikan kontraktor pest control';
                $extra_documents_array[12] = 'Kelulusan ulasan teknikal Polis dan Bomba';
            }
        }
        $extra_documents_array = collect($extra_documents_array);
        if (!empty($compliance->document_remark)) {
            $data['remark'] = $compliance->document_remark;
        }
        $data['application']           = $application;
        $data['compliance']            = $compliance;
        $data['extra_documents_array'] = $extra_documents_array;
        return view('compliance.officer.document')->with($data);
    }

    public function documentStore(Request $request, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $document_array = [];
        if (!empty($request->document)) {
            foreach ($request->document as $document) {
                array_push($document_array, $document);
            }
        }
        $compliance->document_array  = json_encode($document_array);
        $compliance->document_remark = $request->remark;
        $compliance->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Success');
        return redirect(url('/pematuhan/officer/1' . '/' . $compliance_id . '/' . $ref_no . '/risk'));
    }

    public function risk(Request $request, $compliance_no, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }
        $compliance_risk = ComplianceRisk::where('no', $compliance_no)->get()->groupBy('section');
        $data['action']  = url('pematuhan/officer') . '/' . $compliance_no . '/' . $compliance->id . '/' . $application->ref_no . '/risk/store';
        if ($compliance_no == 1) {
            $data['back'] = url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/document';
        } else {
            $data['back'] = url('pematuhan/officer') . '/' . ($compliance_no - 1) . '/' . $compliance->id . '/' . $application->ref_no . '/risk';
        }
        $column_risk = 'risk' . $compliance_no . '_array';
        if (!empty($compliance->$column_risk)) {
            $data['risk_array'] = json_decode($compliance->$column_risk);
        }
        $column_remark = 'risk' . $compliance_no . '_remark';
        if (!empty($compliance->$column_remark)) {
            $data['remark'] = $compliance->$column_remark;
        }
        $compliance_image         = ComplianceImage::where('compliance_id', $compliance->id)->where('risk', $compliance_no)->first();
        $data['application']      = $application;
        $data['compliance']       = $compliance;
        $data['compliance_risk']  = $compliance_risk;
        $data['compliance_no']    = $compliance_no;
        $data['compliance_image'] = $compliance_image;
        return view('compliance.officer.risk')->with($data);
    }

    public function riskStore(Request $request, $compliance_no, $compliance_id, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        $compliance = Compliance::where('id', $compliance_id)->where('application_id', $application->id)->first();
        if (empty($compliance)) {
            abort(404);
        }

        $risk_score = 0;
        $risk_array = [];
        if (!empty($request->risk)) {
            foreach ($request->risk as $risk) {
                $compliance_risk = ComplianceRisk::find($risk);
                $risk_score      = $risk_score + $compliance_risk->score;
            }
            $risk_array = json_encode($request->risk);
        } else {
            $risk_array = null;
        }
        $column_array               = 'risk' . $compliance_no . '_array';
        $column_remark              = 'risk' . $compliance_no . '_remark';
        $column_score               = 'risk' . $compliance_no . '_score';
        $compliance->$column_array  = $risk_array;
        $compliance->$column_remark = $request->risk_remark;
        $compliance->$column_score  = $risk_score;
        $compliance->save();

        if (!empty($request->compliance_images)) {
            $compliance_image = ComplianceImage::where('compliance_id', $compliance->id)->where('risk', $compliance_no)->first();
            if (!empty($compliance_image->file_path_array)) {
                $file_path_array = json_decode($compliance_image->file_path_array);
            } else {
                $file_path_array = [];
            }
            foreach ($request->compliance_images as $compliance_image1) {
                $compliance_image1 = base64ToFile($compliance_image1);
                $name              = random_str(5) . strtotime("now") . '-compliance_image.png';
                $path              = $compliance_image1->storeAs('compliance', $name, 'public');
                $full              = Storage::disk('public')->path($path);
                $file_path_array[] = $path;
            }
            if (empty($compliance_image)) {
                $compliance_image                = new ComplianceImage;
                $compliance_image->compliance_id = $compliance->id;
                $compliance_image->risk          = $compliance_no;
            }
            $compliance_image->file_path_array = json_encode($file_path_array);
            $compliance_image->save();
        }

        Session::flash('icon', 'success');
        Session::flash('message', 'Success');
        if ($compliance_no == 5) {
            $total_score = ($compliance->risk1_score * 0.25) + ($compliance->risk2_score * 0.25) + ($compliance->risk3_score * 0.15) + ($compliance->risk4_score * 0.15) + ($compliance->risk5_score * 0.20);
            if ($total_score <= 5) {
                $status = 'Low';
            } elseif ($total_score > 5 && $total_score <= 10) {
                $status = 'Medium';
            } elseif ($total_score > 10 && $total_score <= 20) {
                $status = 'High';
            } else {
                $status = 'Critical';
            }
            $override = null;
            if (!empty($compliance->risk1_array)) {
                $compliance_risk1_array = json_decode($compliance->risk1_array);
                foreach ($compliance_risk1_array as $risk_id) {
                    $compliance_risk = ComplianceRisk::find($risk_id);
                    if (!empty($compliance_risk->override)) {
                        $override = $compliance_risk->override;
                    }
                }
            }
            if (!empty($compliance->risk2_array)) {
                $compliance_risk2_array = json_decode($compliance->risk2_array);
                foreach ($compliance_risk2_array as $risk_id) {
                    $compliance_risk = ComplianceRisk::find($risk_id);
                    if (!empty($compliance_risk->override)) {
                        $override = $compliance_risk->override;
                    }
                }
            }
            if (!empty($compliance->risk3_array)) {
                $compliance_risk3_array = json_decode($compliance->risk3_array);
                foreach ($compliance_risk3_array as $risk_id) {
                    $compliance_risk = ComplianceRisk::find($risk_id);
                    if (!empty($compliance_risk->override)) {
                        $override = $compliance_risk->override;
                    }
                }
            }
            if (!empty($compliance->risk4_array)) {
                $compliance_risk4_array = json_decode($compliance->risk4_array);
                foreach ($compliance_risk4_array as $risk_id) {
                    $compliance_risk = ComplianceRisk::find($risk_id);
                    if (!empty($compliance_risk->override)) {
                        $override = $compliance_risk->override;
                    }
                }
            }
            if (!empty($compliance->risk5_array)) {
                $compliance_risk5_array = json_decode($compliance->risk5_array);
                foreach ($compliance_risk5_array as $risk_id) {
                    $compliance_risk = ComplianceRisk::find($risk_id);
                    if (!empty($compliance_risk->override)) {
                        $override = $compliance_risk->override;
                    }
                }
            }
            $compliance->total_score  = $total_score;
            $compliance->override     = $override;
            $compliance->status       = $status;
            $compliance->datetime_end = date('Y-m-d H:i:s', strtotime('now'));
            $compliance->save();
            return redirect(url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/result');
        } else {
            return redirect(url('pematuhan/officer') . '/' . ($compliance_no + 1) . '/' . $compliance->id . '/' . $application->ref_no . '/risk');
        }
    }

    public function result(Request $request, $compliance_id, $ref_no)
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
        $data['user_officer']        = $user_officer;
        $data['requestor']           = $requestor;
        $data['business_address']    = $business_address;
        $data['licenses_info_array'] = $licenses_info_array;
        return view('compliance.officer.result')->with($data);
    }

    public function notify(Request $request, $compliance_id, $ref_no)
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

        $amendment = Amendment::where('application_id', $application->id)->where('compliance_id', $compliance->id)->orderby('id', 'desc')->first();
        if (!empty($amendment)) {
            $link_payment = url('/pindaan/detail') . '/' . $amendment->ref_no;
        } else {
            $link_payment = '-Tidak Berkenaan-';
        }

        $sid           = config('app.twilio_sid');
        $token         = config('app.twilio_token');
        $twilio        = new Twilio($sid, $token);
        $link_feedback = url('/pematuhan/requestor') . '/' . $compliance->id . '/' . $application->ref_no . '/result';
        if (!empty($requestor)) {
            if (!empty($requestor->phone)) {
                $message = $twilio->messages
                    ->create("whatsapp:" . $requestor->phone, // to
                        array(
                            "from"             => "whatsapp:+60393880470", // from
                            "contentSid"       => "HX7b53fc6401d604d6785b4eed3211e0cf",
                            "contentVariables" => '{
                                "1":"' . $requestor->name . '",
                                "2":"' . $link_payment . '",
                                "3":"' . $link_feedback . '"
                            }',
                            "body"             => "Your Message",
                        )
                    );
            }
            if (!empty($requestor->email)) {
                $content = [
                    'subject'      => 'MPS ILesen',
                    'name'         => $requestor->name,
                    'link'         => $link_feedback,
                    'link_payment' => $link_payment,
                    'sendTo'       => 'mail',
                ];
                $requestor->notify(new SendComplianceResult($content));
            }
        }

        $compliance->is_notified = 1;
        $compliance->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Pematuhan telah tamat');
        return redirect(url('/'));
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
        Session::flash('message', 'Pematuhan telah tamat');
        return redirect(url('/'));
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
        $company = $application->name . '(' . $application->ssm_no . ')';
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
        Session::flash('message', 'Pematuhan telah tamat');
        return redirect(url('/'));
    }

    public function notify1(Request $request, $compliance_id, $ref_no)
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

        $amendment = Amendment::where('application_id', $application->id)->where('compliance_id', $compliance->id)->orderby('id', 'desc')->first();
        if (!empty($amendment)) {
            $link_payment = url('/pindaan/detail') . '/' . $amendment->ref_no;
        } else {
            $link_payment = '-Tidak Berkenaan-';
        }

        $sid           = config('app.twilio_sid');
        $token         = config('app.twilio_token');
        $twilio        = new Twilio($sid, $token);
        $link_feedback = url('/pematuhan/requestor') . '/' . $compliance->id . '/' . $application->ref_no . '/result';
        if (!empty($requestor)) {
            if (!empty($requestor->phone)) {
                $message = $twilio->messages
                    ->create("whatsapp:" . $requestor->phone, // to
                        array(
                            "from"             => "whatsapp:+60393880470", // from
                            "contentSid"       => "HX7b53fc6401d604d6785b4eed3211e0cf",
                            "contentVariables" => '{
                                "1":"' . $requestor->name . '",
                                "2":"' . $link_payment . '",
                                "3":"' . $link_feedback . '"
                            }',
                            "body"             => "Your Message",
                        )
                    );
            }
            if (!empty($requestor->email)) {
                $content = [
                    'subject'      => 'MPS ILesen',
                    'name'         => $requestor->name,
                    'link'         => $link_feedback,
                    'link_payment' => $link_payment,
                    'sendTo'       => 'mail',
                ];
                $requestor->notify(new SendComplianceResult($content));
            }
        }
    }
}
