<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationLicense;
use App\Models\FileAgreement;
use App\Models\FileApplicationDocument;
use App\Models\FileIC;
use App\Models\FileSSM;
use App\Models\FillingAssistance;
use App\Models\License;
use App\Models\Representative;
use App\Models\Requestor;
use App\Models\StoreSign;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Exception;
use Http;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Session;
use Storage;
use Twilio\Rest\Client as Twilio;

class ApplicationController extends Controller
{
    private const UPLOAD_MIMES    = ['image/jpeg', 'image/png', 'application/pdf'];
    private const UPLOAD_MAX_SIZE = 5242880;

    public function index(Request $request)
    {
        if (session()->has('ref_no')) {
            $ref_no      = session()->get('ref_no');
            $application = Application::where('ref_no', $ref_no)->first();
            if (!empty($application)) {
                $data['ref_no'] = $ref_no;
                return view('application.index')->with($data);
            } else {
                $application               = new Application;
                $application->license_name = 'LESEN PERNIAGAAN SEMENTARA';
                $application->ref_no       = session()->get('ref_no');
                $application->step         = 1;
                $application->save();

                $data['ref_no'] = session()->get('ref_no');
                return view('application.index')->with($data);
            }

        } else {
            $ref_no                    = random_str(12);
            $application               = new Application;
            $application->license_name = 'LESEN PERNIAGAAN SEMENTARA';
            $application->ref_no       = $ref_no;
            $application->step         = 1;
            $application->save();
            session()->put('ref_no', $ref_no);

            $data['ref_no'] = $ref_no;
            return view('application.index')->with($data);
        }
    }

    public function step1(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        $data['ref_no']      = $ref_no;
        $data['application'] = $application;
        return view('application.form1')->with($data);
    }

    public function step1submit(Request $request, $ref_no)
    {
        $application       = Application::where('ref_no', $ref_no)->first();
        $application->step = 2;
        $application->save();

        Session::flash('icon', 'success');
        Session::flash('message', 'Langkah 2');
        return redirect(url('/permohonan' . '/' . $ref_no . '/step2'));
    }

    public function step2(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        $data['ref_no']      = $ref_no;
        $data['application'] = $application;

        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (count($application_licenses) > 0) {
            $data['application_licenses'] = $application_licenses;
        }

        $activity_descs         = License::groupBy('activity_desc')->where('is_active', 1)->get();
        $data['activity_descs'] = $activity_descs;
        return view('application.form2')->with($data);
    }

