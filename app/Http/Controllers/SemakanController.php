<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\FilePermitDocument;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
use App\Models\Renew;
use App\Models\Requestor;
use DateTime;
use Illuminate\Http\Request;

class SemakanController extends Controller
{
    public function indexEsim(Request $request)
    {
        return view('semakan.esim');
    }

    public function esim(Request $request)
    {
        $secret_key = 'iL3SEN@20s6!';
        $idsys      = 'iLESEN';
        $mod        = $request->checking_type;
        $id         = $request->checking_id;
        $date       = date('dmY');
        $payload    = $mod . '_iLeS3N_' . $id . '^' . $date;
        $token      = hash_hmac('sha256', $payload, $secret_key);

        $somedata = array(
            'idsys' => $idsys,
            'id'    => $id,
            'mod'   => $mod,
            'token' => $token,
        );

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, 'https://apisim.mps.gov.my/api/ilesen/esim/checking');
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $somedata);

        $response = curl_exec($curl);
        $info     = curl_getinfo($curl);
        $err      = curl_error($curl);
        curl_close($curl);
        $response             = json_decode($response, true);
        $data_esim            = [];
        $data_esim['status']  = $response['status'];
        $data_esim['message'] = $response['message'];
        return $data_esim;
    }

    public function cagaran(Request $request)
    {
        $permit  = Permit::where('ref_no', 'AlBvIs0nh2Vk')->first();
        $payment = Payment::find(750);
        $hawker  = Hawker::where('permit_id', $permit->id)->where('role', 'owner')->first();

        if ($permit->charge_cagaran > 0) {
            $file_permit_cagaran = FilePermitDocument::where('permit_id', $permit->id)->where('json_info', 'like', '%No Akaun Bank%')->first();
            $permit_type         = PermitType::find($permit->permit_type_id);
            if (!empty($file_permit_cagaran)) {
                $data_permit_cagaran = json_decode($file_permit_cagaran->json_info, true);
                $addresses           = Address::where('type', 'business')->where('permit_id', $permit->id)->first();

                $nama       = $hawker->name;
                $kpbaru     = str_replace('-', '', $hawker->ic_no);
                $cagar1     = 'BAYARAN CAGARAN PERMIT PENJAJA SEMENTARA';
                $cagar2     = strtoupper($permit_type->name);
                $kodcagaran = 'C014';
                $amaun      = $permit->charge_cagaran;
                $akaunbank  = strtoupper($data_permit_cagaran['No Akaun Bank']);
                $kodbank    = 'MB2U0227';
                $notel      = substr($hawker->phone, 2);
                $nmakaun    = strtoupper($data_permit_cagaran['Nama Pemegang']);
                $tkhbayar   = date('d/m/Y', strtotime($payment->transaction_time));
                $tkhmula    = date('d/m/Y', strtotime($permit->tarikh_mula));
                $tkhtmt     = date('d/m/Y', strtotime($permit->tarikh_tamat));
                $dateMula   = new DateTime($permit->tarikh_mula);
                $dateTamat  = new DateTime($permit->tarikh_tamat);
                $bezaHari   = $dateMula->diff($dateTamat)->m;
                $tempcagar  = $bezaHari;
                $tmpoh      = 'B';
                $noresit    = Payment::receiptNo();
                $amtbayar   = $permit->charge_cagaran;
                $invno      = $payment->ref_no;

                $secret_key = 'L3S3N2o26_C4G4RAN';
                $payload    = '_c4g4r_' . $noresit;
                $token      = hash_hmac('sha256', $payload, $secret_key);

                $somedata = array(
                    'tiket'      => null,
                    'norujfail'  => null,
                    'nama'       => $nama,
                    'kplama'     => null,
                    'kpbaru'     => $kpbaru,
                    'alamat1'    => substr($addresses->street, 0, 80),
                    'alamat2'    => substr($addresses->district, 0, 80),
                    'alamat3'    => substr($addresses->city, 0, 80),
                    'alamat4'    => substr($addresses->unit, 0, 80),
                    'poskod'     => substr($addresses->postcode, 0, 80),
                    'cagar1'     => substr($cagar1, 0, 200),
                    'cagar2'     => substr($cagar2, 0, 200),
                    'cagar3'     => 'TEMPOH: ' . $tempcagar . ' BULAN',
                    'cagar4'     => substr($addresses->street . ' ' . $addresses->district . ' ' . $addresses->city, 0, 200),
                    'cagar5'     => substr('TARIKH : ' . $tkhmula . ' HINGGA ' . $tkhtmt, 0, 200),
                    'cagar6'     => '',
                    'kodcagaran' => 'C014',
                    'amaun'      => $amaun,
                    'akaunbank'  => $akaunbank,
                    'kodbank'    => $kodbank,
                    'notel'      => $notel,
                    'nohp'       => $notel,
                    'emel'       => $hawker->email,
                    'nmakaun'    => $nmakaun,
                    'tempcagar'  => '' . $tempcagar . '',
                    'tmpoh'      => $tmpoh,
                    'tkhbayar'   => $tkhbayar,
                    'tkhmula'    => $tkhmula,
                    'tkhtmt'     => $tkhtmt,
                    'noresit'    => $noresit,
                    'amtbayar'   => $amtbayar,
                    'invno'      => $invno,
                    'token'      => $token,
                );

                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, 'https://apisim.mps.gov.my/api/ilesen/savecagaran');
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, $somedata);

                $response = curl_exec($curl);
                $info     = curl_getinfo($curl);
                $err      = curl_error($curl);
                curl_close($curl);
                \Log::info($response, $info, $err);
                $response = json_decode($response, true);
                \Log::info($response['noakauncagaran']);
            }
        }
    }

    public function indexLesen(Request $request)
    {
        return view('semakan.lesen');
    }

    public function lesen(Request $request)
    {
        $ic  = preg_replace('/\D/', '', (string) $request->input('ic_no'));
        $ssm = $this->normalizeSsm($request->input('ssm_no'));

        $errors = [];
        if ($ic === '' && $ssm === '') {
            $errors[] = 'Sila masukkan No. Kad Pengenalan atau No. SSM.';
        }
        if ($ic !== '' && strlen($ic) != 12) {
            $errors[] = 'No. Kad Pengenalan mestilah 12 digit.';
        }
        if ($ssm !== '' && (strlen($ssm) < 4 || !preg_match('/\d/', $ssm))) {
            $errors[] = 'No. SSM tidak sah.';
        }
        if (!empty($errors)) {
            return redirect('semakan/lesen')->withInput()->withErrors($errors);
        }

        $data['licenses'] = $this->findLicenses($ic, $ssm);
        $data['permits']  = $this->findPermits($ic, $ssm);
        $data['searched'] = true;

        $request->flash();
        return view('semakan.lesen')->with($data);
    }

    public function receiptPayment(Request $request, $payment_ref_no)
    {
        $payment = Payment::where('ref_no', $payment_ref_no)->where('status', 1)
            ->whereIn('type', ['pindaan lesen perniagaan', 'pembaharuan lesen perniagaan', 'lanjut tempoh lesen sementara', 'pembaharuan permit penjaja'])
            ->first();
        if (empty($payment)) {
            abort(404);
        }
        $view = $payment->type == 'pembaharuan permit penjaja' ? 'renew.permit.payment.receipt' : 'renew.payment.receipt';
        return view($view)->with(['payment' => $payment]);
    }

    private function findLicenses($ic, $ssm)
    {
        $query = Application::whereIn('status', ['Success', 'terminated']);
        if ($ic !== '') {
            $query->whereIn('id', Requestor::where('ic_no', $ic)->select('application_id'));
        }
        if ($ssm !== '') {
            $query->whereRaw($this->ssmColumnSql('ssm_no') . ' LIKE ?', ['%' . $ssm . '%']);
        }
        $applications = $query->orderBy('id', 'desc')->get();
        if ($ssm !== '') {
            $applications = $applications->filter(function ($application) use ($ssm) {
                return $this->ssmMatches($application->ssm_no, $ssm);
            })->values();
        }
        if ($applications->isEmpty()) {
            return collect();
        }

        $ids        = $applications->pluck('id');
        $addresses  = Address::whereIn('application_id', $ids)->where('type', 'business')->get()->keyBy('application_id');
        $requestors = Requestor::whereIn('application_id', $ids)->get()->keyBy('application_id');
        $activities = ApplicationLicense::join('licenses', 'licenses.id', '=', 'application_licenses.license_id')
            ->whereIn('application_licenses.application_id', $ids)
            ->get(['application_licenses.application_id', 'licenses.activity_desc'])
            ->groupBy('application_id');
        $payments = Payment::whereIn('application_id', $ids)->where('status', 1)
            ->whereIn('type', ['lesen baharu perniagaan', 'pindaan lesen perniagaan'])
            ->orderBy('created_at')->get()->groupBy('application_id');
        $renews        = Renew::where('model_type', 'application')->whereIn('model_id', $ids)->where('status', 'success')->get();
        $renewPayments = Payment::where('model_type', 'renew')->whereIn('model_id', $renews->pluck('id'))->where('status', 1)
            ->whereIn('type', ['pembaharuan lesen perniagaan', 'lanjut tempoh lesen sementara'])->orderBy('created_at')->get();
        $renewOwner = $renews->pluck('model_id', 'id');

        return $applications->map(function ($application) use ($addresses, $requestors, $activities, $payments, $renewPayments, $renewOwner) {
            $receipts = collect($payments[$application->id] ?? [])->map(function ($payment) {
                $isNew = $payment->type == 'lesen baharu perniagaan';
                return $this->receiptItem($payment, $isNew ? 'Lesen Baharu' : 'Pindaan', $isNew ? url('receipt/' . $payment->ref_no) : url('semakan/resit/' . $payment->ref_no));
            });
            $renewReceipts = $renewPayments->filter(function ($payment) use ($renewOwner, $application) {
                return ($renewOwner[$payment->model_id] ?? null) == $application->id;
            })->map(function ($payment) {
                $label = $payment->type == 'lanjut tempoh lesen sementara' ? 'Lanjut Tempoh' : 'Pembaharuan';
                return $this->receiptItem($payment, $label, url('semakan/resit/' . $payment->ref_no));
            });

            $terminated = $application->status == 'terminated';
            return (object) [
                'status'      => $terminated ? 'dibatalkan' : $this->validityStatus($application->expiration_date),
                'name'        => $application->name,
                'ref_no'      => $application->ref_no,
                'ssm_no'      => $application->ssm_no,
                'owner'       => optional($requestors[$application->id] ?? null)->name,
                'type'        => collect($activities[$application->id] ?? [])->pluck('activity_desc')->filter()->unique()->implode(', ') ?: ($application->license_name ?: 'Lesen Perniagaan'),
                'terminated'  => $terminated,
                'validity'    => $application->expiration_date ? 'Sah sehingga ' . date('d-m-Y', strtotime($application->expiration_date)) : null,
                'address'     => $this->formatAddress($addresses[$application->id] ?? null),
                'certificate' => $terminated ? null : url('certificate/' . $application->ref_no),
                'receipts'    => $receipts->concat($renewReceipts)->sortBy('sort')->values(),
            ];
        });
    }

    private function findPermits($ic, $ssm)
    {
        $query = Permit::where('status', 'success');
        if ($ic !== '') {
            $query->whereIn('id', Hawker::where('role', 'owner')->whereRaw("REPLACE(ic_no, '-', '') = ?", [$ic])->select('permit_id'));
        }
        if ($ssm !== '') {
            $query->whereRaw($this->ssmColumnSql('ssm_no') . ' LIKE ?', ['%' . $ssm . '%']);
        }
        $permits = $query->orderBy('id', 'desc')->get();
        if ($ssm !== '') {
            $permits = $permits->filter(function ($permit) use ($ssm) {
                return $this->ssmMatches($permit->ssm_no, $ssm);
            })->values();
        }
        if ($permits->isEmpty()) {
            return collect();
        }

        $ids           = $permits->pluck('id');
        $addresses     = Address::whereIn('permit_id', $ids)->where('type', 'business')->get()->keyBy('permit_id');
        $owners        = Hawker::whereIn('permit_id', $ids)->where('role', 'owner')->get()->keyBy('permit_id');
        $permitTypes   = PermitType::pluck('name', 'id');
        $payments      = Payment::where('model_type', 'permit')->whereIn('model_id', $ids)->where('status', 1)->orderBy('created_at')->get()->groupBy('model_id');
        $renews        = Renew::where('model_type', 'permit')->whereIn('model_id', $ids)->where('status', 'success')->get();
        $renewPayments = Payment::where('model_type', 'renew')->whereIn('model_id', $renews->pluck('id'))->where('status', 1)
            ->where('type', 'pembaharuan permit penjaja')->orderBy('created_at')->get();
        $renewOwner = $renews->pluck('model_id', 'id');

        return $permits->map(function ($permit) use ($addresses, $owners, $permitTypes, $payments, $renewPayments, $renewOwner) {
            $permitPayments = collect($payments[$permit->id] ?? []);
            $receipts       = collect();
            if ($permitPayments->isNotEmpty()) {
                $receipt         = $this->receiptItem($permitPayments->last(), 'Permit', url('permit/receipt/' . $permit->ref_no));
                $receipt->amount = number_format($permitPayments->sum('amount'), 2);
                $receipt->date   = date('d-m-Y', strtotime($permitPayments->first()->created_at));
                $receipts->push($receipt);
            }
            $renewReceipts = $renewPayments->filter(function ($payment) use ($renewOwner, $permit) {
                return ($renewOwner[$payment->model_id] ?? null) == $permit->id;
            })->map(function ($payment) {
                return $this->receiptItem($payment, 'Pembaharuan', url('semakan/resit/' . $payment->ref_no));
            });

            $validity = null;
            if ($permit->tarikh_mula && $permit->tarikh_tamat) {
                $validity = date('d-m-Y', strtotime($permit->tarikh_mula)) . ' hingga ' . date('d-m-Y', strtotime($permit->tarikh_tamat));
            } elseif ($permit->tarikh_tamat) {
                $validity = 'Sah sehingga ' . date('d-m-Y', strtotime($permit->tarikh_tamat));
            }

            return (object) [
                'status'      => $this->validityStatus($permit->tarikh_tamat),
                'name'        => $permit->name,
                'ref_no'      => $permit->ref_no,
                'ssm_no'      => $permit->ssm_no,
                'owner'       => optional($owners[$permit->id] ?? null)->name,
                'type'        => $permitTypes[$permit->permit_type_id] ?? 'Permit',
                'terminated'  => false,
                'validity'    => $validity,
                'address'     => $this->formatAddress($addresses[$permit->id] ?? null),
                'certificate' => url('permit/certificate/' . $permit->ref_no),
                'receipts'    => $receipts->concat($renewReceipts)->sortBy('sort')->values(),
            ];
        });
    }

    private function validityStatus($expiration_date)
    {
        if (!empty($expiration_date) && strtotime($expiration_date) && date('Y-m-d', strtotime($expiration_date)) < date('Y-m-d')) {
            return 'tamat';
        }
        return 'aktif';
    }

    private function receiptItem($payment, $label, $url)
    {
        return (object) [
            'label'  => $label,
            'url'    => $url,
            'ref_no' => $payment->ref_no,
            'amount' => number_format($payment->amount, 2),
            'date'   => date('d-m-Y', strtotime($payment->created_at)),
            'sort'   => strtotime($payment->created_at),
        ];
    }

    private function formatAddress($address)
    {
        if (empty($address)) {
            return null;
        }
        $clean = function ($parts) {
            return array_filter(array_map(function ($part) {
                return trim((string) $part, " ,\t\n\r");
            }, $parts), 'strlen');
        };
        $line = implode(', ', $clean([$address->unit, $address->street, $address->district]));
        $city = implode(' ', $clean([$address->postcode, $address->city]));
        return trim(implode(', ', array_filter([$line, $city])));
    }

    private function normalizeSsm($value)
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));
    }

    private function ssmColumnSql($column)
    {
        $sql = 'UPPER(' . $column . ')';
        foreach (['-', ' ', '(', ')', '.', '/'] as $char) {
            $sql = "REPLACE(" . $sql . ", '" . $char . "', '')";
        }
        return $sql;
    }

    private function ssmMatches($stored, $ssm)
    {
        if ($this->normalizeSsm($stored) === $ssm) {
            return true;
        }
        foreach (preg_split('/[\s()\/,]+/', (string) $stored, -1, PREG_SPLIT_NO_EMPTY) as $token) {
            $token = $this->normalizeSsm($token);
            if ($token === $ssm || preg_replace('/[A-Z]+$/', '', $token) === $ssm) {
                return true;
            }
        }
        return false;
    }
}
