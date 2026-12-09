@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-8 offset-md-2 my-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5 class="fw-bold text-primary">Maklumat Lesen Perniagaan</h5>
                <br>
                <table class="table table-bordered">
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Perniagaan</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama Lesen</td>
                        <td>{{ @$application->license_name }}</td>
                        <td class="fw-bold text-primary">Nama Syarikat/Perniagaan</td>
                        <td>{{ @$application->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama Syarikat/Perniagaan</td>
                        <td>{{ @$application->name }}</td>
                        <td class="fw-bold text-primary">SSM No</td>
                        <td>{{ @$application->ssm_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Waktu Perniagaan</td>
                        <td>{{ @$application->open_time }} - {{ @$application->close_time }}</td>
                        <td class="fw-bold text-primary">Saiz Syarikat</td>
                        <td>{{ @$application->company_size }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">No Akaun</td>
                        <td>{{ @$application->account_no }}</td>
                        <td class="fw-bold text-primary">No Siri</td>
                        <td>{{ @$application->series_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">No Rujukan</td>
                        <td>{{ @$application->file_no }}</td>
                        <td class="fw-bold text-primary">Sah Sehingga</td>
                        <td>{{ date('d/m/Y', strtotime(@$application->expiration_date)) }}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Pemohon</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama </td>
                        <td>{{ @$requestor->name }}</td>
                        <td class="fw-bold text-primary">IC </td>
                        <td>{{ @$requestor->ic_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Phone </td>
                        <td>{{ @$requestor->phone }}</td>
                        <td class="fw-bold text-primary">Email </td>
                        <td>{{ @$requestor->email}}</td>
                    </tr>
                    @if(!empty($representative))
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Wakil Pemohon</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama </td>
                        <td>{{ @$representative->name }}</td>
                        <td class="fw-bold text-primary">IC </td>
                        <td>{{ @$representative->ic_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Phone </td>
                        <td>{{ @$representative->phone }}</td>
                        <td class="fw-bold text-primary">Email </td>
                        <td>{{ @$representative->email}}</td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Lesen</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">No </td>
                        <td class="fw-bold text-primary">Kod</td>
                        <td class="fw-bold text-primary">Butiran</td>
                        <td class="fw-bold text-primary">Harga (RM)</td>
                    </tr>
                    @php $i = 1; @endphp
                    @foreach($licenses_info_array as $license_info)
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ @$license_info['code'] }}</td>
                        <td>{{ @$license_info['desc'] }}</td>
                        <td>{{ @$license_info['amount'] }}</td>
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Alamat Premis</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Unit </td>
                        <td>{{ @$business_address->unit }}</td>
                        <td class="fw-bold text-primary">Jalan </td>
                        <td>{{ @$business_address->street }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Taman/Kampung </td>
                        <td>{{ @$business_address->district }}</td>
                        <td class="fw-bold text-primary">Bandar </td>
                        <td>{{ @$business_address->city }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Poskod </td>
                        <td>{{ @$business_address->postcode }}</td>
                        <td class="fw-bold text-primary">Zone / Kawasan </td>
                        <td>{{ @$business_address->zone }} / {{ @$business_address->location }}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Alamat Surat Menyurat</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Unit </td>
                        <td>{{ @$mail_address->unit }}</td>
                        <td class="fw-bold text-primary">Jalan </td>
                        <td>{{ @$mail_address->street }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Taman/Kampung </td>
                        <td>{{ @$mail_address->district }}</td>
                        <td class="fw-bold text-primary">Bandar </td>
                        <td>{{ @$mail_address->city }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Poskod </td>
                        <td>{{ @$mail_address->postcode }}</td>
                        <td class="fw-bold text-primary"></td>
                        <td></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
