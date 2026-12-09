@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <form class="card-body overflow-auto" action="{{ url('officer1/permit/approve/' . $permit->ref_no) }}" method="post">
                @csrf
                @if(!empty($permit->reject_remark))
                <div class="alert alert-danger" role="alert">
                    {{ date('d/m/Y', strtotime($permit->rejected_at)) }}
                    <br>
                    {!! nl2br(@$permit->reject_remark) !!}
                </div>
                @endif
                <h5 class="fw-bold text-primary mb-3">Maklumat Permit Penjaja Sementara</h5>
                <table class="table table-bordered mb-3">
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Maklumat Pemohon</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama</td>
                        <td>{{ strtoupper(@$hawker->name)  }}</td>
                        <td class="fw-bold text-primary">No. IC / Passport</td>
                        <td>{{ strtoupper(@$hawker->ic_no) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Telefon</td>
                        <td>{{ @$hawker->phone }}</td>
                        <td class="fw-bold text-primary">Emel</td>
                        <td>{{ @$hawker->email }}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Maklumat Permit</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Jenis Permit</td>
                        <td>{{ strtoupper(@$permit_type->name) }}</td>
                        <td class="fw-bold text-primary">Tempoh</td>
                        <td>{{ date('d M Y', strtotime($permit->tarikh_mula)) . ' - ' . date('d M Y', strtotime($permit->tarikh_tamat)) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Lokasi</td>
                        <td colspan=3>{{ strtoupper(@$address->street .' '. @$address->district  .' '. @$address->city  .' '. @$address->postcode) }}
                            <a class="btn btn-outline-primary rounded-pill btn-sm" href="{{ 'https://www.google.com/maps/search/?api=1&query=' . @$address->lat . ',' . @$address->lng }}" target="_blank">View Location<i class="fas fa-map-marked-alt"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Syarikat</td>
                        <td>{{ strtoupper(@$permit->name) }}</td>
                        <td class="fw-bold text-primary">Bil. Pembantu</td>
                        <td>{{ @$helper }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Jenis Aktiviti</td>
                        <td>{{ ucwords(@$permit->activity_type) }}</td>
                        <td class="fw-bold text-primary">Keterangan</td>
                        <td>{{ ucwords(@$permit->activity_description) }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Waktu Perniagaan</td>
                        <td>{{ @$permit->waktu_operasi }}</td>
                        <td class="fw-bold text-primary">No Akaun</td>
                        <td>{{ @$permit->account_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">No Bil</td>
                        <td>{{ @$permit->series_no }}</td>
                        <td class="fw-bold text-primary">No Rujukan</td>
                        <td>{{ @$permit->file_no }}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Bilangan-Bilangan</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Bilangan hari</td>
                        <td>{{ (!empty($permit->bilangan_hari)) ? $permit->bilangan_hari : 0 }}</td>
                        <td class="fw-bold text-primary">Bilangan bulan</td>
                        <td>{{ (!empty($permit->bilangan_bulan)) ? $permit->bilangan_bulan : 0 }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Bilangan meja</td>
                        <td>{{ (!empty($permit->bilangan_meja)) ? $permit->bilangan_meja : 0 }}</td>
                        <td class="fw-bold text-primary">Bilangan tapak</td>
                        <td>{{ (!empty($permit->bilangan_tapak)) ? $permit->bilangan_tapak : 0 }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Bilangan petak</td>
                        <td>{{ (!empty($permit->bilangan_petak)) ? $permit->bilangan_petak : 0 }}</td>
                        <td class="fw-bold text-primary">Bilangan unit gegantung</td>
                        <td>{{ (!empty($permit->bilangan_unit_gegantung)) ? $permit->bilangan_unit_gegantung : 0 }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Bilangan unit pelekat</td>
                        <td>{{ (!empty($permit->bilangan_unit_pelekat)) ? $permit->bilangan_unit_pelekat : 0 }}</td>
                        <td class="fw-bold text-primary">Bilangan tempoh</td>
                        <td>{{ (!empty($permit->bilangan_tempoh)) ? $permit->bilangan_tempoh : 0 }}</td>
                    </tr>
                    @if($permit_type->id == 7)
                        @php
                        $permit_bilangan_meja = '';
                        if (!empty($permit->bilangan_di_kaki_lima)) {
                            $permit_bilangan_meja .= ' Kaki Lima (';
                            $bilangan_di_kaki_lima = explode('-', $permit->bilangan_di_kaki_lima);
                            $permit_bilangan_meja .= $bilangan_di_kaki_lima[0] . ' unit ' . $bilangan_di_kaki_lima[1] . ' - ' . $bilangan_di_kaki_lima[1];
                            $permit_bilangan_meja .= ')<br>';
                        }
                        if (!empty($permit->bilangan_di_parking)) {
                            $permit_bilangan_meja .= ' Parking (';
                            $bilangan_di_parking = explode('-', $permit->bilangan_di_parking);
                            $permit_bilangan_meja .= $bilangan_di_parking[0] . ' unit ' . $bilangan_di_parking[1] . ' - ' . $bilangan_di_parking[1];
                            $permit_bilangan_meja .= ')<br>';
                        }
                        if (!empty($permit->bilangan_di_kawasan_lapang)) {
                            $permit_bilangan_meja .= ' Kawasan Lapang (';
                            $bilangan_di_kawasan_lapang = explode('-', $permit->bilangan_di_kawasan_lapang);
                            $permit_bilangan_meja .= $bilangan_di_kawasan_lapang[0] . ' unit ' . $bilangan_di_kawasan_lapang[1] . ' - ' . $bilangan_di_kawasan_lapang[1];
                            $permit_bilangan_meja .= ')';
                        }
                        @endphp
                    @endif
                    <tr>
                        <td class="fw-bold text-primary">Bilangan penjaja berkelompok</td>
                        <td>{{ (!empty($permit->bilangan_penjaja_berkelompok)) ? $permit->bilangan_penjaja_berkelompok : 0 }}</td>
                        <td class="fw-bold text-primary">{{ ($permit_type->id == 7) ? 'Malumat Meja' : '' }}</td>
                        <td>{!! nl2br(@$permit_bilangan_meja) !!}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Caj Permit <small>(Pegawai dibenarkan ubah nilai harga caj-caj tertentu)</small></td>
                    </tr>
                    <tr>
                        <td colspan=4>
                            <div class="row">
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Caj Permit</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_permit" class="form-control" value="{{ $permit->charge_permit }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Caj Khemah</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_khemah" class="form-control" value="{{ $permit->charge_khemah }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Cagaran</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_cagaran" class="form-control" value="{{ $permit->charge_cagaran }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Caj Pelekat</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_sticker" class="form-control" value="{{ $permit->charge_sticker }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Sewaan Parking</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_parking" class="form-control" value="{{ $permit->charge_parking }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Caj Pembantu</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_assistant" class="form-control" value="{{ $permit->charge_assistant }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md">
                                    <label class="form-label fw-bold text-primary">Caj Pembantu</label>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">RM</span>
                                        <input type="text" name="charge_visualiklan" class="form-control" value="{{ $permit->charge_visualiklan }}">
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Ulasan MPS</td>
                    </tr>
                    <tr>
                        <td colspan=4>
                            <textarea class="form-control" name="mps_remark" id="mps_remark" rows=3 placeholder="Ulasan ini akan dipaparkan pada Permit Penjaja...">{!! @$permit->mps_remark !!}</textarea>
                        </td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Dokumen Dimuat Naik</td>
                    </tr>
                    <tr>
                        <td colspan=4>
                            @php $i = 0; @endphp
                            @if(count($documents) > 0)
                                <ul class="list-group">
                                    @php $i++; @endphp
                                    <li class="list-group-item btn text-start bg-info text-white" onclick="window.open('{{ asset('storage/' . $file_ic->file_path) }}', '_blank');">{{ $i }}. <a class="text-decoration-none text-white" href="{{ asset('storage/' . $file_ic->file_path) }}" target="_blank">Salinan IC <i class="fas fa-up-right-from-square text-white"></i></a></li>
                                    @if(!empty($file_ssm))
                                        @php $file_ssms = json_decode($file_ssm->file_path_array); @endphp
                                        @foreach($file_ssms as $ssm)
                                            @php $i++; @endphp
                                            <li class="list-group-item btn text-start bg-info text-white" onclick="window.open('{{ asset('storage/' . $ssm) }}', '_blank');">{{ $i }}. <a class="text-decoration-none text-white" href="{{ asset('storage/' . $ssm) }}" target="_blank">Salinan SSM <i class="fas fa-up-right-from-square text-white"></i></a></li>
                                        @endforeach
                                    @endif
                                    @foreach($documents as $document)
                                        @php $files = json_decode($document->json_file_path); @endphp
                                        @foreach($files as $file)
                                            @php $i++; @endphp
                                            <li class="list-group-item btn text-start bg-info text-white" onclick="window.open('{{ asset('storage/' . $file) }}', '_blank');">{{ $i }}. <a class="text-decoration-none text-white" href="{{ asset('storage/' . $file) }}" target="_blank">{{ $document->document_name }} <i class="fas fa-up-right-from-square text-white"></i></a></li>
                                        @endforeach
                                        @if(!empty($document->json_info))
                                            @php $infos = json_decode($document->json_info); @endphp
                                            @foreach($infos as $info_param => $info)
                                                <li class="list-group-item"><span class="text-info">{{ $info_param }}</span>: {{ $info }}</li>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                    </tr>
                </table>
                @if($permit->status == 'processing')
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" id="btn-approve" class="btn btn-success text-white btn-lg">
                                APPROVE
                            </button>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-grid gap-2 mb-3">
                            <button type="button" class="btn btn-danger text-white btn-lg">
                                REJECT
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('#btn-approve').on('click', function(e) {
            var r = confirm("Anda pasti? Tekan 'OK' untuk meneruskan.");
            if (r == true) {
            } else {
                e.preventDefault();
            }
        })
    });
</script>
@endpush