    public function step2submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (count($application_licenses) == 0) {
            if (!empty($request->activity_desc)) {
                if (!empty($request->licenses)) {
                    foreach ($request->licenses as $license) {
                        if (!empty($license['activity'])) {
                            if (!empty($license['size'])) {
                                $activity = $license['activity'];
                                $size     = (int) $license['size'];
                                if ($activity == 'PEJABAT URUSAN') {
                                    $license_find = License::where('activity_desc', $activity);
                                } else {
                                    $license_find = License::where('activity_desc', $request->activity_desc);
                                }
                                if ($activity != 'MENIAGA' && $activity != 'PEJABAT URUSAN') {
                                    $license_find = $license_find->where('activity', $activity);
                                }
                                $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                $license_find = $license_find->first();

                                if (!empty($license_find)) {
                                    $application_license                 = new ApplicationLicense;
                                    $application_license->application_id = $application->id;
                                    $application_license->license_id     = $license_find->id;
                                    $application_license->size           = $size;
                                    $application_license->save();
                                }
                            }
                        }
                    }
                }
            }

            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 2 (Pastikan lesen dipilih dengan betul)');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step2'));
        } else {
            $application->step = 3;
            $application->save();

            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 3');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step3'));
        }
    }

    public function step3(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        $clinic_activity = ApplicationLicense::where('application_id', $application->id)->where('license_id', '1082')->first();
        if (!empty($clinic_activity)) {
            $data['clinic_activity'] = 1;
        } else {
            $data['clinic_activity'] = 0;
        }

        $store_signs = StoreSign::where('application_id', $application->id)->get();
        if (!empty($store_signs)) {
            $data['store_signs'] = $store_signs;
        }

        $data['ref_no'] = $ref_no;
        return view('application.form3')->with($data);
    }

    public function step3submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $store_signs = StoreSign::where('application_id', $application->id)->get();
        if (count($store_signs) == 0) {
            if (!empty($request->sign)) {
                foreach ($request->sign as $sign) {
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
                Session::flash('icon', 'success');
                Session::flash('message', 'Langkah 3 (Pastikan papan tanda dipilih dengan betul)');
                return redirect(url('/permohonan' . '/' . $ref_no . '/step3'));
            } else {
                $store_sign                 = new StoreSign;
                $store_sign->application_id = $application->id;
                $store_sign->size           = 0;
                $store_sign->description    = '';
                $store_sign->price          = 0;
                $store_sign->double_side    = 0;
                $store_sign->save();

                $application->step = 4;
                $application->save();

                Session::flash('icon', 'success');
                Session::flash('message', 'Langkah 4');
                return redirect(url('/permohonan' . '/' . $ref_no . '/step4'));
            }
        } else {
            $application->step = 4;
            $application->save();

            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 4');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step4'));
        }
    }

    public function step4(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        $requestor_ic = FileIC::where('application_id', $application->id)->where('role', 'requestor')->first();
        if (!empty($requestor_ic)) {
            $data['requestor_ic'] = $requestor_ic;
        }
        $representative_ic = FileIC::where('application_id', $application->id)->where('role', 'representative')->first();
        if (!empty($representative_ic)) {
            $data['representative_ic'] = $representative_ic;
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $representative = Representative::where('application_id', $application->id)->first();
        if (!empty($representative)) {
            $data['representative'] = $representative;
        }

        $data['ref_no'] = $ref_no;
        return view('application.form4')->with($data);
    }

    public function step4submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        $ic          = FileIC::where('application_id', $application->id)->first();

        if (empty($ic)) {
            $role = 'pemohon';
            DB::beginTransaction();
            try {
                $requestor_file_ic = $this->uploadedFiles($request->file('requestor_file_ic') ?? $request->input('requestor_file_ic'));
                $this->readIc($requestor_file_ic[0], 'requestor', $application);

                $representative_file_ic = $request->file('representative_file_ic') ?? $request->input('representative_file_ic');
                if (!empty($representative_file_ic)) {
                    $role = 'wakil pemohon';
                    $this->readIc($this->uploadedFiles($representative_file_ic)[0], 'representative', $application);
                }

                DB::commit();
                Session::flash('icon', 'success');
                Session::flash('message', 'Langkah 4 (Maklumat phone dan emel)');
                return redirect(url('/permohonan' . '/' . $ref_no . '/step4'));
            } catch (Exception $ex) {
                DB::rollback();
                \Log::info($ex->getMessage());
                Session::flash('icon', 'error');
                Session::flash('message', 'Sila muat naik Kad Pengenalan (MyKad) ' . $role . ' yang jelas dalam format JPG, PNG atau PDF (maksimum 5MB).');
                return redirect()->back();
            }
        } else {
            $validator = Validator::make($request->all(), [
                'requestor_name'  => 'required',
                'requestor_ic_no' => 'required',
                'requestor_phone' => 'required',
                'requestor_email' => 'required|email',
            ]);
            if ($validator->fails()) {
                Session::flash('icon', 'error');
                Session::flash('message', 'Sila lengkapkan maklumat pemohon (nama, no. kad pengenalan, telefon dan emel).');
                return redirect(url('/permohonan' . '/' . $ref_no . '/step4'));
            }

            if (substr($request->requestor_phone, 0, 1) === '0') {
                $requestor_phone = '+6' . $request->requestor_phone;
            } else {
                $requestor_phone = '+60' . $request->requestor_phone;
            }
            $requestor = Requestor::where('application_id', $application->id)->first();
            if (empty($requestor)) {
                $requestor = new Requestor;
            }
            $requestor_ic_no = preg_replace("/[^a-zA-Z0-9]/", "", $request->requestor_ic_no);
            $lastDigit       = (int) substr($requestor_ic_no, -1);
            $gender          = ($lastDigit % 2 === 0) ? 'female' : 'male';
            $yearPart        = (int) substr($requestor_ic_no, 0, 2);
            $currentYear     = (int) date('y');
            $currentFullYear = (int) date('Y');
            $birthyear       = ($yearPart <= $currentYear) ? 2000 + $yearPart : 1900 + $yearPart;

            $requestor->application_id = $application->id;
            $requestor->name           = $request->requestor_name;
            $requestor->ic_no          = $requestor_ic_no;
            $requestor->phone          = $requestor_phone;
            $requestor->email          = $request->requestor_email;
            $requestor->birthyear      = $birthyear;
            $requestor->gender         = $gender;
            $requestor->save();

            if (!empty($request->representative_name)) {
                if (!empty($request->representative_phone)) {
                    if (substr($request->representative_phone, 0, 1) === '0') {
                        $representative_phone = '+6' . $request->representative_phone;
                    } else {
                        $representative_phone = '+60' . $request->representative_phone;
                    }
                } else {
                    $representative_phone = null;
                }
                $representative = Representative::where('application_id', $application->id)->first();
                if (empty($representative)) {
                    $representative = new Representative;
                }
                $representative_ic_no = preg_replace("/[^a-zA-Z0-9]/", "", $request->representative_ic_no);
                $lastDigit            = (int) substr($representative_ic_no, -1);
                $gender               = ($lastDigit % 2 === 0) ? 'female' : 'male';
                $yearPart             = (int) substr($representative_ic_no, 0, 2);
                $currentYear          = (int) date('y');
                $currentFullYear      = (int) date('Y');
                $birthyear            = ($yearPart <= $currentYear) ? 2000 + $yearPart : 1900 + $yearPart;

                $representative->application_id = $application->id;
                $representative->name           = $request->representative_name;
                $representative->ic_no          = $representative_ic_no;
                $representative->phone          = $representative_phone;
                $representative->email          = $request->representative_email;
                $representative->birthyear      = $birthyear;
                $representative->gender         = $gender;
                $representative->save();
            }

            $application->step = 5;
            $application->save();
            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 5');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step5'));
        }
    }

    public function step5(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        $address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($address)) {
            $data['address'] = $address;
        }

        $data['ref_no'] = $ref_no;
        return view('application.form5')->with($data);
    }

    public function step5submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();

        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (empty($business_address)) {
            if (mb_strlen($request->unit) > 50 || max(mb_strlen($request->street), mb_strlen($request->district), mb_strlen($request->city)) > 80) {
                Session::flash('icon', 'error');
                Session::flash('message', 'Alamat terlalu panjang. No Unit maksimum 50 huruf dan nombor. Jalan, Taman/Kampung dan Bandar maksimum 80 huruf dan nombor.');
                return redirect()->back();
            }
            $business_address                 = new Address;
            $business_address->application_id = $application->id;
            $business_address->type           = 'business';
            $business_address->unit           = strtoupper($request->unit);
            $business_address->street         = strtoupper($request->street);
            $business_address->district       = strtoupper($request->district);
            $business_address->city           = strtoupper($request->city);
            $business_address->postcode       = strtoupper($request->postcode);
            $business_address->location       = strtoupper($request->location);
            $business_address->zone           = strtoupper($request->zone);
            if ($business_address->save()) {
                $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
                $zones        = [1 => 'GOMBAK', 2 => 'SELAYANG', 3 => 'KEPONG', 4 => 'RAWANG'];
                $zone         = $zones[$request->zone] ?? '';
                $full_address = $business_address->unit . ', ' . $business_address->street . ', ' . $business_address->district . ', ' . $business_address->city . ', ' . $business_address->postcode;
                $full_address .= ', ' . $zone . ', Selangor, Malaysia';
                $api_key_map = "AIzaSyATJf0C-UF_gqQNFs-392OuRZiv-Ho0u2o";

                try {
                    $data_map = Http::timeout(10)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                        'address' => $full_address,
                        'key'     => $api_key_map,
                    ])->json();

                    if (($data_map['status'] ?? null) === "OK") {
                        $business_address->lat = $data_map['results'][0]['geometry']['location']['lat'];
                        $business_address->lng = $data_map['results'][0]['geometry']['location']['lng'];
                        $business_address->save();
                    }
                } catch (Exception $ex) {
                    \Log::info('Geocode failed: ' . $ex->getMessage());
                }
                Session::flash('icon', 'success');
                Session::flash('message', 'Langkah 5 (Pastikan alamat anda betul)');
                return redirect(url('/permohonan' . '/' . $ref_no . '/step5'));
            }
        } else {
            $application->step = 6;
            $application->save();
            Session::flash('icon', 'success');
            Session::flash('message', 'Process Upload SSM');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step6'));
        }
    }

    public function step6(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        if (!empty($application)) {
            $data['application'] = $application;
        }
        $ssm = FileSSM::where('application_id', $application->id)->first();
        if (!empty($ssm)) {
            $data['ssm'] = $ssm;
        }
        $mail_address = Address::where('application_id', $application->id)->where('type', 'mail')->first();
        if (!empty($mail_address)) {
            $data['mail_address'] = $mail_address;
        }
        $data['ref_no'] = $ref_no;
        return view('application.form6')->with($data);
    }

    public function step6submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        $ssm         = FileSSM::where('application_id', $application->id)->first();

        if (empty($ssm)) {
            DB::beginTransaction();
            try {
                $stored          = $this->storeUploads($this->uploadedFiles($request->file_ssms), 'ssm', 'ssm');
                $file_path_array = array_column($stored, 'path');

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

                $data_ssm = $this->askAiWithPdfs($this->aiPdfPaths($stored, 'pdf.ssm-images', 'ssm'), $prompt);

                if (!$data_ssm || !$this->aiTrue($data_ssm['is_ssm_document'] ?? false)) {
                    throw new Exception('Couldn’t verify the file as an SSM file.');
                }

                $ssm                         = new FileSSM;
                $ssm->application_id         = $application->id;
                $ssm->file_path_array        = json_encode($file_path_array);
                $ssm->company_name           = $data_ssm['company_name'] ?? null;
                $ssm->registration_number    = $data_ssm['registration_number'] ?? null;
                $ssm->business_address       = json_encode($data_ssm['business_address'] ?? []);
                $ssm->nature_of_business     = $data_ssm['nature_of_business'] ?? null;
                $ssm->retained_earning       = $data_ssm['retained_earning'] ?? null;
                $ssm->revenue                = $data_ssm['revenue'] ?? null;
                $ssm->profit_loss_before_tax = $data_ssm['profit_loss_before_tax'] ?? null;
                $ssm->profit_loss_after_tax  = $data_ssm['profit_loss_after_tax'] ?? null;
                $ssm->director_list          = json_encode($data_ssm['director_list'] ?? []);
                $ssm->business_type          = $data_ssm['business_type'] ?? null;
                $ssm->business_activity_type = $data_ssm['business_activity_type'] ?? null;

                if ($ssm->save()) {
                    DB::commit();
                    Session::flash('icon', 'success');
                    Session::flash('message', 'Langkah 6 (Maklumat Profil Perniagaan / Syarikat)');
                    return redirect(url('/permohonan/' . $ref_no . '/step6'));
                }

            } catch (Exception $ex) {
                DB::rollback();
                \Log::info($ex->getMessage());
                Session::flash('icon', 'error');
                Session::flash('message', 'Sila muat naik dokumen rasmi SSM yang jelas dalam format JPG, PNG atau PDF (maksimum 5MB setiap fail).');
                return redirect()->back();
            }

        } else {
            $mail_address = Address::where('application_id', $application->id)->where('type', 'mail')->first();

            if (empty($mail_address)) {
                $mail_address                 = new Address;
                $mail_address->type           = 'mail';
                $mail_address->application_id = $application->id;
            }

            $mail_address->unit     = strtoupper($request->mail_addr_unit);
            $mail_address->street   = strtoupper($request->mail_addr_street);
            $mail_address->district = strtoupper($request->mail_addr_district);
            $mail_address->city     = strtoupper($request->mail_addr_city);
            $mail_address->postcode = strtoupper($request->mail_addr_postcode);
            $mail_address->save();

            $application->name   = $request->bus_name;
            $application->ssm_no = $request->ssm_no;
            $application->status = 'Process';
            $application->step   = 7;
            $application->save();

            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 7');
            return redirect(url('/permohonan/' . $ref_no . '/step7'));
        }
    }

    public function step7(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
        }

        if (!empty($application)) {
            $data['application'] = $application;
        }
        $agreement = FileAgreement::where('application_id', $application->id)->first();
        if (!empty($agreement)) {
            $data['agreement'] = $agreement;
        }
        $ic = FileIC::where('application_id', $application->id)->first();
        if (!empty($ic)) {
            $data['ic'] = $ic;
        }
        $representative = Representative::where('application_id', $application->id)->first();
        if (!empty($representative)) {
            $data['representative'] = $representative;
        }
        $requestor = Requestor::where('application_id', $application->id)->first();
        if (!empty($requestor)) {
            $data['requestor'] = $requestor;
        }
        $ssm = FileSSM::where('application_id', $application->id)->first();
        if (!empty($ssm)) {
            $data['ssm'] = $ssm;
        }
        $business_address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if (!empty($business_address)) {
            $data['business_address'] = $business_address;
        }
        $mail_address = Address::where('application_id', $application->id)->where('type', 'mail')->first();
        if (!empty($mail_address)) {
            $data['mail_address'] = $mail_address;
        }
        $application_licenses = ApplicationLicense::where('application_id', $application->id)->get();
        if (!empty($application_licenses)) {
            $data['application_licenses'] = $application_licenses;
        }
        $store_signs = StoreSign::where('application_id', $application->id)->get();
        if (!empty($store_signs)) {
            $data['store_signs'] = $store_signs;
        }
        $license_id_array      = ApplicationLicense::where('application_id', $application->id)->pluck('license_id');
        $application_documents = ApplicationDocument::whereIn('license_id', $license_id_array)->where('is_active', 1)->get();
        if (!empty($application_documents)) {
            $data['application_documents'] = $application_documents;
        }
        $data['done_documents'] = FileApplicationDocument::where('application_id', $application->id)->pluck('application_document_id')->all();
        $address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if ($address->location == 'KOMERSIAL') {
            $fee = 50;
        } else {
            $fee = 100;
        }
        $data['ref_no'] = $ref_no;
        $data['fee']    = $fee;
        return view('application.form7')->with($data);
    }

    public function step7submit(Request $request, $ref_no)
    {
        $application    = Application::where('ref_no', $ref_no)->first();
        $file_agreement = FileAgreement::where('application_id', $application->id)->first();

        if (empty($file_agreement)) {
            DB::beginTransaction();
            try {
                $license_ids       = ApplicationLicense::where('application_id', $application->id)->pluck('license_id');
                $required_docs     = ApplicationDocument::whereIn('license_id', $license_ids)->where('is_active', 1)->pluck('id');
                $uploaded_docs     = FileApplicationDocument::where('application_id', $application->id)->whereIn('application_document_id', $required_docs)->count();
                if ($uploaded_docs < count($required_docs)) {
                    DB::rollback();
                    Session::flash('icon', 'error');
                    Session::flash('message', 'Sila muat naik semua Dokumen Tambahan terlebih dahulu.');
                    return redirect()->back();
                }

                $stored          = $this->storeUploads($this->uploadedFiles($request->file_agreements), 'agreement', 'agreement');
                $file_path_array = array_column($stored, 'path');

                $buyers = '';
                if (!empty($application->name)) {
                    $buyers .= $application->name;
                }
                $requestor = Requestor::where('application_id', $application->id)->first();
                if (!empty($requestor)) {
                    $buyers .= ', ' . $requestor->name;
                }
                $representative = Representative::where('application_id', $application->id)->first();
                if (!empty($representative)) {
                    $buyers .= ', ' . $representative->name;
                }
                $prompt  = "You are analyzing scanned legal sale agreement documents.\nThe user has provided a list of potential buyer names.\n\nYour task:\n1. Read the documents carefully.\n2. Identify the official Purchaser/Buyer in the agreements.\n3. Compare the detected buyer with the provided list.\n\nIf ANY name from the provided list matches the buyer in ANY of the agreements, return true.\nIf NONE of the names match ANY of the buyer in the agreements, return false.\n\nThe buyer in the agreements may be:\nAn individual's full name, or a company's registered name\nIf the purchaser cannot be confidently identified, return false.\n\nBuyer list:\n$buyers\nOn the document where the condition is valid, check if the document contains an expiration date, validity period, or deadline\n\nReturn ONLY valid JSON in this exact format:{\"valid\": \"true\", \"expiration_date\": \"YYYY-MM-DD or null\"}";
                $data_agreement = $this->askAiWithPdfs($this->aiPdfPaths($stored, 'pdf.agreement-images', 'agreement'), $prompt);
                if (!empty($data_agreement) && $this->aiTrue($data_agreement['valid'] ?? false)) {
                    $file_agreement                  = new FileAgreement;
                    $file_agreement->application_id  = $application->id;
                    $file_agreement->valid           = 'true';
                    $file_agreement->expiration_date = strtotime($data_agreement['expiration_date'] ?? '') ? date('Y-m-d', strtotime($data_agreement['expiration_date'])) : null;
                    $file_agreement->file_path_array = json_encode($file_path_array);
                    if ($file_agreement->save()) {
                        DB::commit();
                        Session::flash('icon', 'success');
                        Session::flash('message', 'Langkah 7 (Periksa semula semua data yang telah diisi)');
                        return redirect(url('/permohonan' . '/' . $ref_no . '/step7'));
                    } else {
                        throw new Exception('Failed to save file agreements');
                    }
                } else {
                    throw new Exception('File Agreement is not valid');
                }
            } catch (Exception $ex) {
                DB::rollback();
                \Log::info($ex->getMessage());
                $message = 'Sila muat naik dokumen rasmi pemilik / penyewa premis yang jelas dalam format JPG, PNG atau PDF (maksimum 5MB setiap fail).';
                Session::flash('icon', 'error');
                Session::flash('message', $message);
                return redirect()->back();
            }
        } else {
            $application->open_time    = $request->open_time;
            $application->close_time   = $request->close_time;
            $application->company_size = $request->company_size;
            $application->is_resident  = $request->is_resident;
            $application->status       = 'Process';
            $application->step         = 8;
            $application->save();

            Session::flash('icon', 'success');
            Session::flash('message', 'Langkah 8');
            return redirect(url('/permohonan' . '/' . $ref_no . '/step8'));
        }
    }

    public function step8(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        } else {
            if (!empty($application->payment_status)) {
                abort(404);
            }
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
        $address = Address::where('application_id', $application->id)->where('type', 'business')->first();
        if ($address->location == 'KOMERSIAL') {
            $fee = 50;
        } else {
            $fee = 100;
        }

        $total_price              = $license_price + $store_sign_price + $cagaran_price + $fee;
        $application->total_price = $total_price;
        $application->save();
        $data['license_price']    = $license_price;
        $data['store_sign_price'] = $store_sign_price;
        $data['total_price']      = $total_price;
        $data['fee']              = $fee;
        $data['ref_no']           = $ref_no;
        return view('application.form8')->with($data);
    }

    public function step8submit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }
        session()->forget('ref_no');
        $application->payment_status = 'pending';
        $application->save();
        return redirect('payment/checkout/' . $ref_no);
    }

    public function processDocument(Request $request, $ref_no)
    {
        $document_id          = $request->input('document_id');
        $application_document = ApplicationDocument::find($document_id);

        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application)) {
            abort(404);
        }

        DB::beginTransaction();
        try {
            if (empty($application_document)) {
                throw new Exception('Document not found');
            }
            $stored          = $this->storeUploads($this->uploadedFiles($request->file('fileApplicationDocument')), 'application_document', $application_document->document_code);
            $file_path_array = array_column($stored, 'path');
            $data_document1  = $this->askAiWithPdfs($this->aiPdfPaths($stored, 'pdf.application-doc-images', 'application_document'), $application_document->prompt_ai);

            if (!$data_document1 || !$this->aiTrue($data_document1['is_legit_document'] ?? false)) {
                throw new Exception('Couldn’t verify the file as legit file.');
            }

            $file_application_document = FileApplicationDocument::where('application_id', $application->id)->where('application_document_id', $application_document->id)->first();
            if (empty($file_application_document)) {
                $file_application_document                          = new FileApplicationDocument;
                $file_application_document->application_id          = $application->id;
                $file_application_document->application_document_id = $application_document->id;
            }
            $file_application_document->json_file_path = json_encode($file_path_array);
            $file_application_document->save();
            $data_document['status']  = 'success';
            $data_document['message'] = 'berjaya baca dokumen';
            DB::commit();
            return $data_document;
        } catch (Exception $ex) {
            DB::rollback();
            \Log::info($ex->getMessage());
            $data_document['status']  = 'failed';
            $data_document['message'] = 'Dokumen ' . ($application_document->document_name ?? '') . ' tidak dapat disahkan. Sila muat naik dokumen yang jelas dalam format JPG, PNG atau PDF (maksimum 5MB).';
            return $data_document;
        }
    }

    private function uploadedFiles($items)
    {
        $files = [];
        foreach (array_filter(is_array($items) ? $items : [$items]) as $item) {
            $file = $item instanceof UploadedFile ? $item : base64ToFile($item);
            if (!$file->isValid() || $file->getSize() > self::UPLOAD_MAX_SIZE || !in_array($file->getMimeType(), self::UPLOAD_MIMES)) {
                throw new Exception('Rejected upload: ' . $file->getClientOriginalName());
            }
            $files[] = $file;
        }
        if (empty($files)) {
            throw new Exception('No file was found');
        }
        return $files;
    }

    private function storeUploads(array $files, $folder, $suffix)
    {
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
        $stored     = [];
        foreach ($files as $file) {
            $mime     = $file->getMimeType();
            $path     = $file->storeAs($folder, random_str(5) . strtotime("now") . '-file-' . $suffix . '.' . $extensions[$mime], 'public');
            $stored[] = [
                'path' => $path,
                'full' => Storage::disk('public')->path($path),
                'mime' => $mime,
            ];
        }
        return $stored;
    }

    private function aiPdfPaths(array $stored, $view, $folder)
    {
        $pdfs   = [];
        $images = [];
        foreach ($stored as $file) {
            if ($file['mime'] == 'application/pdf') {
                $pdfs[] = $file['full'];
            } else {
                $images[] = 'data:' . $file['mime'] . ';base64,' . base64_encode(file_get_contents($file['full']));
            }
        }
        if (!empty($images)) {
            $pdfPath = storage_path('app/public/' . $folder . '/combined_' . random_str(5) . time() . '.pdf');
            $pdf     = Pdf::loadView($view, ['images' => $images])->setPaper('a4', 'portrait');
            $pdf->setOptions(['isRemoteEnabled' => true]);
            $pdf->save($pdfPath);
            $pdfs[] = $pdfPath;
        }
        return $pdfs;
    }

    private function askAiWithPdfs(array $pdfPaths, $prompt)
    {
        $apiKey   = config('app.chatgpt_api_key');
        $file_ids = [];
        try {
            foreach ($pdfPaths as $pdfPath) {
                $upload = Http::timeout(60)->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                ])->attach('file', fopen($pdfPath, 'r'), basename($pdfPath))->post('https://api.openai.com/v1/files', [
                    'purpose' => 'assistants',
                ]);
                if (!$upload->successful()) {
                    throw new Exception('Failed to upload PDF to OpenAI: ' . $upload->body());
                }
                $file_ids[] = $upload->json()['id'];
            }

            $content = [];
            foreach ($file_ids as $file_id) {
                $content[] = ['type' => 'input_file', 'file_id' => $file_id];
            }
            $content[] = ['type' => 'input_text', 'text' => $prompt];

            $response = Http::timeout(120)->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->post('https://api.openai.com/v1/responses', [
                'model' => config('app.chatgpt_model'),
                'input' => [
                    [
                        'role'    => 'user',
                        'content' => $content,
                    ],
                ],
            ]);
            if (!$response->successful()) {
                throw new Exception('AI analysis failed: ' . $response->body());
            }

            $message = collect($response->json()['output'] ?? [])->firstWhere('type', 'message');
            return $this->decodeAiJson($message['content'][0]['text'] ?? null);
        } finally {
            foreach ($file_ids as $file_id) {
                try {
                    Http::timeout(10)->withHeaders(['Authorization' => 'Bearer ' . $apiKey])->delete('https://api.openai.com/v1/files/' . $file_id);
                } catch (Exception $ex) {
                    \Log::info('OpenAI file delete failed: ' . $ex->getMessage());
                }
            }
        }
    }

    private function readIc(UploadedFile $file, $role, $application)
    {
        $stored = $this->storeUploads([$file], 'ic', 'ic')[0];
        $rules  = "rules:\n" . FillingAssistance::where('type', 'ic')->pluck('rule')->implode("\n") . "\n";
        $prompt = "Find me the person name, the IC number, the gender whether it is Lelaki or Perempuan, and the postcode of the address. Verify the picture validity based on these $rules. Please response in the following json format:
                    {
                        'person_name': put the person name here,
                        'identification_number': put the identification number here in this format XXXXXX-XX-XXXX,
                        'person_gender': put the gender here as either Lelaki or Perempuan,
                        'address_postcode': put the postcode of the address here,
                        'is_valid': if valid return true, else return false
                    }
                        Otherwise, leave the person_name, identification_number, person_gender, and address_postcode empty/blank.
                    ";

        if ($stored['mime'] == 'application/pdf') {
            $data_ic = $this->askAiWithPdfs([$stored['full']], $prompt);
        } else {
            $response_ic = Http::timeout(60)->withHeaders([
                'Authorization' => 'Bearer ' . config('app.chatgpt_api_key'),
                'Content-Type'  => 'application/json',
            ])->post(config('app.chatgpt_endpoint'), [
                'model'    => config('app.chatgpt_model'),
                'messages' => [
                    [
                        'role'    => 'user',
                        'content' => [
                            [
                                'type'      => 'image_url',
                                'image_url' => ['url' => 'data:' . $stored['mime'] . ';base64,' . base64_encode(file_get_contents($stored['full']))],
                            ],
                            [
                                'type' => 'text',
                                'text' => $prompt,
                            ],
                        ],
                    ],
                ],
            ]);
            if (!$response_ic->successful()) {
                throw new Exception('AI analysis failed: ' . $response_ic->body());
            }
            $data_ic = $this->decodeAiJson($response_ic->json()['choices'][0]['message']['content'] ?? null);
        }

        $missing = array_filter(['person_name', 'identification_number', 'person_gender', 'address_postcode'], function ($key) use ($data_ic) {
            return empty($data_ic[$key]);
        });
        if (!empty($missing) || !$this->aiTrue($data_ic['is_valid'] ?? false)) {
            throw new Exception('Couldn’t verify the file as an identity card. Missing: ' . implode(', ', $missing) . '; is_valid: ' . json_encode($data_ic['is_valid'] ?? null));
        }

        $ic                 = new FileIC;
        $ic->role           = $role;
        $ic->application_id = $application->id;
        $ic->file_path      = $stored['path'];
        $ic->name           = $data_ic['person_name'];
        $ic->ic_no          = $data_ic['identification_number'];
        $ic->save();
        return $ic;
    }

    private function decodeAiJson($text)
    {
        if (empty($text)) {
            return null;
        }
        $text = preg_replace('/^```(?:json)?|```$/m', '', trim($text));
        return json_decode(trim($text), true);
    }

    private function aiTrue($value)
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
