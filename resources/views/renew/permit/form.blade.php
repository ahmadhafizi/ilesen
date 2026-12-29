@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form class="row mb-3" action="{{ url('permit/pembaharuan/detail/' . $permit->ref_no . '/update') }}" method="post">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <h3 class="fw-bold text-center">PEMBAHARUAN PERMIT PENJAJA</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <span class="fw-bold text-center"><i class="fas fa-info-circle text-success"></i> Sila pastikan semua maklumat telah disemak dan adalah tepat sebelum meneruskan proses pembayaran.</span>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h6 class="fw-bold text-center">Maklumat Permit</h6>
                </div>
                <div class="card-body">
                    <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 13px">
                        <tr>
                            <td><b>NAMA</b></td>
                            <td>: {{ strtoupper(@$hawker->name) }}</td>
                            <td><b>NO. AKAUN</b></td>
                            <td>: {{ @$permit->account_no }}</td>
                        </tr>
                        @php
                            preg_match('/\((.*?)\)/', $permit->ssm_no, $ssm_bracket);
                            if(!empty($ssm_bracket[1])) {
                                $ssm_no_end = $ssm_bracket[1];
                            } else {
                                $ssm_no_end = $permit->ssm_no;
                            }
                        @endphp
                        <tr>
                            <td><b>NO. KP</b></td>
                            <td>: {{ @$hawker->ic_no }} / ({{ $ssm_no_end }})</td>
                            <td><b>NO. BIL</b></td>
                            <td>: {{ @$permit->series_no }}</td>
                        </tr>
                        <tr>
                            <td><b>NAMA SYKT.</b></td>
                            <td>: {{ strtoupper(@$permit->name) }}</td>
                            <td><b>NO. RUJUKAN</b></td>
                            <td>: {{ @$permit->file_no }}</td>
                        </tr>
                        <tr>
                            <td><b>LOKASI PERNIAGAAN</b></td>
                            <td>: {{ strtoupper(@$address->street) }},<br>&nbsp; {{ strtoupper(@$address->district) }}<br>&nbsp; {{ @$address->postcode }}, {{ strtoupper(@$address->city) }}, SELANGOR</td>
                            <td><b>TARIKH</b></td>
                            <td>: {{ date('d-m-Y', strtotime($permit->created_at)) }}</td>
                        </tr>
                        <tr>
                            <td colspan=4><br></td>
                        </tr>
                        <tr>
                            <td style="width: 15%"><b>JENIS PERMIT</b></td>
                            <td style="width: 35%">: {{ @$permit_type->name }}
                                @if($permit->charge_khemah > 0.00)
                                <br>&nbsp; Permit Khemah Perniagaan
                                @endif
                            </td>
                            <td style="width: 15%"><b>AKTIVITI</b></td>
                            <td style="width: 35%">: {{ ucwords(strtolower(@$permit->activity_type)) }}</td>
                        </tr>
                        <tr>
                            <td><b>NO. TELEFON</b></td>
                            <td>: {{ @$hawker->phone }}</td>
                            <td><b>BIL. PEMBANTU</b></td>
                            <td>: {{ (!empty($helper)) ? $helper : 0 }}</td>
                        </tr>
                        <tr>
                            <td><b>TEMPOH</b></td>
                            <td>: {{ date('d M Y', strtotime($permit->tarikh_mula)) . ' - ' . date('d M Y', strtotime($permit->tarikh_tamat)) }}</td>
                            <td><b>MASA PERNIAGAAN</b></td>
                            <td>: {{ $permit->waktu_operasi }}</td>
                        </tr>

                        @if($permit_type->id == 7)
                            @php
                            $permit_bilangan_meja = '';
                            if (!empty($permit->bilangan_di_kaki_lima)) {
                                $permit_bilangan_meja .= ' Kaki Lima (';
                                $bilangan_di_kaki_lima = explode('-', $permit->bilangan_di_kaki_lima);
                                $permit_bilangan_meja .= $bilangan_di_kaki_lima[0] . ' unit, ' . $bilangan_di_kaki_lima[1] . ' - ' . $bilangan_di_kaki_lima[1];
                                $permit_bilangan_meja .= ')<br>';
                            }
                            if (!empty($permit->bilangan_di_parking)) {
                                $permit_bilangan_meja .= '&nbsp; Parking (';
                                $bilangan_di_parking = explode('-', $permit->bilangan_di_parking);
                                $permit_bilangan_meja .= $bilangan_di_parking[0] . ' unit, ' . $bilangan_di_parking[1] . ' - ' . $bilangan_di_parking[1];
                                $permit_bilangan_meja .= ')<br>';
                            }
                            if (!empty($permit->bilangan_di_kawasan_lapang)) {
                                $permit_bilangan_meja .= '&nbsp; Kawasan Lapang (';
                                $bilangan_di_kawasan_lapang = explode('-', $permit->bilangan_di_kawasan_lapang);
                                $permit_bilangan_meja .= $bilangan_di_kawasan_lapang[0] . ' unit, ' . $bilangan_di_kawasan_lapang[1] . ' - ' . $bilangan_di_kawasan_lapang[1];
                                $permit_bilangan_meja .= ')';
                            }
                            @endphp
                            <tr>
                                <td><b>MAKLUMAT MEJA</b></td>
                                <td colspan=3>: {!! nl2br(@$permit_bilangan_meja) !!}</td>
                            </tr>
                        @endif

                        @if(!empty($permit->mps_remark))
                            <tr>
                                <td><b>SYARAT MPS</b></td>
                                <td colspan=3>: {!! nl2br(@$permit->mps_remark) !!}</td>
                            </tr>
                        @endif

                        <tr>
                            <td></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-info text-white">
                    <h6 class="fw-bold text-center">Butiran Permit</h6>
                </div>
                <div class="card-body">
                    <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 13px">
                        <tr>
                            <th>KOD GL</th>
                            <th>BUTIR-BUTIR PERMIT</th>
                            <th colspan=2>KIRAAN</th>
                            <th class="text-end">JUMLAH (RM)</th>
                        </tr>
                        @if($permit->charge_permit > 0.00)
                        <tr>
                            <td>GL001</td>

                            @if ($permit_type->id == 1)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM3</td>
                            @endif

                            @if ($permit_type->id == 2)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x {{ $permit->bilangan_meja }} Meja x {{ $permit->bilangan_bulan * 30 }} Hari x RM3</td>
                            @endif

                            @if ($permit_type->id == 3)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM10</td>
                            @endif

                            @if ($permit_type->id == 4)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM5</td>
                            @endif

                            @if ($permit_type->id == 5)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x {{ $permit->bilangan_hari }} Hari x RM5</td>
                            @endif

                            @if ($permit_type->id == 6)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM10</td>
                            @endif

                            @if ($permit_type->id == 7)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_meja }} Meja x RM30 x {{ $permit->bilangan_bulan }} Bulan</td>
                            @endif

                            @if ($permit_type->id == 8)
                            @php $saiz_gegantung = explode('-', $permit->saiz_harga_gegantung); @endphp
                            <td>Caj Gegantung</td>
                            <td colspan=2>{{ $permit->bilangan_unit_gegantung }} Unit x RM {{ $saiz_gegantung[1] }} x {{ $permit->bilangan_bulan }} Bulan</td>
                            @endif

                            @if ($permit_type->id == 9)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_bulan }} Bulan x RM60</td>
                            @endif

                            @if ($permit_type->id == 10)
                            <td>Caj Permit</td>
                            <td colspan=2>RM360 bagi tempoh 6 bulan</td>
                            @endif

                            @if ($permit_type->id == 11)
                            <td>Caj Permit</td>
                            <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x RM360 bagi tempoh 6 bulan</td>
                            @endif

                            @if ($permit_type->id == 12)
                            <td>Caj Permit</td>
                            <td colspan=2>RM1000 bagi tempoh 6 bulan</td>
                            @endif

                            @if ($permit_type->id == 13)
                            <td>Caj Permit</td>
                            <td colspan=2>RM200 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif

                            <td class="text-end">{{ number_format($permit->charge_permit, 2) }}</td>
                        </tr>
                        @endif

                        @if($permit->charge_sticker > 0.00)
                        <tr>
                            <td>GL002</td>
                            <td>Caj Pelekat</td>
                            <td colspan=2>RM2 x {{ @$permit->bilangan_unit_pelekat }} Unit</td>
                            <td class="text-end">{{ number_format($permit->charge_sticker, 2) }}</td>
                        </tr>
                        @endif

                        @if($permit->charge_parking > 0.00)
                        <tr>
                            <td>GL003</td>
                            <td>Caj Parking</td>
                            @if($permit_type->id == 1)
                            <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif
                            @if($permit_type->id == 2)
                            <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif
                            @if($permit_type->id == 3)
                            <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif
                            @if($permit_type->id == 7)
                            <td colspan=2>RM30 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif
                            @if($permit_type->id == 9)
                            <td colspan=2>RM96 x {{ @$permit->bilangan_bulan }} Bulan</td>
                            @endif
                            <td class="text-end">{{ number_format($permit->charge_parking, 2) }}</td>
                        </tr>
                        @endif

                        @if($permit->charge_assistant > 0.00)
                        <tr>
                            <td>GL004</td>
                            <td>Caj Pembantu</td>
                            <td colspan=2>RM50 x {{ @$permit->bilangan_pembantu }} Pembantu</td>
                            <td class="text-end">{{ number_format($permit->charge_assistant, 2) }}</td>
                        </tr>
                        @endif

                        @if($permit->charge_khemah > 0.00)
                        <tr>
                            <td>GL007</td>
                            <td>Permit Khemah</td>
                            <td colspan=2>({{ $permit->bilangan_petak }} Petak + 2) x RM5 x {{ $permit->bilangan_hari }} Hari</td>
                            <td class="text-end">{{ number_format($permit->charge_khemah, 2) }}</td>
                        </tr>
                        @endif
                        @if($permit->charge_cagaran > 0.00)
                        <tr>
                            <td>GL005</td>
                            <td>Cagaran (Dikembalikan selepas tamat)</td>
                            <td colspan=2></td>
                            <td class="text-end">{{ number_format($permit->charge_cagaran, 2) }}</td>
                        </tr>
                        @endif

                        @if($permit->charge_visualiklan > 0.00)
                        <tr>
                            <td>GL008</td>
                            <td>Caj Visual Iklan</td>
                            <td colspan=2>RM{{ number_format($permit->charge_visualiklan, 2) }} bagi tempoh 6 bulan</td>
                            <td class="text-end">{{ number_format($permit->charge_visualiklan, 2) }}</td>
                        </tr>
                        @endif

                        <tr>
                            <td>GL006</td>
                            <td>Fi Pemprosesan</td>
                            <td colspan=2></td>
                            <td class="text-end">{{ number_format($permit->charge_processing, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end" colspan=4><b>JUMLAH (RM)</b></td>
                            <td class="text-end"><b>{{ number_format($total_price, 2) }}</b></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3 bg-info text-white">
                <div class="card-body">
                    <div class="mb-3 row align-items-center">
                        <div class="col-sm-4 text-center">
                            <strong>Tempoh Permit Sedia Ada:</strong>
                            <br>
                            {{ date('d/m/Y', strtotime($permit->tarikh_mula)) }}
                            -
                            {{ date('d/m/Y', strtotime($permit->tarikh_tamat)) }}
                        </div>
                        <div class="col-sm-1 text-center">
                            <strong>→</strong>
                        </div>
                        <div class="col-sm-7 text-center">
                            <strong>Tempoh Permit Yang Akan Diperbaharui:</strong>
                            <br>
                            <div class="d-flex align-items-center gap-2">
                                <input type="date" class="form-control" name="new_tarikh_mula" id="new_tarikh_mula"
                                    min="{{ date('Y-m-d', strtotime($permit->tarikh_tamat . ' +1 day')) }}"
                                    value="{{ date('Y-m-d', strtotime($permit->tarikh_tamat . ' +1 day')) }}" required
                                    >
                                <span>Sehingga</span>
                                <input type="date" class="form-control" name="new_tarikh_tamat" id="new_tarikh_tamat" readonly required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg text-white fw-bold" type="submit">
                    BUAT PEMBAYARAN <span class="badge bg-success">RM {{ number_format($total_price, 2) }}</span>
                </button>
            </div>
        </div>
        <br><br><br>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const duration = {{ $duration }};
        // Minimum allowed date: 1 day after existing permit expiry
        const minDate = "{{ date('Y-m-d', strtotime($permit->tarikh_tamat . ' +1 day')) }}";
        // Set minimum date for date picker
        $('#new_tarikh_mula').attr('min', minDate);
        function calculateEndDate() {
            let startDate = $('#new_tarikh_mula').val();
            if (startDate) {
                // Prevent date earlier than minimum allowed date
                if (startDate < minDate) {
                    alert('Tarikh mula tidak boleh lebih awal daripada tarikh tamat permit sedia ada.');
                    startDate = minDate;
                    $('#new_tarikh_mula').val(minDate);
                }
                // Calculate end date based on duration
                let date = new Date(startDate + 'T00:00:00');
                date.setDate(date.getDate() + duration);
                let year = date.getFullYear();
                let month = String(date.getMonth() + 1).padStart(2, '0');
                let day = String(date.getDate()).padStart(2, '0');
                $('#new_tarikh_tamat').val(
                    year + '-' + month + '-' + day
                );
            } else {
                $('#new_tarikh_tamat').val('');
            }
        }
        // Recalculate whenever user changes start date
        $('#new_tarikh_mula').on('change', calculateEndDate);
        // Calculate default end date when page loads
        calculateEndDate();
        // Final validation before form submission
        $('form').on('submit', function (e) {
            let startDate = $('#new_tarikh_mula').val();
            if (!startDate || startDate < minDate) {
                e.preventDefault();
                alert('Tarikh mula tidak boleh lebih awal daripada tarikh tamat permit sedia ada.');
                $('#new_tarikh_mula').val(minDate);
                calculateEndDate();
                return false;
            }
        });
    });
</script>
@endpush
