@extends('layouts.permit')

@push('styles')
<style>
    .card-input {
        background: #f8faff;
        border: 1.5px solid #e0e7ff;
        border-radius: 14px;
        padding: 16px;
        margin-top: 4px;
        margin-bottom: 1.1rem;
    }
    .card-row {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 10px;
        margin-bottom: 1.1rem;
    }
    .card-row .form-group {
        margin-bottom: 0px;
    }
    .waktu-between {
        text-align: center;
        font-size: 0.82rem;
        font-weight: 700;
        color: #64748b;
        white-space: nowrap;
        background: #e0e7ff;
        border-radius: 20px;
        padding: 4px 10px;
    }
</style>
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Maklumat Permit</span>
        <span id="stepCounter">4 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:33%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step4/store') }}" method="post" id="myForm">
    @csrf
    @php
    $timings = array('12:00 tengah malam'=>'0000', '12:30 pagi'=>'0030', '1:00 pagi'=>'0100', '1:30 pagi'=>'0130', '2:00 pagi'=>'0200', '2:30 pagi'=>'0230', '3:00 pagi'=>'0300', '3:30 pagi'=>'0330', '4:00 pagi'=>'0400', '4:30 pagi'=>'0430', '5:00 pagi'=>'0500', '5:30 pagi'=>'0530', '6:00 pagi'=>'0600', '6:30 pagi'=>'0630', '7:00 pagi'=>'0700', '7:30 pagi'=>'0730', '8:00 pagi'=>'0800', '8:30 pagi'=>'0830', '9:00 pagi'=>'0900', '9:30 pagi'=>'0930', '10:00 pagi'=>'1000', '10:30 pagi'=>'1030', '11:00 pagi'=>'1100', '11:30 pagi'=>'1130', '12:00 tengahari'=>'1200', '12:30 petang'=>'1230', '1:00 petang'=>'1300', '1:30 petang'=>'1330', '2:00 petang'=>'1400', '2:30 petang'=>'1430', '3:00 petang'=>'1500', '3:30 petang'=>'1530', '4:00 petang'=>'1600', '4:30 petang'=>'1630', '5:00 petang'=>'1700', '5:30 petang'=>'1730', '6:00 petang'=>'1800', '6:30 petang'=>'1830', '7:00 malam'=>'1900', '7:30 malam'=>'1930', '8:00 malam'=>'2000', '8:30 malam'=>'2030', '9:00 malam'=>'2100', '9:30 malam'=>'2130', '10:00 malam'=>'2200', '10:30 malam'=>'2230', '11:00 malam'=>'2300', '11:30 malam'=>'2330');
    $timingParking1s = array('6:30 petang'=>'1830', '7:00 malam'=>'1900', '7:30 malam'=>'1930', '8:00 malam'=>'2000', '8:30 malam'=>'2030', '9:00 malam'=>'2100', '9:30 malam'=>'2130', '10:00 malam'=>'2200', '10:30 malam'=>'2230', '11:00 malam'=>'2300', '11:30 malam'=>'2330');
    $timingParking2s = array('7:00 malam'=>'1900', '7:30 malam'=>'1930', '8:00 malam'=>'2000', '8:30 malam'=>'2030', '9:00 malam'=>'2100', '9:30 malam'=>'2130', '10:00 malam'=>'2200', '10:30 malam'=>'2230', '11:00 malam'=>'2300', '11:30 malam'=>'2330', '12:00 tengah malam'=>'0000', '12:30 pagi'=>'0030', '1:00 pagi'=>'0100', '1:30 pagi'=>'0130', '2:00 pagi'=>'0200', '2:30 pagi'=>'0230', '3:00 pagi'=>'0300');
    @endphp
    <div class="pemohon-card">
        <div id="step4" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">4</div>
                <h2>Maklumat Permit</h2>
                <p id="step4Desc">Maklumat permit untuk: {{ $permit_type->name }}</p>
            </div>
            <div class="pemohon-card-body">
                <div id="permitFieldsContainer">
                    <div class="form-group">
                        <label class="form-label">Nama Syarikat <span class="required">*</span></label>
                        <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Contoh: Sancy Sdn Bhd" value="{{ @$permit->name }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No Pendaftaran / SSM</label>
                        <input type="text" id="ssm_no" name="ssm_no" class="form-control" placeholder="Contoh: 1234567 (A1234)" value="{{ @$permit->ssm_no }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Aktiviti / Jualan <span class="required">*</span></label>
                        <input type="text" id="pAktiviti" name="pAktiviti" class="form-control" placeholder="Contoh: Jualan makanan, pakaian, buah-buahan..." value="{{ @$permit->activity_type }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Keterangan Aktiviti</label>
                        <textarea id="pKeterangan" name="pKeterangan" class="form-control" rows="2" placeholder="Huraian ringkas aktiviti perniagaan">{{ @$permit->activity_description }}</textarea>
                    </div>
                    @if($permit_type->is_tarikh_mula)
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Tarikh Mula <span class="required">*</span></label>
                            <input type="date" id="pTarikhMula" name="pTarikhMula" class="form-control" onchange="kiraTarikhTamat()" onkeydown="return false;" onpaste="return false;" ondrop="return false;" autocomplete="off" required>
                        </div>
                    @endif
                    @if($permit_type->is_tarikh_tamat)
                        <div class="form-group">
                            <label class="form-label">Tarikh Tamat</label>
                            <input type="date" id="pTarikhTamat" name="pTarikhTamat" class="form-control" readonly style="background:#f8f9fa;" required>
                        </div>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_hari)
                    <div class="form-group">
                        <label class="form-label">Bilangan Hari <span class="required">*</span></label>
                        <input type="number" id="pHari" name="pHari" class="form-control" min="1" placeholder="Contoh: 3" oninput="checkHariLimit();kiraTarikhTamat();kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_bulan)
                    <div class="form-group">
                        <label class="form-label">Bilangan Bulan <span class="required">*</span> <small style="color:#aaa">{{ in_array($permit_type->id, [8]) ? 'Maximum 6 bulan' : '' }}</small></label>
                        <input type="number" id="pBulan" name="pBulan" class="form-control" min="0" placeholder="Contoh: 6"
                            oninput="if (+this.value > 6) this.value = 6;kiraTarikhTamat();kiraCajLive()"
                            {{ in_array($permit_type->id, [1, 3]) ? 'readonly' : '' }}
                            required>
                    </div>
                    @endif
                    @if($permit_type->is_waktu_operasi)
                    <div class="form-group" id="waktuOpGroup">
                    </div>
                    @endif
                    @if($permit_type->is_atas_parking)
                    <div class="form-group">
                        <label class="form-label">Adakah aktiviti dijalankan atas parking? <span class="required">*</span></label>
                        <select id="pParking" name="pParking" class="form-control" onchange="kiraCajLive()" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_di_parking)
                    <div class="card-input">
                        <label class="form-label">Waktu Operasi Di Parking <small style="color:#aaa">(Waktu operasi di parking 6:30pm - 3:00am)</small></label>
                        <div class="card-row">
                            <div class="form-group">
                                <select class="form-control" name="pWaktuMulaDiParking" id="pWaktuMulaDiParking">
                                    <option value="">Dari...</option>
                                    @foreach($timingParking1s as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="waktu-between">Hingga</div>
                            <div class="form-group">
                                <select class="form-control" name="pWaktuTamatDiParking" id="pWaktuTamatDiParking">
                                    <option value="">Sampai...</option>
                                    @foreach($timingParking2s as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bilangan Meja Di Parking <small style="color:#aaa">(Jika ada)</small></label>
                            <input type="number" id="pDiParking" name="pDiParking" class="form-control" min="0" value="0" oninput="kiraMeja()">
                        </div>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_di_kaki_lima)
                    <div class="card-input">
                        <label class="form-label">Waktu Operasi Di Kaki Lima</label>
                        <div class="card-row">
                            <div class="form-group">
                                <select class="form-control" name="pWaktuMulaDiKakiLima" id="pWaktuMulaDiKakiLima">
                                    <option value="">Dari...</option>
                                    @foreach($timings as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="waktu-between">Hingga</div>
                            <div class="form-group">
                                <select class="form-control" name="pWaktuTamatDiKakiLima" id="pWaktuTamatDiKakiLima">
                                    <option value="">Sampai...</option>
                                    @foreach($timings as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bilangan Meja Di Kaki Lima <small style="color:#aaa">(Jika ada)</small></label>
                            <input type="number" id="pDiKakiLima" name="pDiKakiLima" class="form-control" min="0" value="0" oninput="kiraMeja()">
                        </div>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_di_kawasan_lapang)
                    <div class="card-input">
                        <label class="form-label">Waktu Operasi Di Kawasan Lapang</label>
                        <div class="card-row">
                            <div class="form-group">
                                <select class="form-control" name="pWaktuMulaDiKawasanLapang" id="pWaktuMulaDiKawasanLapang">
                                    <option value="">Dari...</option>
                                    @foreach($timings as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="waktu-between">Hingga</div>
                            <div class="form-group">
                                <select class="form-control" name="pWaktuTamatDiKawasanLapang" id="pWaktuTamatDiKawasanLapang">
                                    <option value="">Sampai...</option>
                                    @foreach($timings as $key => $timing)
                                    <option value="{{ $key }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bilangan Meja Di Kawasan Lapang <small style="color:#aaa">(Jika ada)</small></label>
                            <input type="number" id="pDiKawasanLapang" name="pDiKawasanLapang" class="form-control" min="0" value="0" oninput="kiraMeja()">
                        </div>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_meja)
                    <div class="form-group">
                        <label class="form-label">Bilangan Meja <span class="required">*</span></label>
                        <input type="number" id="pMeja" name="pMeja" class="form-control" min="1" placeholder="Contoh: 5" oninput="kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_tapak)
                    <div class="form-group">
                        <label class="form-label">Bilangan Tapak <span class="required">*</span></label>
                        <input type="number" id="pTapak" name="pTapak" class="form-control" min="1" placeholder="Contoh: 10" oninput="kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_petak)
                    <div class="form-group">
                        <label class="form-label">Bilangan Petak <span class="required">*</span></label>
                        <input type="number" id="pPetak" name="pPetak" class="form-control" min="1" placeholder="Contoh: 8" oninput="kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_unit_gegantung)
                    <div class="form-group">
                        <label class="form-label">Saiz Gegantung / Kain Rentang<span class="required">*</span> <small style="color:#aaa">(Pilih saiz yang berdekatan)</small></label>
                        <select class="form-control" name="pHargaGegantung" id="pHargaGegantung" oninput="kiraCajLive()">
                            <option data-price="20" value="8′ × 6′-20">8′ × 6′</option>
                            <option data-price="103.8" value="9′ × 30′-103.8">9′ × 30′</option>
                            <option data-price="120" value="10′ × 20′-120">10′ × 20′</option>
                            <option data-price="229.8" value="12′ × 26′-229.8">12′ × 26′</option>
                            <option data-price="274.52" value="12′ × 30′-274.52">12′ × 30′</option>
                            <option data-price="340.4" value="12′ × 36′-340.4">12′ × 36′</option>
                            <option data-price="122" value="13′ × 15′-122">13′ × 15′</option>
                            <option data-price="20" value="15′ × 3′-20">15′ × 3′</option>
                            <option data-price="20" value="16′ × 3′-20">16′ × 3′</option>
                            <option data-price="119.2" value="16.8′ × 11.5′-119.2">16.8′ × 11.5′</option>
                            <option data-price="50.30" value="17′ × 7′-50.3">17′ × 7′</option>
                            <option data-price="35" value="18′ × 3′-35">18′ × 3′</option>
                            <option data-price="307.83" value="18′ × 22′-307.83">18′ × 22′</option>
                            <option data-price="35" value="20′ × 3′-35">20′ × 3′</option>
                            <option data-price="68.1" value="20′ × 7′-68.1">20′ × 7′</option>
                            <option data-price="311.4" value="20′ × 20′-311.4">20′ × 20′</option>
                            <option data-price="54" value="25′ × 5′-54">25′ × 5′</option>
                            <option data-price="206.7" value="25′ × 11.5′-206.7">25′ × 11.5′</option>
                            <option data-price="132" value="26′ × 8′-132">26′ × 8′</option>
                            <option data-price="161.4" value="27′ × 9′-161.4">27′ × 9′</option>
                            <option data-price="204" value="36′ × 8′-204">36′ × 8′</option>
                            <option data-price="100.93" value="48′ × 3.5′-100.93">48′ × 3.5′</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bilangan Unit Gegantung / Kain Rentang<span class="required">*</span></label>
                        <input type="number" id="pGegantung" name="pGegantung" class="form-control" min="0" placeholder="Contoh: 2" oninput="changePelekatAmount();kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_unit_pelekat)
                    <div class="form-group">
                        <label class="form-label">Bilangan Unit Pelekat</label>
                        <input type="number" id="pPelekat" name="pPelekat" class="form-control" min="0" placeholder="" readonly required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_tempoh)
                    <div class="form-group">
                        <label class="form-label">Bilangan Tempoh (per 6 bulan) <span class="required">*</span></label>
                        <input type="number" id="pTempoh" name="pTempoh" class="form-control" min="1" placeholder="Contoh: 1 = 6 bulan, 2 = 12 bulan" oninput="kiraTarikhTamat();kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_bilangan_penjaja_kelompok)
                    <div class="form-group">
                        <label class="form-label">Bilangan Penjaja dalam Kelompok <span class="required">*</span></label>
                        <input type="number" id="pPenjaja" name="pPenjaja" class="form-control" min="1" placeholder="Contoh: 20" oninput="kiraCajLive()" required>
                    </div>
                    @endif
                    @if($permit_type->is_waktu_operasi)
                    <div class="form-group" id="waktuOpGroup">
                    </div>
                    @endif
                    @if($permit_type->is_ada_makanan_minuman)
                    <div class="form-group">
                        <label class="form-label">Adakah aktiviti melibatkan jualan makanan atau minuman? <span class="required">*</span></label>
                        <select id="pMakanan" name="pMakanan" class="form-control" onchange="checkHariLimit();kiraCajLive()" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    @endif
                    @if($permit_type->is_ada_gunting_rambut)
                    <div class="form-group">
                        <label class="form-label">Adakah aktiviti melibatkan perkhidmatan gunting rambut? <span class="required">*</span></label>
                        <select id="pGunting" name="pGunting" class="form-control" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    @endif
                    @if($permit_type->is_dalam_bangunan)
                    <div class="form-group">
                        <label class="form-label">Adakah aktiviti dijalankan dalam bangunan / kompleks? <span class="required">*</span></label>
                        <select id="pBangunan" name="pBangunan" class="form-control" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    @endif
                    @if($permit_type->is_permit_khemah)
                    <div class="card-input">
                        <div class="form-group">
                            <label class="form-label">Adakah aktiviti dijalankan dalam khemah atau gazebo sementara? <span class="required">*</span></label>
                            <select id="pPermitKhemah" name="pPermitKhemah" class="form-control" onchange="togglePermitKhemah()" required>
                                <option value="0">Tidak</option>
                                <option value="1">Ya</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bilangan Petak Untuk Khemah <span class="required">*</span></label>
                            <input type="number" id="pPetak" name="pPetak" class="form-control" min="1" placeholder="Contoh: 8" oninput="kiraCajLive()" required>
                        </div>
                    </div>
                    @endif
                    @if($permit_type->is_ada_visualiklan)
                    <div class="form-group">
                        <label class="form-label">Adakah anda ada visual iklan? <span class="required">*</span></label>
                        <select id="pVisualIklan" name="pVisualIklan" class="form-control" onchange="toggleVisualIklan()" required>
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    @endif
                    @if($permit_type->allow_helper)
                    <hr class="section-divider">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:0.75rem;">
                        <h4 style="font-size:0.95rem;color:var(--mps-blue-dark);"><i class="fas fa-users"></i> Maklumat Pembantu</h4>
                        <button type="button" class="btn btn-outline btn-sm" onclick="tambahPembantu()"><i class="fas fa-plus"></i> Tambah</button>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bilangan Pembantu</label>
                        <input type="number" id="pJumlahPembantu" name="pJumlahPembantu" class="form-control" min="0" value="0" readonly style="background:#f8f9fa;">
                    </div>
                    <div id="pembantuContainer"></div>
                        @if($permit_type->malaysian_helper)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i><span>Semua pembantu mestilah Warganegara Malaysia.</span>
                        </div>
                        @endif
                    @endif
                    <hr class="section-divider">
                    <div class="fee-breakdown" id="liveFeeBox" style="display:none">
                        <div class="fee-breakdown-header"><i class="fas fa-calculator"></i> Anggaran Caj (Kira Semula)</div>
                        <div id="liveFeeRows"></div>
                    </div>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step3') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" type="submit">
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const c = document.getElementById('waktuOpGroup');
    c.innerHTML = '';
    let html = '';
    const slots = [
        '12:00 tgh mlm','12:30 pagi',
        '1:00 pagi','1:30 pagi','2:00 pagi','2:30 pagi',
        '3:00 pagi','3:30 pagi','4:00 pagi','4:30 pagi',
        '5:00 pagi','5:30 pagi','6:00 pagi','6:30 pagi',
        '7:00 pagi','7:30 pagi','8:00 pagi','8:30 pagi',
        '9:00 pagi','9:30 pagi','10:00 pagi','10:30 pagi',
        '11:00 pagi','11:30 pagi','12:00 tengahari','12:30 petang',
        '1:00 petang','1:30 petang','2:00 petang','2:30 petang',
        '3:00 petang','3:30 petang','4:00 petang','4:30 petang',
        '5:00 petang','5:30 petang','6:00 petang','6:30 petang',
        '7:00 malam','7:30 malam','8:00 malam','8:30 malam',
        '9:00 malam','9:30 malam','10:00 malam','10:30 malam',
        '11:00 malam','11:30 malam'
    ];
    const slotOpts = slots.map(s => `<option value="${s}">${s}</option>`).join('');
    html += `
        <label class="form-label">Waktu Operasi Premis <span class="required">*</span></label>
        <style>
            .waktu-card{background:#f8faff;border:1.5px solid #e0e7ff;border-radius:14px;padding:16px;margin-top:4px;}
            .waktu-row{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:10px;}
            .waktu-select-wrap{position:relative;}
            .waktu-select-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--mps-blue);font-size:0.9rem;pointer-events:none;}
            .waktu-select-wrap select{padding-left:34px;border-radius:10px;border:1.5px solid #c7d2fe;background:#fff;font-size:0.9rem;height:44px;width:100%;cursor:pointer;appearance:none;-webkit-appearance:none;padding-right:28px;}
            .waktu-select-wrap select:focus{outline:none;border-color:var(--mps-blue);box-shadow:0 0 0 3px rgba(0,48,135,0.1);}
            .waktu-arrow-wrap{position:absolute;right:10px;top:50%;transform:translateY(-50%);pointer-events:none;color:#64748b;font-size:0.75rem;}
            .waktu-sep{text-align:center;font-size:0.82rem;font-weight:700;color:#64748b;white-space:nowrap;background:#e0e7ff;border-radius:20px;padding:4px 10px;}
            .waktu-result{margin-top:10px;background:#003087;color:#fff;border-radius:10px;padding:10px 14px;display:none;align-items:center;gap:10px;}
            .waktu-result i{font-size:1.1rem;opacity:.85;}
            .waktu-result span{font-size:0.9rem;font-weight:600;}
        </style>
        <div class="waktu-card">
            <div class="waktu-row">
                <div class="waktu-select-wrap">
                    <i class="fas fa-play-circle"></i>
                    <select id="pWaktuMula" name="pWaktuMula" onchange="kemaskiniWaktu()" required>
                        <option value="">Dari...</option>
                        ${slotOpts}
                    </select>
                    <span class="waktu-arrow-wrap"><i class="fas fa-chevron-down"></i></span>
                    </div>
                    <div class="waktu-sep">hingga</div>
                    <div class="waktu-select-wrap">
                    <i class="fas fa-stop-circle"></i>
                    <select id="pWaktuTamat" name="pWaktuTamat" onchange="kemaskiniWaktu()" required>
                        <option value="">Hingga...</option>
                        ${slotOpts}
                    </select>
                    <span class="waktu-arrow-wrap"><i class="fas fa-chevron-down"></i></span>
                </div>
            </div>
        <div class="waktu-result" id="pWaktuResult">
            <i class="fas fa-clock"></i>
            <span id="pWaktuResultText"></span>
        </div>
    </div>
    <input type="hidden" id="pWaktu">`;
    c.innerHTML = html;



    const today = new Date().toISOString().split('T')[0];
    const tMula = document.getElementById('pTarikhMula');
    // if (tMula) tMula.min = today;

    function kiraTarikhTamat() {
        const p = PERMIT_ENGINE.getPermit('{{ $permit_type->code }}');
        if (!p) return;
        const tMula = document.getElementById('pTarikhMula')?.value;
        if (!tMula) return;
        @if(in_array($permit_type->id, [1, 3]))
            const hariInput = document.getElementById('pHari');
            const bulanInput = document.getElementById('pBulan');
            const hari = parseInt(hariInput?.value) || 0;
            if (hariInput && bulanInput) {
                bulanInput.value = hari > 0 ? Math.ceil(hari / 30) : '';
            }
            const bulan = parseInt(bulanInput?.value) || 0;
        @else
            const hari = parseInt(document.getElementById('pHari')?.value) || 0;
            const bulan = parseInt(document.getElementById('pBulan')?.value) || 0;
        @endif

        @if(in_array($permit_type->id, [10, 11, 12]))
            const tempoh = 1;
        @else
            const tempoh = parseInt(document.getElementById('pTempoh')?.value) || 0;
        @endif

        const tTamat = PERMIT_ENGINE.hitungTarikhTamat(tMula, hari, bulan, tempoh);
        const el = document.getElementById('pTarikhTamat');
        if (el && tTamat) el.value = tTamat;
        kiraCajLive();
    }

    let pembantuList = [];
    function tambahPembantu() {
        pembantuList.push({ nama: '', ic: '' });
        renderPembantu();
    }

    function buangPembantu(i) {
        pembantuList.splice(i, 1);
        renderPembantu();
    }

    function renderPembantu() {
        const c = document.getElementById('pembantuContainer');
        if (!c) return;
        c.innerHTML = pembantuList.map((pb, i) => `
        <div class="pembantu-card">
            <button class="pembantu-remove" onclick="buangPembantu(${i})"><i class="fas fa-times"></i></button>
            <div class="pembantu-num">Pembantu ${i+1}</div>
            <div class="form-group">
                <label class="form-label">Nama Penuh</label>
                <input type="text" name="pembantu[${i}][name]" class="form-control" value="${pb.nama}" placeholder="Nama penuh pembantu" oninput="pembantuList[${i}].nama=this.value" required>
            </div>
            <div class="form-group">
                <label class="form-label">No. IC (Warganegara Malaysia)</label>
                <input type="text" name="pembantu[${i}][id]" class="form-control" value="${pb.ic}" placeholder="850312145678" oninput="pembantuList[${i}].ic=this.value" required>
            </div>
        </div>
        `).join('');
        const jmlEl = document.getElementById('pJumlahPembantu');
        if (jmlEl) jmlEl.value = pembantuList.length;
        kiraCajLive();
    }

    // Waktu Operasi — combine From + To into hidden input, show result banner
    function kemaskiniWaktu() {
        const mula   = document.getElementById('pWaktuMula')?.value  || '';
        const tamat  = document.getElementById('pWaktuTamat')?.value || '';
        const hidden = document.getElementById('pWaktu');
        const result = document.getElementById('pWaktuResult');
        const resTxt = document.getElementById('pWaktuResultText');
        if (mula && tamat) {
            const combined = mula + ' - ' + tamat;
            if (hidden)  hidden.value = combined;
            if (result)  result.style.display = 'flex';
            if (resTxt)  resTxt.textContent = combined;
        } else {
            if (hidden)  hidden.value = '';
            if (result)  result.style.display = 'none';
        }
    }

    function getPermitData() {
        return {
            aktiviti_jualan: document.getElementById('pAktiviti')?.value || '',
            keterangan_aktiviti: document.getElementById('pKeterangan')?.value || '',
            tarikh_mula: document.getElementById('pTarikhMula')?.value || '',
            tarikh_tamat: document.getElementById('pTarikhTamat')?.value || '',
            bilangan_hari: parseInt(document.getElementById('pHari')?.value) || 0,
            bilangan_bulan: parseInt(document.getElementById('pBulan')?.value) || 0,
            bilangan_meja: parseInt(document.getElementById('pMeja')?.value) || 0,
            bilangan_tapak: parseInt(document.getElementById('pTapak')?.value) || 0,
            bilangan_petak: parseInt(document.getElementById('pPetak')?.value) || 0,
            bilangan_harga_gegantung: parseFloat(document.getElementById('pHargaGegantung')?.selectedOptions[0].dataset.price) || 0,
            bilangan_unit_gegantung: parseInt(document.getElementById('pGegantung')?.value) || 0,
            bilangan_unit_pelekat: parseInt(document.getElementById('pPelekat')?.value) || 0,
            bilangan_tempoh: parseInt(document.getElementById('pTempoh')?.value) || 1,
            bilangan_penjaja_kelompok: parseInt(document.getElementById('pPenjaja')?.value) || 1,
            bilangan_visualiklan: parseInt(document.getElementById('pVisualIklan')?.value) || 0,
            bilangan_pembantu: pembantuList.length,
            waktu_operasi: document.getElementById('pWaktu')?.value || '',
            ada_makanan_minuman: document.getElementById('pMakanan')?.value === '1',
            ada_gunting_rambut: document.getElementById('pGunting')?.value === '1',
            dalam_bangunan: document.getElementById('pBangunan')?.value === '1',
            atas_parking: document.getElementById('pParking')?.value === '1',
        };
    }

    function kiraCajLive() {
        const data = getPermitData();
        const caj = PERMIT_ENGINE.hitungCaj('{{ $permit_type->code }}', data);
        if (!caj) return;
        const box = document.getElementById('liveFeeBox');
        const rows = document.getElementById('liveFeeRows');
        if (!box || !rows) return;
        box.style.display = 'block';
        rows.innerHTML = caj.breakdown.map(r => `
            <div class="fee-row">
                <span class="fee-label">${r.label}</span>
                <span class="fee-amount">${PERMIT_ENGINE.formatRM(r.nilai)}</span>
            </div>
            `).join('') + `
            <div class="fee-row total">
                <span class="fee-label">Jumlah Bayaran</span>
                <span class="fee-amount">${PERMIT_ENGINE.formatRM(caj.jumlah)}</span>
            </div>
            <input type="hidden" name="cagaran" value="${caj.cagaran}">
            <input type="hidden" name="caj_sticker" value="${caj.caj_pelekat}">
            <input type="hidden" name="caj_parking" value="${caj.caj_parking}">
            <input type="hidden" name="caj_permit" value="${caj.caj_permit}">
            <input type="hidden" name="caj_staff" value="${caj.caj_staff}">
            <input type="hidden" name="caj_khemah" value="${caj.caj_khemah}">
            <input type="hidden" name="caj_visualiklan" value="${caj.caj_visualiklan}">
            <input type="hidden" name="fi_proses" value="${caj.fi_proses}">
            <input type="hidden" name="jumlah" value="${caj.jumlah}">
        `;
    }

    @if(in_array($permit_type->id, [7]))
    // toggleParkingTime();
    // function toggleParkingTime() {
    //     const parking = document.getElementById('pParking');
    //     const mula = document.getElementById('pWaktuMula');
    //     if (!parking || !mula) return;
    //     const minTime = '6:30 petang';
    //     [mula].forEach(select => {
    //         Array.from(select.options).forEach(option => {
    //             if (option.value === '') return;
    //             const index = slots.indexOf(option.value);
    //             const minIndex = slots.indexOf(minTime);
    //             option.hidden = parking.value === '1' && index < minIndex;
    //         });
    //     });
    //     if (parking.value === '1') {
    //         if (slots.indexOf(mula.value) < slots.indexOf(minTime)) {
    //             mula.value = '';
    //         }
    //         kemaskiniWaktu();
    //     }
    // }
    @endif

    function changePelekatAmount() {
        bil_pelekat = document.getElementById('pPelekat');
        const input_gegantung = document.getElementById('pGegantung').value;
        bil_pelekat.value = input_gegantung;
    }

    function checkHariLimit() {
        @if($permit_type->id == 1)
        const hari = document.getElementById('pHari');
        const makanan = document.getElementById('pMakanan');
        if (!hari || !makanan) return;
        const maxHari = makanan.value === '1' ? 90 : 180;
        hari.max = maxHari;
        if (+hari.value > maxHari) {
            hari.value = maxHari;
            kiraTarikhTamat();
        }
        @endif
    }
    document.addEventListener('DOMContentLoaded', checkHariLimit);

    @if($permit_type->id == 7)
    document.getElementById('pMeja').readOnly = true;
    function kiraMeja() {
        const meja = document.getElementById('pMeja');
        bil_pelekat = document.getElementById('pPelekat');
        if (!meja) return;
        const parking = parseInt(document.getElementById('pDiParking')?.value) || 0;
        const kakiLima = parseInt(document.getElementById('pDiKakiLima')?.value) || 0;
        const kawasanLapang = parseInt(document.getElementById('pDiKawasanLapang')?.value) || 0;
        meja.value = parking + kakiLima + kawasanLapang;
        bil_pelekat.value = parking + kakiLima + kawasanLapang;
        kiraCajLive();
    }
    document.addEventListener('DOMContentLoaded', kiraMeja);
    @endif

    @if(in_array($permit_type->id, [3, 4, 5, 6]))
    function togglePermitKhemah() {
        const permitKhemah = document.getElementById('pPermitKhemah');
        const petak = document.getElementById('pPetak');
        if (!permitKhemah || !petak) return;
        if (permitKhemah.value === '1') {
            petak.disabled = false;
        } else {
            petak.value = 0;
            petak.disabled = true;
        }
        kiraCajLive();
    }
    document.addEventListener('DOMContentLoaded', togglePermitKhemah);
    @endif

    @if(in_array($permit_type->id, [10, 11, 12, 13]))
    function toggleVisualIklan() {
        kiraCajLive();
    }
    document.addEventListener('DOMContentLoaded', toggleVisualIklan);
    @endif
</script>
@endpush
