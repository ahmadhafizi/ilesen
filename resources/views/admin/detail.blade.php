@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body overflow-auto">
                @csrf
                <h5 class="fw-bold text-primary mb-3">Maklumat Lesen Perniagaan</h5>
                <table class="table table-bordered mb-3">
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
                        <td class="fw-bold text-primary">Nama </td>
                        <td>{{ @$requestor->name }}</td>
                        <td class="fw-bold text-primary">Sah Sehingga</td>
                        <td>{{ date('d/m/Y', strtotime(@$application->expiration_date)) }}</td>
                    </tr>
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
                        <td colspan=4 class="fw-bold text-white bg-primary">Maklumat Lesen</td>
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
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
