@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Akujanji</span>
        <span id="stepCounter">1 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:11%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step1/store') }}" method="post">
    @csrf
    <div class="pemohon-card">
        <div id="step1" class="step-panel active">
            <div class="pemohon-card-header">
                <div class="step-number">1</div>
                <h2>Akujanji Permohonan</h2>
                <p>Sila baca dan bersetuju dengan akujanji berikut sebelum meneruskan.</p>
            </div>
            <div class="pemohon-card-body">
                <div id="selectedPermitBadge" class="mb-2">
                    <div style="background:#F0EEFF;border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:10px;margin-bottom:0.5rem;border:1.5px solid #C5BFF7;">
                        <div style="width:36px;height:36px;border-radius:8px;background:#5A4BEA;color:white;font-size:0.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $permit_type->code }}</div>
                        <div>
                            <div style="font-size:0.78rem;color:#9494A8;font-weight:600;">Permit Dipilih</div>
                            <div style="font-size:0.92rem;font-weight:700;color:#2E2E3A">{{ $permit_type->name }}</div>
                        </div>
                        <span class="badge ${p.approval_type === 'auto' ? 'badge-green' : 'badge-blue'}" style="margin-left:auto;">{{ ($permit_type->approval_type === 'auto') ? '⚡ Auto' : '🔍 Pegawai' }}</span>
                    </div>
                </div>
                <div class="akujanji-box">
                    <span class="akujanji-icon">📜</span>
                    <div class="akujanji-title">Akujanji Permohonan Permit Penjaja</div>
                    <div class="akujanji-text">
                    Saya mengesahkan bahawa semua maklumat dan dokumen yang dikemukakan adalah <strong>benar, tepat dan lengkap</strong>. Saya juga bersetuju untuk mematuhi semua syarat, garis panduan dan peraturan yang ditetapkan oleh <strong>Majlis Perbandaran Selayang</strong> bagi permit yang dipohon.<br><br>
                    Saya faham bahawa sebarang maklumat palsu atau dokumen yang tidak sah boleh menyebabkan permohonan ini <strong>ditolak atau dibatalkan</strong> dan saya boleh dikenakan tindakan undang-undang.
                    </div>
                </div>
                <div class="akujanji-box">
                    <div class="akujanji-title">Dokumen - Dokumen Tambahan Yang Diperlukan</div>
                    <div class="akujanji-text">
                        @php $x = 3; @endphp
                        @forelse($permit_documents as $permit_document)
                        {{ $x . '. ' . $permit_document->document_name }}
                        @if($permit_document->is_required)
                        <span style="color: red"> (Perlu)</span>
                        @endif
                        <br>
                        @php $x++; @endphp
                        @empty
                        @endforelse
                    </div>
                </div>
                <div class="akujanji-agree" id="akujanjiAgree" onclick="toggleAkujanji()">
                    <input type="checkbox" id="chkAkujanji" onclick="toggleAkujanji()">
                    <label for="chkAkujanji">Saya faham dan bersetuju dengan akujanji ini.</label>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" id="btnStep1Next" type="submit" disabled>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function toggleAkujanji() {
        const chk = document.getElementById('chkAkujanji');
        chk.checked = !chk.checked;
        document.getElementById('akujanjiAgree').classList.toggle('checked', chk.checked);
        document.getElementById('btnStep1Next').disabled = !chk.checked;
    }
</script>
@endpush
