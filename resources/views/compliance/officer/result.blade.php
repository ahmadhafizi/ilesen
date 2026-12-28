@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">
                <a href="{{ url('pematuhan/officer') . '/5/' . $compliance->id . '/' . $application->ref_no . '/risk' }}" class="btn btn-outline-primary mb-3">
                    <i class="fa fa-arrow-left me-2"></i> Kembali
                </a>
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
                <p><b>Pegawai Bersama: </b> {!!  nl2br(e(@$compliance->other_officer)) !!}</p>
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
                <hr>
                <p class="fw-bold">Catatan dokumen: </p>
                @if (!empty($compliance->document_remark))
                    <p>{!! nl2br(e($compliance->document_remark)) !!}</p>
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

                <hr>
                @if(!empty($amendment_items))
                <h6 class="fw-bold text-primary">PINDAAN MAKLUMAT</h6>
                    <table class="table table-striped table-borderless">
                        <thead>
                            <tr class="table-primary" style="--cui-table-bg: #5046e5 !important; --cui-table-color: white !important">
                                <td>Maklumat</td>
                                <td>Penambahan</td>
                                <td class="text-end">Harga (RM)</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $type = [
                                    'activity' => 'Aktiviti',
                                    'store_sign' => 'Papan Tanda',
                                ];
                            @endphp
                                @foreach($amendment_items as $amendment_item)
                                @php
                                    if ($amendment_item->type == 'activity') {
                                        $amendment_datas = [];
                                        $old_datas = [];
                                        $licenses = json_decode($amendment_item['data'], true);
                                        $licenses = json_decode($licenses, true);
                                        foreach($licenses as $license) {
                                            $activity_desc = $license['activity_desc'];
                                            foreach ($license['activity'] as $activity) {
                                                if (!empty($activity['size'])) {
                                                    $activity_name = $activity['activity'];
                                                    $size          = (int) $activity['size'];
                                                    if ($activity_name == 'PEJABAT URUSAN') {
                                                        $license_find = App\Models\License::where('activity_desc', $activity_name);
                                                    } else {
                                                        $license_find = App\Models\License::where('activity_desc', $activity_desc);
                                                    }
                                                    if ($activity_name != 'MENIAGA' && $activity_name != 'PEJABAT URUSAN') {
                                                        $license_find = $license_find->where('activity', $activity_name);
                                                    }
                                                    $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                                    $license_find = $license_find->first();

                                                    $description1 = '';
                                                    $description1 .= $license_find->activity_desc;
                                                    if (!empty($license_find->activity)) {
                                                        $description1 .= ' (' . $license_find->activity . ')';
                                                    }
                                                    if (!empty($license_find->size)) {
                                                        $description1 .= ' (' . $license_find->size . ')';
                                                    }

                                                    array_push($amendment_datas, $description1);
                                                }
                                            }
                                        }
                                    } elseif ($amendment_item->type == 'store_sign') {
                                        $amendment_datas = [];
                                        $old_datas = [];
                                        $store_signs = json_decode($amendment_item['data'], true);
                                        $store_signs = json_decode($store_signs, true);
                                        foreach ($store_signs as $store_sign) {
                                            $description2 = '';
                                            $description2 .= 'IKLAN PAPAN TANDA ' . $store_sign['size'] . ' M2';
                                            if (!empty($store_sign['double_side'])) {
                                                $description2 .= ' DUA MUKA';
                                            }
                                            if (!empty($store_sign['description'])) {
                                                $description2 .= ' (' . $store_sign['description'] . ')';
                                            }
                                            array_push($amendment_datas, $description2);
                                        }
                                    } else {
                                        $amendment_datas = json_decode($amendment_item['data'], true);
                                        $old_datas = json_decode($amendment_item['old_data'], true);
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $type[$amendment_item->type] }}</td>
                                    <td>
                                        @foreach($amendment_datas as $value)
                                            {{ $value }} <br><br>
                                        @endforeach
                                    </td>
                                    <td class="text-end">{{ $amendment_item->total_price }}</td>
                                </tr>
                                @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td class="text-end fw-bold" colspan=2>JUMLAH</td>
                                <td class="text-end fw-bold">{{ $amendment->total_price }}</td>
                            </tr>
                        </tfoot>
                    </table>
                    @endif
                <hr>
                <h6 class="text-primary"><b>Tamat Pematuhan</b> - Berikan keputusan pematuhan kepada pemilik perniagaan, sekiranya terdapat keperluan pematuhan atau bayaran pindaan.</h6>
                <div class="d-grid gap-2 mb-3">
                    <a class="btn btn-primary btn-lg" id="btn-submit" href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/notify' }}">
                        Tamat Pematuhan
                    </a>
                </div>
                <div class="d-flex align-items-center my-3">
                    <hr class="flex-grow-1">
                        <span class="px-3 text-muted">Ataupun</span>
                    <hr class="flex-grow-1">
                </div>
                <div class="d-grid gap-2 mb-3">
                    <a class="btn btn-success btn-lg text-white" id="btn-complete" href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/complete' }}">
                        KELULUSAN LESEN PENUH
                    </a>
                </div>
                <div class="d-grid gap-2 mb-3">
                    <a class="btn btn-danger btn-lg text-white" id="btn-cancel" href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/cancel' }}">
                        BATALKAN LESEN
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#btn-complete').click(function(e) {
            var r = confirm("Anda pasti untuk beri KELULUSAN LESEN PENUH? Tekan 'OK' untuk meneruskan.");
            if (r == true) {
            } else {
                e.preventDefault();
            }
        })
        $('#btn-cancel').click(function(e) {
            e.preventDefault();
            var reason = prompt("Anda pasti untuk BATALKAN LESEN? Sila nyatakan alasan pembatalan (maksimum 80 aksara).");
            if (reason === null) {
                return;
            }
            if (!reason.trim()) {
                alert('Sila nyatakan alasan pembatalan lesen.');
                return;
            }
            $('<form>', { method: 'POST', action: $(this).attr('href') })
                .append($('<input>', { type: 'hidden', name: '_token', value: '{{ csrf_token() }}' }))
                .append($('<input>', { type: 'hidden', name: 'cancellation_reason', value: reason.trim() }))
                .appendTo('body')
                .submit();
        })
    })
</script>

@endpush
