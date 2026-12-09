@extends('layouts.master')

@push('styles')
<style>
    .col-form-label {
        font-weight: 700 !important;
    }
    .form-control {
        color: purple;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <form class="card-body overflow-auto" action="{{ url('officer1/permit/approve/' . $permit->ref_no) }}" method="post">
                @csrf
                <h5 class="fw-bold text-primary mb-3">Maklumat Permit Penjaja Sementara</h5>
                <div class="row">
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Maklumat Pemohon</h6>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="hawker_name" name="hawker_name" value="{{ strtoupper(@$hawker->name) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">No. IC / Passport</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="hawker_ic_no" name="hawker_ic_no" value="{{ strtoupper(@$hawker->ic_no) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="hawker_phone" name="hawker_phone" value="{{ @$hawker->phone }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="hawker_email" name="hawker_email" value="{{ @$hawker->email }}" required>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Maklumat Permit</h6>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Jenis Permit</label>
                        <div class="col-sm-9">
                            {{ strtoupper(@$permit_type->name) }}
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Tempoh</label>
                        <div class="col-sm-4">
                            <input type="date" class="form-control" id="permit_tarikh_mula" name="permit_tarikh_mula" value="{{ $permit->tarikh_mula }}" required>
                        </div>
                        <div class="col-sm-1 text-center">-</div>
                        <div class="col-sm-4">
                            <input type="date" class="form-control" id="permit_tarikh_tamat" name="permit_tarikh_tamat" value="{{ $permit->tarikh_tamat }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Syarikat</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="permit_name" name="permit_name" value="{{ strtoupper(@$permit->name) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">SSM</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="permit_ssm_no" name="permit_ssm_no" value="{{ strtoupper(@$permit->ssm_no) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Jenis Aktiviti</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="permit_activity_type" name="permit_activity_type" value="{{ ucwords(@$permit->activity_type) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Keterangan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="permit_activity_description" name="permit_activity_description" value="{{ ucwords(@$permit->activity_description) }}">
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-3 col-form-label">Waktu Operasi</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="permit_waktu_operasi" name="permit_waktu_operasi" value="{{ ucwords(@$permit->waktu_operasi) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 mb-3 row">
                        <label class="col-sm-3 col-form-label">
                            Lokasi &nbsp;<a class="btn btn-outline-primary rounded-pill btn-sm" href="{{ 'https://www.google.com/maps/search/?api=1&query=' . @$address->lat . ',' . @$address->lng }}" target="_blank">View Location<i class="fas fa-map-marked-alt"></i></a>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="address_street" name="address_street" value="{{ strtoupper(@$address->street) }}" required>
                            <input type="text" class="form-control" id="address_district" name="address_district" value="{{ strtoupper(@$address->district) }}" required>
                            <input type="text" class="form-control" id="address_city" name="address_city" value="{{ strtoupper(@$address->city) }}" required>
                            <input type="text" class="form-control" id="address_postcode" name="address_postcode" value="{{ strtoupper(@$address->postcode) }}" required>
                            <select id="address_unit" name="address_unit" class="form-control" required>
                                <option value="">-- Pilih Daerah --</option>
                                <option value="Gombak" {{ ($address->unit == 'Gombak') ? 'selected' : '' }}>Gombak</option>
                                <option value="Rawang" {{ ($address->unit == 'Rawang') ? 'selected' : '' }}>Rawang</option>
                                <option value="Selayang" {{ ($address->unit == 'Selayang') ? 'selected' : '' }}>Selayang</option>
                                <option value="Kepong" {{ ($address->unit == 'Kepong') ? 'selected' : '' }}>Kepong</option>
                            </select>
                            <br>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Bilangan-Bilangan</h6>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan hari</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_hari" name="permit_bilangan_hari" value="{{ (!empty($permit->bilangan_hari)) ? $permit->bilangan_hari : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan bulan</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_bulan" name="permit_bilangan_bulan" value="{{ (!empty($permit->bilangan_bulan)) ? $permit->bilangan_bulan : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan meja</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_meja" name="permit_bilangan_meja" value="{{ (!empty($permit->bilangan_meja)) ? $permit->bilangan_meja : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan petak</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_petak" name="permit_bilangan_petak" value="{{ (!empty($permit->bilangan_petak)) ? $permit->bilangan_petak : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan unit gegantung</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_unit_gegantung" name="permit_bilangan_unit_gegantung" value="{{ (!empty($permit->bilangan_unit_gegantung)) ? $permit->bilangan_unit_gegantung : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan unit pelekat</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_unit_pelekat" name="permit_bilangan_unit_pelekat" value="{{ (!empty($permit->bilangan_unit_pelekat)) ? $permit->bilangan_unit_pelekat : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan tempoh</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_tempoh" name="permit_bilangan_tempoh" value="{{ (!empty($permit->bilangan_tempoh)) ? $permit->bilangan_tempoh : 0 }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Bilangan penjaja berkelompok</label>
                        <div class="col-sm-6">
                            <input type="number" class="form-control" id="permit_bilangan_penjaja_kelompok" name="permit_bilangan_penjaja_kelompok" value="{{ (!empty($permit->bilangan_penjaja_kelompok)) ? $permit->bilangan_penjaja_kelompok : 0 }}" required>
                        </div>
                    </div>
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
                        <div class="col-12 mb-3">
                            <h6 class="fw-bold text-primary text-decoration-underline">Malumat Meja (Permit Meja / Kerusi)</h6>
                        </div>
                        <div class="col-12 mb-3">
                            {!! nl2br(@$permit_bilangan_meja) !!}
                        </div>
                    @endif
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Caj Permit (Pegawai dibenarkan ubah nilai harga caj-caj tertentu)</h6>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Permit</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_permit" name="permit_charge_permit" value="{{ strtoupper(@$permit->charge_permit) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Khemah</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_khemah" name="permit_charge_khemah" value="{{ strtoupper(@$permit->charge_khemah) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Cagaran</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_cagaran" name="permit_charge_cagaran" value="{{ strtoupper(@$permit->charge_cagaran) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Pelekat</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_sticker" name="permit_charge_sticker" value="{{ strtoupper(@$permit->charge_sticker) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Parking</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_parking" name="permit_charge_parking" value="{{ strtoupper(@$permit->charge_parking) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Pembantu</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_assistant" name="permit_charge_assistant" value="{{ strtoupper(@$permit->charge_assistant) }}" required>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 mb-3 row">
                        <label class="col-sm-6 col-form-label">Caj Visual Iklan</label>
                        <div class="col-sm-6">
                            <input type="text" class="form-control" id="permit_charge_visualiklan" name="permit_charge_visualiklan" value="{{ strtoupper(@$permit->charge_visualiklan) }}" required>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Syarat MPS</h6>
                    </div>
                    <div class="col-12 col-md-12 mb-3">
                        <textarea class="form-control" name="mps_remark" id="mps_remark" rows=3 placeholder="Ulasan ini akan dipaparkan pada Permit Penjaja...">{!! @$permit->mps_remark !!}</textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <h6 class="fw-bold text-primary text-decoration-underline">Dokumen Dimuat Naik</h6>
                    </div>
                    <div class="col-12 mb-3">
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
                    </div>
                </div>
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
                            <button type="button" class="btn btn-danger text-white btn-lg" data-coreui-toggle="modal" data-coreui-target="#empModal">
                                REJECT
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal modal-lg" id="empModal" tabindex="-1">
    <form class="modal-dialog" action="{{ url('officer1/permit/reject/' . $permit->ref_no) }}" method="post">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Permohonan</h5>
                <button type="button" class="btn-close" data-coreui-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea class="form-control" name="reject_remark" id="reject_remark" rows=5 placeholder="Sila isi alasan permohonan ditolak..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-coreui-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-danger text-white" id="btn-reject">Reject</button>
            </div>
        </div>
    </form>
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
        $('#btn-reject').on('click', function(e) {
            var r = confirm("Anda pasti? Tekan 'OK' untuk meneruskan.");
            if (r == true) {
            } else {
                e.preventDefault();
            }
        })
    });
</script>
@endpush
