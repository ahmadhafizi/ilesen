<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Renew;
use DataTables;
use Illuminate\Http\Request;
use Session;

class LanjutTempohController extends RenewController
{
    public function index(Request $request)
    {
        return view('renew.index')->with([
            'title'    => 'LANJUT TEMPOH LESEN PERNIAGAAN SEMENTARA',
            'data_url' => url('lanjut-tempoh/list/data'),
        ]);
    }

    public function getData(Request $request)
    {
        $data = $this->searchApplications($request->ssm)
            ->where('license_name', self::TEMPORARY_LICENSE)
            ->orderBy('generated_at', 'desc')
            ->get();

        return DataTables::make($data)
            ->addIndexColumn()
            ->addColumn('company', function ($data) {
                return e($data->name) . '<br>' . e($data->ssm_no) . '<br><small>Tamat: ' . date('d-m-Y', strtotime($data->expiration_date)) . '</small>';
            })
            ->addColumn('address', function ($data) {
                $address = \App\Models\Address::where('application_id', $data->id)->where('type', 'business')->first();
                if (empty($address)) {
                    return '-';
                }
                return e($address->unit) . '<br>' . e($address->street) . '<br>' . e($address->district) . '<br>' . e($address->postcode . ' ' . $address->city);
            })
            ->addColumn('detail', function ($data) {
                return $this->extensionButton($data);
            })
            ->rawColumns(['company', 'address', 'detail'])
            ->toJson();
    }

    public function edit(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application) || !$this->isTemporary($application)) {
            abort(404);
        }
        if (!$this->canExtend($application)) {
            return $this->notYetOpen($application);
        }
        $data                        = $this->formData($application);
        $data['form_action']         = url('lanjut-tempoh/application/detail/' . $application->ref_no . '/update');
        $data['title']               = 'LANJUT TEMPOH LESEN PERNIAGAAN SEMENTARA';
        $data['extension']           = true;
        $data['amount']              = $data['extension_amount'];
        $data['new_expiration_date'] = date('d-m-Y', strtotime($this->extendedExpirationDate($application)));
        return view('renew.form')->with($data);
    }

    public function update(Request $request, $ref_no)
    {
        $application = Application::where('ref_no', $ref_no)->first();
        if (empty($application) || !$this->isTemporary($application)) {
            abort(404);
        }
        if (!$this->canExtend($application)) {
            return $this->notYetOpen($application);
        }
        $this->saveApplicantDetails($request, $application);

        $items                      = $this->licenseItems($application);
        $ref_no                     = Renew::refNo();
        $renew                      = new Renew;
        $renew->ref_no              = $ref_no;
        $renew->model_type          = 'application';
        $renew->model_id            = $application->id;
        $renew->type                = self::EXTENSION_TYPE;
        $renew->old_expiration_date = $application->expiration_date;
        $renew->new_expiration_date = $this->extendedExpirationDate($application);
        $renew->total_price         = $items['extension_amount'];
        $renew->status              = 'pending';
        $renew->payment_status      = 'pending';
        $renew->save();

        return redirect(url('pembaharuan/checkout/' . $ref_no));
    }

    private function notYetOpen($application)
    {
        Session::flash('icon', 'info');
        Session::flash('message', 'Lanjut tempoh untuk lesen ini boleh dibuat mulai ' . date('d-m-Y', $this->extensionOpensAt($application)) . '.');
        return redirect(url('lanjut-tempoh'));
    }
}
