@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">SSM</span>
        <span id="stepCounter">6 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:66%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step6/store') }}" method="post" id="myForm">
    @csrf
    <div class="pemohon-card">
        <div id="step6" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">6</div>
                <h2>Maklumat Syarikat / SSM</h2>
                <p>Adakah syarikat ini pernah mendaftar di iLesen MPS sebelum ini?</p>
            </div>
            <div class="pemohon-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem;margin-bottom:1.25rem;">
                    <div class="permit-type-card card-square" id="btnSSMYa" onclick="setSSMPernah(true)">
                        <span class="permit-icon">✅</span>
                        <div class="permit-name">Ya, Pernah</div>
                        <div class="permit-fee-hint">Cari rekod SSM sedia ada</div>
                    </div>
                    <div class="permit-type-card card-square" id="btnSSMTidak" onclick="setSSMPernah(false)">
                        <span class="permit-icon">🆕</span>
                        <div class="permit-name">Belum Pernah</div>
                        <div class="permit-fee-hint">Daftar syarikat baharu</div>
                    </div>
                </div>

                <div id="seksyenSSMPernah" style="display:none">
                    <div class="form-group">
                        <label class="form-label">No. SSM <span class="required">*</span></label>
                        <input type="text" id="inputSSMCari" class="form-control" placeholder="Contoh: 002345678-A">
                    </div>
                    <button class="btn btn-primary btn-block" type="button" onclick="cariSSM()">
                        <i class="fas fa-search"></i> Cari Rekod Syarikat
                    </button>
                    <div id="hasilSSM" style="margin-top:0.75rem;"></div>
                </div>

                <div id="seksyenSSMBaharu" style="display:none">
                    <div class="alert alert-info mb-2">
                        <i class="fas fa-info-circle"></i>
                        <span>Sila muat naik dokumen SSM untuk pengisian maklumat syarikat secara automatik.</span>
                    </div>
                    <div id="ocrUploadArea">
                        <div class="ocr-upload-btn" onclick="document.getElementById('fileSSM').click()">
                            <i class="fas fa-file-alt"></i>
                            <span class="upload-label" id="uploadLabel">Muat Naik Dokumen SSM</span>
                            <span class="upload-sub">JPG, PNG, PDF — Maks 5MB</span>
                        </div>
                        <input type="file" id="fileSSM" name="fileSSM" accept="image/*,application/pdf" style="display:none" onchange="prosesOCR(this)">
                    </div>
                    <div id="ocrProcessing" style="display:none">
                        <div class="ocr-processing mt-2">
                            <div class="ocr-spinner"></div>
                            <div class="ocr-text">Sedang memproses SSM dengan AI...</div>
                        </div>
                    </div>
                    <div id="ocrResult" style="display:none">
                        <div class="ocr-success mt-2">
                            <i class="fas fa-check-circle"></i>
                            <span>Maklumat SSM berjaya diekstrak! Sila semak dan kemaskini jika perlu.</span>
                        </div>
                    </div>
                </div>

                <!-- SSM Details Form -->
                <div id="ssmDetailsForm" style="display:none;margin-top:1rem;">
                    <hr class="section-divider">
                    <h4 style="font-size:0.92rem;color:#2E2E3A;margin-bottom:0.75rem;"><i class="fas fa-building" style="color:#5A4BEA;"></i> Maklumat Syarikat</h4>
                    <div class="form-group">
                        <label class="form-label">Nama Syarikat / Perniagaan <span class="required">*</span></label>
                        <input type="text" id="fNamaSyarikat" name="fNamaSyarikat" class="form-control" placeholder="Nama perniagaan" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. Pendaftaran SSM <span class="required">*</span></label>
                        <input type="text" id="fNoSSM" name="fNoSSM" class="form-control" placeholder="002345678-A" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis Perniagaan</label>
                        <select id="fJenisPerniagaan" name="fJenisPerniagaan" class="form-control" required>
                            <option>Perniagaan Milikan Tunggal</option>
                            <option>Perkongsian</option>
                            <option>Syarikat Sendirian Berhad</option>
                            <option>Syarikat Berhad</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Syarikat</label>
                        <textarea id="fAlamatSyarikat" name="fAlamatSyarikat" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step5') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                <button class="btn btn-primary" id="btnStep6Next" type="button" onclick="simpanSSM()" disabled>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function setSSMPernah(val) {
        document.getElementById('btnSSMYa').classList.toggle('selected', val);
        document.getElementById('btnSSMTidak').classList.toggle('selected', !val);
        document.getElementById('seksyenSSMPernah').style.display = val ? 'block' : 'none';
        document.getElementById('seksyenSSMBaharu').style.display = val ? 'none' : 'block';
    }

    async function cariSSM() {
        const ssm_no = document.getElementById('inputSSMCari').value.trim();
        if (!ssm_no) { TOAST.warning('Sila masukkan No. SSM.'); return; }
        LOADING.show('Mencari rekod syarikat...');
        try {
            const data1 = await $.ajax({
                url: "{{ url('permit/permohonan/' . $ref_no . '/existingSSM') }}",
                type: 'POST',
                data: {
                    ssm_no: ssm_no
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
            });
            LOADING.hide();
            if (data1.status == 'success') {
                document.getElementById('hasilSSM').innerHTML = `<div class="ocr-success"><i class="fas fa-check-circle"></i><span>Rekod ditemui: <strong>${data1.nama_syarikat}</strong></span></div>`;
                isiSSMForm({ ...data1 });
                document.getElementById('btnStep6Next').disabled = false;
            } else {
                document.getElementById('hasilSSM').innerHTML = `<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i><span>Rekod tidak ditemui. Sila pilih "Belum Pernah" dan muat naik SSM anda.</span></div>`;
            }
        } catch(e) {
            LOADING.hide(); TOAST.error('Ralat sistem');
        }
    }

    async function prosesOCR(input) {
        // if (!input.files[0]) return;
        document.getElementById('ocrUploadArea').style.display = 'none';
        document.getElementById('ocrProcessing').style.display = 'block';
        try {
            var formData = new FormData();
            formData.append('fileSSM', $('#fileSSM')[0].files[0]);
            const data = await $.ajax({
                url: "{{ url('permit/permohonan/' . $ref_no . '/processSSM') }}",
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
                isiSSMForm(data);
                document.getElementById('btnStep6Next').disabled = false;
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

    function isiSSMForm(data) {
        document.getElementById('ssmDetailsForm').style.display = 'block';
        document.getElementById('fNamaSyarikat').value = data.nama_syarikat || '';
        document.getElementById('fNoSSM').value = data.no_ssm || '';
        // document.getElementById('fAlamatSyarikat').value = data.alamat_syarikat || '';
        if (data.jenis_perniagaan) document.getElementById('fJenisPerniagaan').value = data.jenis_perniagaan;
    }

    function simpanSSM() {
        const nama = document.getElementById('fNamaSyarikat')?.value.trim();
        const noSSM = document.getElementById('fNoSSM')?.value.trim();
        if (!nama || !noSSM) { TOAST.error('Sila lengkapkan maklumat syarikat.'); return; }

        document.getElementById("myForm").submit();
    }
</script>
@endpush
