@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Maklumat Pemohon</span>
        <span id="stepCounter">3 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:22%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step3/store') }}" method="post" id="myForm">
    @csrf
    <div class="pemohon-card">
        <div id="step3" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">3</div>
                <h2>Maklumat Pemohon</h2>
                <p>Sila semak dan kemaskini maklumat anda jika perlu.</p>
            </div>
            <div class="pemohon-card-body">
                <div class="form-group">
                    <label class="form-label">Nama Penuh <span class="required">*</span></label>
                    <input type="text" id="fNama" name="fNama" class="form-control" placeholder="Nama penuh seperti dalam IC/Pasport" value="{{ @$file_ic->name }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">No. IC / Passport <span class="required">*</span></label>
                        <input type="text" id="fNoIC" name="fNoIC" class="form-control" placeholder="850312145678" value="{{ @$file_ic->ic_no }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Warganegara <span class="required">*</span></label>
                        <select id="fWarganegara" name="fWarganegara" class="form-control">
                            <option value="Malaysia">Malaysia</option>
                            <option value="Bukan Warganegara">Bukan Warganegara</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">No. Telefon WhatsApp <span class="required">* (Untuk  Notifikasi)</span></label>
                        <input type="tel" id="fTelefon" name="fTelefon" class="form-control" value="{{ substr(@$hawker->phone, 2) }}" placeholder="0112345678" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Emel <span class="required">*</span></label>
                        <input type="email" id="fEmail" name="fEmail" class="form-control" value="{{ @$hawker->email }}" placeholder="emel@contoh.com">
                    </div>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step2') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" type="button" onclick="simpanMaklumatPemohon()">
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function simpanMaklumatPemohon() {
        const nama = document.getElementById('fNama').value.trim();
        const noIC = document.getElementById('fNoIC').value.trim();
        const telefon = document.getElementById('fTelefon').value.trim();
        const email = document.getElementById('fEmail').value.trim();
        if (!nama || !noIC || !telefon || !email) {
            TOAST.error('Sila lengkapkan semua maklumat yang diperlukan.'); return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            TOAST.error('Format emel tidak sah.'); return;
        }
        document.getElementById("myForm").submit();
    }
</script>
@endpush
