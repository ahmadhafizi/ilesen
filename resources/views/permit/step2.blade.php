@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Semak Pemohon</span>
        <span id="stepCounter">2 / 9</span>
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
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step2/store') }}" method="post">
    @csrf
    <div class="pemohon-card">
        <div id="step2" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">2</div>
                <h2>Semakan Rekod Pemohon</h2>
                <p>Adakah anda pernah membuat permohonan di iLesen MPS sebelum ini?</p>
            </div>
            <div class="pemohon-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:1.25rem;">
                    <div class="permit-type-card card-square" id="btnYaPernah" onclick="setPernah(true)">
                        <span class="permit-icon">✅</span>
                        <div class="permit-name">Ya, Pernah</div>
                        <div class="permit-fee-hint">Cari rekod sedia ada</div>
                    </div>
                    <div class="permit-type-card card-square" id="btnTidakPernah" onclick="setPernah(false)">
                    <span class="permit-icon">🆕</span>
                        <div class="permit-name">Belum Pernah</div>
                        <div class="permit-fee-hint">Pemohon baharu</div>
                    </div>
                </div>

                <!-- Jika Pernah -->
                <div id="seksyenPernah" style="display:none">
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-info-circle"></i>
                        <span>Masukkan nombor IC atau passport anda untuk mendapatkan semula maklumat pemohon.</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. IC / Passport <span class="required">*</span></label>
                        <input type="text" id="inputCarianIC" class="form-control" placeholder="Contoh: 850312145678">
                    </div>
                    <button class="btn btn-primary btn-block" type="button" onclick="cariPemohon()">
                        <i class="fas fa-search"></i> Cari Rekod
                    </button>
                    <div id="hasilCarian" style="margin-top:0.75rem;"></div>
                </div>

                <!-- Jika Belum Pernah -->
                <div id="seksyenBaharu" style="display:none">
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-info-circle"></i>
                        <span id="msgJenisDoc">Sila muat naik IC anda untuk pengisian maklumat automatik.</span>
                    </div>
                    <div id="ocrUploadArea">
                        <div class="ocr-upload-btn" onclick="document.getElementById('fileIC').click()">
                            <i class="fas fa-id-card"></i>
                            <span class="upload-label" id="uploadLabel">Muat Naik / Ambil Gambar IC</span>
                            <span class="upload-sub">JPG, PNG — Maks 5MB</span>
                        </div>
                        <input type="file" id="fileIC" name="fileIC" accept="image/*" capture="environment" style="display:none" onchange="prosesOCR(this)">
                    </div>
                    <div id="ocrProcessing" style="display:none">
                        <div class="ocr-processing">
                            <div class="ocr-spinner"></div>
                            <div class="ocr-text">Sedang memproses dokumen dengan AI...</div>
                        </div>
                    </div>
                    <div id="ocrResult" style="display:none">
                        <div class="ocr-success">
                            <i class="fas fa-check-circle"></i>
                            <span>Maklumat berjaya diekstrak! Sila semak dan kemaskini jika perlu.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step1') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" id="btnStep2Next" type="submit" disabled>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function setPernah(val) {
        document.getElementById('btnYaPernah').classList.toggle('selected', val);
        document.getElementById('btnTidakPernah').classList.toggle('selected', !val);
        document.getElementById('seksyenPernah').style.display = val ? 'block' : 'none';
        document.getElementById('seksyenBaharu').style.display = val ? 'none' : 'block';
    }

    async function cariPemohon() {
        const ic = document.getElementById('inputCarianIC').value.trim();
        if (!ic) { TOAST.warning('Sila masukkan No. IC / Passport.'); return; }
        LOADING.show('Mencari rekod pemohon...');
        try {
            const data1 = await $.ajax({
                url: "{{ url('permit/permohonan/' . $ref_no . '/existingIC') }}",
                type: 'POST',
                data: {
                    ic: ic
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            });
            LOADING.hide();
            if (data1.status == 'success') {
                document.getElementById('hasilCarian').innerHTML = `<div class="ocr-success"><i class="fas fa-check-circle"></i><span>Rekod ditemui: <strong>${data1.name}</strong></span></div>`;
                document.getElementById('btnStep2Next').disabled = false;
            } else {
                document.getElementById('hasilCarian').innerHTML = `<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i><span>Rekod tidak ditemui. Sila pilih "Belum Pernah" dan muat naik IC/Pasport anda.</span></div>`;
            }
        } catch(e) {
            LOADING.hide();
            TOAST.error('Ralat sistem', 'Sila cuba lagi.');
        }
    }

    async function prosesOCR(input) {
        document.getElementById('ocrUploadArea').style.display = 'none';
        document.getElementById('ocrProcessing').style.display = 'block';
        try {
            var formData = new FormData();
            formData.append('fileIC', $('#fileIC')[0].files[0]);
            const data = await $.ajax({
                url: "{{ url('permit/permohonan/' . $ref_no . '/processIC') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            });
            if (data.status == 'success') {
                document.getElementById('ocrProcessing').style.display = 'none';
                document.getElementById('ocrResult').style.display = 'block';
                document.getElementById('btnStep2Next').disabled = false;
                TOAST.success('Pemeriksaan Berjaya!');
            } else {
                document.getElementById('ocrProcessing').style.display = 'none';
                document.getElementById('ocrUploadArea').style.display = 'block';
                TOAST.error('Pemeriksaan gagal, sila cuba lagi.');
            }
        } catch(e) {
            console.log(e);
            document.getElementById('ocrProcessing').style.display = 'none';
            document.getElementById('ocrUploadArea').style.display = 'block';
            TOAST.error('Pemeriksaan gagal sila cuba lagi.');
        }
    }
</script>
@endpush
