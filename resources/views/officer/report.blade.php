@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow mx-2">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                @php
                    $result_status = (!empty($compliance->override)) ? $compliance->override : $compliance->status;
                    if ($result_status == 'Low') {
                        $color = 'success';
                    } elseif ($result_status == 'Medium') {
                        $color = 'primary';
                    } elseif ($result_status == 'High') {
                        $color = 'warning';
                    } else {
                        $color = 'danger';
                    }
                @endphp
                <h5 class="fw-bold text-primary">KEPUTUSAN</h2>
                <div class="card shadow" style="border-radius: 15px">
                    <div class="card-header bg-{{ $color }}"></div>
                    <div class="card-body text-center">
                        <h1 class="text-{{ $color }} fw-bold">{{ $compliance->total_score }}</h1>
                        <h5 class="text-{{ $color }} fw-bold">{{ ucwords($result_status) }}</h5>
                    </div>
                </div>
                <hr>
                <h6 class="fw-bold text-primary">RINGKASAN PEMATUHAN</h6>
                <p><b>Nama Pegawai MPS: </b> {{ $user_officer->name }}</p>
                <p><b>Pegawai Bersama: </b> {!! nl2br(e(@$compliance->other_officer)) !!}</p>
                <p><b>Tarikh Dijadualkan: </b> {{ date('d/m/Y h:i:s A', strtotime($compliance->datetime_start)) }}</p>
                <p><b>Tarikh Mula: </b> {{ (!empty($compliance->datetime_start1)) ? date('d/m/Y h:i:s A', strtotime($compliance->datetime_start1)) : '' }}</p>
                <p><b>Tarikh Tamat: </b> {{ date('d/m/Y h:i:s A', strtotime($compliance->datetime_end)) }}</p>
                <hr>
                <h6 class="fw-bold text-primary">MAKLUMAT SYARIKAT</h6>
                <p><b>Nama Syarikat:</b> {{ @$application->name }}</p>
                <p><b>SSM No:</b> {{ @$application->ssm_no }}</p>
                <p><b>Alamat:</b> {{ @$business_address->unit . ', ' . @$business_address->street . ', ' . @$business_address->district . ', ' . @$business_address->city . ', ' . @$business_address->postcode  }}</p>
                <p><b>Zon/Kawasan:</b> {{ @$business_address->zone }} / {{ @$business_address->location }}</p>
                <hr>
                <h6 class="fw-bold text-primary">MAKLUMAT LESEN SEMENTARA</h6>
                <table class="table table-striped table-borderless">
                    <tr>
                        <th>Aktiviti</th>
                        <th>Harga (RM)</th>
                    </tr>
                    @php $i = 1; @endphp
                    @foreach($licenses_info_array as $license_info)
                    <tr>
                        <td>{{ @$license_info['desc'] }}</td>
                        <td>{{ @$license_info['amount'] }}</td>
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                </table>
                <hr>
                <h6 class="fw-bold text-primary">CATATAN PEGAWAI</h6>
                <hr>
                <p class="fw-bold">Catatan lesen: </p>
                @if (!empty($compliance->license_remark))
                    <p>{!! nl2br(e($compliance->license_remark)) !!}</p>
                @endif
                <p class="fw-bold">Catatan papan tanda: </p>
                @if (!empty($compliance->store_sign_remark))
                    <p>{!! nl2br(e($compliance->store_sign_remark)) !!}</p>
                @endif
                @if(!empty($risk0_images))
                <div class="row">
                    @foreach($risk0_images as $risk0_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk0_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">Catatan dokumen: </p>
                @if (!empty($compliance->document_remark))
                    <p>{!! nl2br(e($compliance->document_remark)) !!}</p>
                @endif
                <hr>
                <p class="fw-bold">B1. Risiko Kesihatan Awam: </p>
                @if (!empty($compliance->risk1_remark))
                    <p>{!! nl2br(e($compliance->risk1_remark)) !!}</p>
                @endif
                @if ($compliance->risk1_score > 0)
                    <ul>
                    @php $risk1_array = json_decode($compliance->risk1_array); @endphp
                    @foreach($risk1_array as $risk1_id)
                        @php $compliance_risk1 = App\Models\ComplianceRisk::find($risk1_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk1->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk1->section . ' - ' . $compliance_risk1->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if(!empty($risk1_images))
                <div class="row">
                    @foreach($risk1_images as $risk1_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk1_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B2. Risiko Kebakaran: </p>
                @if (!empty($compliance->risk2_remark))
                    <p>{!! nl2br(e($compliance->risk2_remark)) !!}</p>
                @endif
                @if ($compliance->risk2_score > 0)
                    <ul>
                    @php $risk2_array = json_decode($compliance->risk2_array); @endphp
                    @foreach($risk2_array as $risk2_id)
                        @php $compliance_risk2 = App\Models\ComplianceRisk::find($risk2_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk2->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk2->section . ' - ' . $compliance_risk2->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if(!empty($risk2_images))
                <div class="row">
                    @foreach($risk2_images as $risk2_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk2_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B3. Risiko Keselamatan Premis: </p>
                @if (!empty($compliance->risk3_remark))
                    <p>{!! nl2br(e($compliance->risk3_remark)) !!}</p>
                @endif
                @if ($compliance->risk3_score > 0)
                    <ul>
                    @php $risk3_array = json_decode($compliance->risk3_array); @endphp
                    @foreach($risk3_array as $risk3_id)
                        @php $compliance_risk3 = App\Models\ComplianceRisk::find($risk3_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk3->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk3->section . ' - ' . $compliance_risk3->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if(!empty($risk3_images))
                <div class="row">
                    @foreach($risk3_images as $risk3_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk3_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B4. Risiko Pematuhan Lesen: </p>
                @if (!empty($compliance->risk4_remark))
                    <p>{!! nl2br(e($compliance->risk4_remark)) !!}</p>
                @endif
                @if ($compliance->risk4_score > 0)
                    <ul>
                    @php $risk4_array = json_decode($compliance->risk4_array); @endphp
                    @foreach($risk4_array as $risk4_id)
                        @php $compliance_risk4 = App\Models\ComplianceRisk::find($risk4_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk4->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk4->section . ' - ' . $compliance_risk4->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if(!empty($risk4_images))
                <div class="row">
                    @foreach($risk4_images as $risk4_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk4_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
                <hr>
                <p class="fw-bold">B5. Risiko Operasi Dan Sejarah: </p>
                @if (!empty($compliance->risk5_remark))
                    <p>{!! nl2br(e($compliance->risk5_remark)) !!}</p>
                @endif
                @if ($compliance->risk5_score > 0)
                    <ul>
                    @php $risk5_array = json_decode($compliance->risk5_array); @endphp
                    @foreach($risk5_array as $risk5_id)
                        @php $compliance_risk5 = App\Models\ComplianceRisk::find($risk5_id); @endphp
                        <li class="text-danger {{ (!empty($compliance_risk5->override)) ? 'fw-bold' : ''}}">{{ $compliance_risk5->section . ' - ' . $compliance_risk5->risk }}</li>
                    @endforeach
                    </ul>
                @endif
                @if(!empty($risk5_images))
                <div class="row">
                    @foreach($risk5_images as $risk5_image)
                    <div class="col-6 col-md-3 mb-3">
                        <img src="{{ asset('storage/' . $risk5_image) }}" style="height: auto; width: 100%">
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

@endpush
