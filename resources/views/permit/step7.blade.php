@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Dok. Simpan</span>
        <span id="stepCounter">7 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:77%"></div>
    </div>
    <div class="step-dots" id="stepDots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step7/store') }}" method="post" id="myForm">
    @csrf
    <div class="pemohon-card">
        <div id="step7" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">7</div>
                <h2>Dokumen untuk Disimpan</h2>
                <p>Dokumen ini TIDAK perlu dimuat naik, tetapi wajib disediakan semasa pemeriksaan MPS.</p>
            </div>
            <div class="pemohon-card-body">
                <div class="alert alert-warning mb-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>Dokumen / maklumat berikut tidak perlu dimuat naik ke dalam sistem, tetapi <strong>wajib disediakan dan disimpan di lokasi perniagaan</strong> untuk semakan Pegawai Pemantauan MPS semasa pemeriksaan tapak.</div>
                </div>

                <!-- Senarai dokumen simpan -->
                <div id="dokumenSimpanList">
                    @if(count($permit_documents) > 0)
                        @foreach($permit_documents as $permit_document)
                            @if(!empty($permit_document->trigger_field))

                                @if($permit_document->trigger_field == 'ada_makanan_minuman' && $permit->ada_makanan_minuman)
                                <div class="doc-checklist-item" style="pointer-events:none;opacity:0.85;">
                                    <i class="fas fa-file-check" style="color:var(--mps-blue);font-size:1.1rem;flex-shrink:0;margin-top:2px;"></i>
                                    <div class="doc-info">
                                        <div class="doc-name">{{ $permit_document->document_name }} <small style="color:#aaa">{{ $permit_document->notes }}</small></div>
                                    </div>
                                </div>
                                @endif

                                @if($permit_document->trigger_field == 'ada_gunting_rambut' && $permit->ada_gunting_rambut)
                                <div class="doc-checklist-item" style="pointer-events:none;opacity:0.85;">
                                    <i class="fas fa-file-check" style="color:var(--mps-blue);font-size:1.1rem;flex-shrink:0;margin-top:2px;"></i>
                                    <div class="doc-info">
                                        <div class="doc-name">{{ $permit_document->document_name }} <small style="color:#aaa">{{ $permit_document->notes }}</small></div>
                                    </div>
                                </div>
                                @endif

                                @if($permit_document->trigger_field == 'dalam_bangunan' && $permit->dalam_bangunan)
                                <div class="doc-checklist-item" style="pointer-events:none;opacity:0.85;">
                                    <i class="fas fa-file-check" style="color:var(--mps-blue);font-size:1.1rem;flex-shrink:0;margin-top:2px;"></i>
                                    <div class="doc-info">
                                        <div class="doc-name">{{ $permit_document->document_name }} <small style="color:#aaa">{{ $permit_document->notes }}</small></div>
                                    </div>
                                </div>
                                @endif

                            @else
                            <div class="doc-checklist-item" style="pointer-events:none;opacity:0.85;">
                                <i class="fas fa-file-check" style="color:var(--mps-blue);font-size:1.1rem;flex-shrink:0;margin-top:2px;"></i>
                                <div class="doc-info">
                                    <div class="doc-name">{{ $permit_document->document_name }} <small style="color:#aaa">{{ $permit_document->notes }}</small></div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i><span>Tiada dokumen khas diperlukan untuk disimpan bagi permit ini.</span>
                    </div>
                    @endif
                </div>

                <!-- Agreement checkbox -->
                <div class="akujanji-agree" id="agreeDocSimpan" onclick="toggleAgreeDocSimpan()">
                    <input type="checkbox" id="chkDocSimpan" onclick="toggleAgreeDocSimpan()">
                    <label for="chkDocSimpan" onclick="toggleAgreeDocSimpan()">Saya faham dan bersetuju untuk menyediakan dokumen / maklumat ini semasa pemeriksaan MPS dijalankan.</label>
                </div>
            </div>
            <div class="pemohon-card-footer">
                @if($permit_type->is_ssm)
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step6') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                @else
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step5') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
                @endif
                <button class="btn btn-primary" id="btnStep7Next" type="submit" disabled>
                    Seterusnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function toggleAgreeDocSimpan() {
        const chk = document.getElementById('chkDocSimpan');
        chk.checked = !chk.checked;
        state.agreeDocSimpan = chk.checked;
        document.getElementById('agreeDocSimpan').classList.toggle('checked', chk.checked);
        document.getElementById('btnStep7Next').disabled = !chk.checked;
    }
</script>
@endpush
