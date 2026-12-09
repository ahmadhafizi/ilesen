@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Caj & Hantar</span>
        <span id="stepCounter">9 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:100%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step9/store') }}" method="post" id="myForm">
    @csrf
    <div class="pemohon-card">
        <div id="step9" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">9</div>
                <h2>Caj Permit &amp; Pengesahan Akhir</h2>
                <p>Semak ringkasan permohonan dan caj permit sebelum menghantar.</p>
            </div>
            <div class="pemohon-card-body">

                <!-- Summary -->
                <div class="summary-box mb-2">
                    <div class="summary-title"><i class="fas fa-user"></i> Maklumat Pemohon</div>
                    <div class="summary-item"><span class="si-label">Nama</span><span class="si-value" id="sumNama">{{ @$hawker->name }}</span></div>
                    <div class="summary-item"><span class="si-label">No. IC / Passport</span><span class="si-value" id="sumIC">{{ @$hawker->ic_no }}</span></div>
                    <div class="summary-item"><span class="si-label">Telefon</span><span class="si-value" id="sumTelefon">{{ @$hawker->phone }}</span></div>
                    <div class="summary-item"><span class="si-label">Emel</span><span class="si-value" id="sumEmail">{{ @$hawker->email }}</span></div>
                </div>

                <div class="summary-box mb-2">
                    <div class="summary-title"><i class="fas fa-file-alt"></i> Maklumat Permit</div>
                    <div class="summary-item"><span class="si-label">Jenis Permit</span><span class="si-value" id="sumJenisPermit">{{ @$permit_type->name }}</span></div>
                    @if(!empty($permit->activity_type))
                    <div class="summary-item" id="sumAktivitiRow"><span class="si-label">Aktiviti</span><span class="si-value" id="sumAktiviti">{{ @$permit->activity_type }}</span></div>
                    @endif
                    <div class="summary-item"><span class="si-label">Tempoh</span><span class="si-value" id="sumTempoh">{{ date('d M Y', strtotime($permit->tarikh_mula)) . ' - ' . date('d M Y', strtotime($permit->tarikh_tamat)) }}</span></div>
                    <div class="summary-item"><span class="si-label">Lokasi</span><span class="si-value" id="sumLokasi">{{ @$address->street .' '. @$address->district  .' '. @$address->city  .' '. @$address->postcode }}</span></div>
                    @if(!empty($permit->name))
                    <div class="summary-item" id="sumSyarikatRow"><span class="si-label">Syarikat</span><span class="si-value" id="sumSyarikat">{{ @$permit->name }}</span></div>
                    @endif
                    @if(!empty($helper) && $helper > 0)
                    <div class="summary-item" id="sumPembantuRow"><span class="si-label">Bil. Pembantu</span><span class="si-value" id="sumPembantu">{{ @$helper }}</span></div>
                    @endif
                </div>

                <!-- Fee Breakdown -->
                <div class="fee-breakdown mb-2" id="feeBreakdownBox">
                    <div class="fee-breakdown-header"><i class="fas fa-calculator"></i> Anggaran Caj Permit</div>
                    <div id="feeRows">
                        @if($permit->charge_permit > 0)
                        <div class="fee-row">
                            <span class="fee-label">Caj Permit</span>
                            <span class="fee-amount">RM {{ $permit->charge_permit }}</span>
                        </div>
                        @endif
                        @if($permit->charge_khemah > 0)
                        <div class="fee-row">
                            <span class="fee-label">Caj Permit Khemah</span>
                            <span class="fee-amount">RM {{ $permit->charge_khemah }}</span>
                        </div>
                        @endif
                        @if($permit->charge_cagaran > 0)
                        <div class="fee-row">
                            <span class="fee-label">Cagaran (dikembalikan selepas permit tamat)</span>
                            <span class="fee-amount">RM {{ $permit->charge_cagaran }}</span>
                        </div>
                        @endif
                        @if($permit->charge_sticker > 0)
                        <div class="fee-row">
                            <span class="fee-label">Caj Pelekat</span>
                            <span class="fee-amount">RM {{ $permit->charge_sticker }}</span>
                        </div>
                        @endif
                        @if($permit->charge_parking > 0)
                        <div class="fee-row">
                            <span class="fee-label">Sewaan Parking</span>
                            <span class="fee-amount">RM {{ $permit->charge_parking }}</span>
                        </div>
                        @endif
                        @if($permit->charge_assistant > 0)
                        <div class="fee-row">
                            <span class="fee-label">Caj Pembantu</span>
                            <span class="fee-amount">RM {{ $permit->charge_assistant }}</span>
                        </div>
                        @endif
                        @if($permit->charge_visualiklan > 0)
                        <div class="fee-row">
                            <span class="fee-label">Caj Visual Iklan</span>
                            <span class="fee-amount">RM {{ $permit->charge_visualiklan }}</span>
                        </div>
                        @endif
                        @if($permit->charge_processing > 0)
                        <div class="fee-row">
                            <span class="fee-label">Fi Pemprosesan</span>
                            <span class="fee-amount">RM {{ $permit->charge_processing }}</span>
                        </div>
                        @endif
                        <div class="fee-row total">
                            <span class="fee-label">Jumlah Bayaran</span>
                            <span class="fee-amount">RM {{ $permit->total_price }}</span>
                        </div>
                    </div>
                </div>

                <!-- Dokumen dimuat naik -->
                @php $i = 0; @endphp
                @if(count($documents) > 0)
                    <div class="summary-box mb-2" id="uploadedDocsSummary">
                        <div class="summary-title"><i class="fas fa-paperclip"></i> Dokumen Dimuat Naik</div>
                        <div id="uploadedDocsList">
                        @foreach($documents as $document)
                            @php $files = json_decode($document->json_file_path); @endphp
                            @foreach($files as $file)
                                @php $i++; @endphp
                            <div class="summary-item">
                                <span class="si-label">{{ $i }}</span>
                                <a class="si-value" href="{{ asset('storage/' . $file) }}" target="_blank">{{ $document->document_name }}<i class="fas fa-up-right-from-square" style="margin-left:1rem;color:var(--mps-green-light)"></i></a>
                            </div>
                            @endforeach
                        @endforeach
                        </div>
                    </div>
                @endif

                <!-- Final declaration -->
                <div class="akujanji-agree" id="agreeHantar" onclick="toggleAgreeHantar()">
                    <input type="checkbox" id="chkHantar" onclick="toggleAgreeHantar()">
                    <label for="chkHantar" onclick="toggleAgreeHantar()">Saya mengesahkan bahawa semua maklumat yang diberikan adalah <strong>benar, tepat dan lengkap</strong> sebelum permohonan ini dihantar.</label>
                </div>

                <!-- Auto-approve notice -->
                @if($permit_type->approval_type == 'pegawai')
                <div id="pegawaiApproveNotice" class="alert alert-info mt-2">
                    <i class="fas fa-info-circle"></i>
                    <div>Permohonan ini akan disemak oleh pegawai. Sila <b>buat pembayaran RM 20 terlebih dahulu atas fi pemprosesan permohonan</b>. Anda akan dimaklumkan melalui emel dan WhatsApp.</div>
                </div>
                @else
                <div id="autoApproveNotice" class="alert alert-success mt-2">
                    <i class="fas fa-bolt"></i>
                    <div><strong>Permit Auto-Lulus!</strong> Permohonan ini akan diluluskan secara automatik. Anda perlu membuat bayaran untuk mendapatkan permit.</div>
                </div>
                @endif
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step8') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-success btn-lg" id="btnHantar" onclick="hantarPermohonan()" disabled>
                    <i class="fas fa-paper-plane"></i> Hantar Permohonan
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function renderPengesahan() {
        const p = PERMIT_ENGINE.getPermit(state.selectedPermit);
        const d = state.pemohon;
        const pm = state.permit;

        document.getElementById('sumNama').textContent = d.nama || '-';
        document.getElementById('sumIC').textContent = d.no_ic || d.no_passport || '-';
        document.getElementById('sumTelefon').textContent = d.telefon || '-';
        document.getElementById('sumEmail').textContent = d.email || '-';
        document.getElementById('sumJenisPermit').textContent = p ? p.nama : '-';
        document.getElementById('sumTempoh').textContent = pm.tarikh_mula && pm.tarikh_tamat ? `${PERMIT_ENGINE.formatTarikh(pm.tarikh_mula)} — ${PERMIT_ENGINE.formatTarikh(pm.tarikh_tamat)}` : '-';
        document.getElementById('sumLokasi').textContent = state.lokasi.alamat || '-';

        if (state.syarikat.nama_syarikat) {
        document.getElementById('sumSyarikatRow').style.display = 'flex';
        document.getElementById('sumSyarikat').textContent = state.syarikat.nama_syarikat;
        }
        if (pm.bilangan_pembantu > 0) {
        document.getElementById('sumPembantuRow').style.display = 'flex';
        document.getElementById('sumPembantu').textContent = pm.bilangan_pembantu + ' orang';
        }

        // Fee breakdown
        const caj = PERMIT_ENGINE.hitungCaj(state.selectedPermit, pm);
        state.caj = caj;
        if (caj) {
        document.getElementById('feeRows').innerHTML = caj.breakdown.map(r => `
            <div class="fee-row">
            <span class="fee-label">${r.label}</span>
            <span class="fee-amount">${PERMIT_ENGINE.formatRM(r.nilai)}</span>
            </div>
        `).join('') + `
            <div class="fee-row total">
            <span class="fee-label">Jumlah Bayaran</span>
            <span class="fee-amount">${PERMIT_ENGINE.formatRM(caj.jumlah)}</span>
            </div>
        `;
        }

        // Approve notice
        if (p && p.approval_type === 'auto') {
        document.getElementById('autoApproveNotice').style.display = 'flex';
        } else {
        document.getElementById('pegawaiApproveNotice').style.display = 'flex';
        }
    }

    function toggleAgreeHantar() {
        const chk = document.getElementById('chkHantar');
        chk.checked = !chk.checked;
        state.agreeHantar = chk.checked;
        document.getElementById('agreeHantar').classList.toggle('checked', chk.checked);
        document.getElementById('btnHantar').disabled = !chk.checked;
    }
</script>
@endpush
