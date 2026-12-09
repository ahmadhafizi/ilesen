<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\FilePermitDocument;
use App\Models\Hawker;
use App\Models\Payment;
use App\Models\Permit;
use App\Models\PermitType;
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
}
