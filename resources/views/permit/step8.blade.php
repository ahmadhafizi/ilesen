@extends('layouts.permit')

@push('styles')
@endpush

@section('content')
<div class="step-progress-wrap" id="stepProgressWrap">
    <div class="step-label">
        <span id="stepLabelText">Muat Naik</span>
        <span id="stepCounter">8 / 9</span>
    </div>
    <div class="progress-bar-outer">
        <div class="progress-bar-inner" id="progressBar" style="width:88%"></div>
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
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
    </div>
</div>
<form class="pemohon-card-area" action="{{ url('permit/permohonan/' . $ref_no . '/step8/store') }}" method="post" id="myForm" enctype="multipart/form-data">
    @csrf
    <div class="pemohon-card">
        <div id="step8" class="step-panel">
            <div class="pemohon-card-header">
                <div class="step-number">8</div>
                <h2>Muat Naik Dokumen</h2>
                <p id="step8Desc">Muat naik dokumen yang diperlukan untuk permohonan ini.</p>
            </div>
            <div class="pemohon-card-body">
                @if(count($permit_documents) > 0)
                <div id="uploadDocList">
                    @foreach($permit_documents as $permit_document)
                        @if(!empty($permit_document->trigger_field))
                            @if($permit_document->trigger_field == 'atas_parking' && $permit->atas_parking)
                            <div class="form-group" style="margin-bottom:1.25rem;">
                                <label class="form-label">{{ $permit_document->document_name }}  <span class="required">{{ ($permit_document->is_required) ? '*' : '' }}</span> <small style="color:#aaa">{{ $permit_document->notes }}</small></label>
                                <div class="upload-zone" onclick="document.getElementById('upload_{{ $permit_document->document_code }}').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div class="upload-text">Klik untuk muat naik atau ambil gambar (max 5 kali)</div>
                                    <div class="upload-hint">JPG, PNG, PDF — Maks 5MB</div>
                                </div>
                                <input type="file" id="upload_{{ $permit_document->document_code }}" name="upload[{{ $permit_document->document_code }}][file][]" accept="image/*,application/pdf"
                                    multiple style="display:none" onchange="previewUpload(this,'{{ $permit_document->document_code }}')" {{ ($permit_document->is_required) ? 'required' : '' }}>
                                <div id="preview_{{ $permit_document->document_code }}" style="display:none" class="upload-preview">
                                    <div class="file-name w-100" id="fname_{{ $permit_document->document_code }}"></div>
                                    <div class="text-end mt-0">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="buangUpload('{{ $permit_document->document_code }}')">
                                            Buang Semua
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Masukkan No Parking Tapak Jualan <span class="required">*</span></label>
                                <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][No. Parking]" placeholder="A-01-12, A-01-13, A-01-14" required>
                            </div>
                            @endif

                            @if($permit_document->trigger_field == 'ada_makanan_minuman' && $permit->ada_makanan_minuman)
                            <div class="form-group" style="margin-bottom:1.25rem;">
                                <label class="form-label">{{ $permit_document->document_name }}  <span class="required">{{ ($permit_document->is_required) ? '*' : '' }}</span> <small style="color:#aaa">{{ $permit_document->notes }}</small></label>
                                <div class="upload-zone" onclick="document.getElementById('upload_{{ $permit_document->document_code }}').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div class="upload-text">Klik untuk muat naik atau ambil gambar (max 5 kali)</div>
                                    <div class="upload-hint">JPG, PNG, PDF — Maks 5MB</div>
                                </div>
                                <input type="file" id="upload_{{ $permit_document->document_code }}" name="upload[{{ $permit_document->document_code }}][file][]" accept="image/*,application/pdf"
                                    multiple style="display:none" onchange="previewUpload(this,'{{ $permit_document->document_code }}')" {{ ($permit_document->is_required) ? 'required' : '' }}>
                                <div id="preview_{{ $permit_document->document_code }}" style="display:none" class="upload-preview">
                                    <div class="file-name w-100" id="fname_{{ $permit_document->document_code }}"></div>
                                    <div class="text-end mt-0">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="buangUpload('{{ $permit_document->document_code }}')">
                                            Buang Semua
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($permit_document->trigger_field == 'ada_permit_khemah' && $permit->ada_permit_khemah)
                            <div class="form-group" style="margin-bottom:1.25rem;">
                                <label class="form-label">{{ $permit_document->document_name }}  <span class="required">{{ ($permit_document->is_required) ? '*' : '' }}</span> <small style="color:#aaa">{{ $permit_document->notes }}</small></label>
                                <div class="upload-zone" onclick="document.getElementById('upload_{{ $permit_document->document_code }}').click()">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <div class="upload-text">Klik untuk muat naik atau ambil gambar (max 5 kali)</div>
                                    <div class="upload-hint">JPG, PNG, PDF — Maks 5MB</div>
                                </div>
                                <input type="file" id="upload_{{ $permit_document->document_code }}" name="upload[{{ $permit_document->document_code }}][file][]" accept="image/*,application/pdf"
                                    multiple style="display:none" onchange="previewUpload(this,'{{ $permit_document->document_code }}')" {{ ($permit_document->is_required) ? 'required' : '' }}>
                                <div id="preview_{{ $permit_document->document_code }}" style="display:none" class="upload-preview">
                                    <div class="file-name w-100" id="fname_{{ $permit_document->document_code }}"></div>
                                    <div class="text-end mt-0">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="buangUpload('{{ $permit_document->document_code }}')">
                                            Buang Semua
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">No Akaun Bank <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][No Akaun Bank]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Pemegang <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][Nama Pemegang]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Bank <span class="required">*</span></label>
                                    <select class="form-control" name="upload[{{ $permit_document->document_code }}][info][Nama Bank]" required>
                                        <option value="">-- Pilih Bank --</option>
                                        @foreach(\App\Services\MpsPermit::BANK_NAMES as $bank_name)
                                        <option value="{{ $bank_name }}">{{ $bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Cawangan Bank <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][Cawangan Bank]" placeholder="" required>
                                </div>
                            </div>
                            @endif
                        @else
                        <div class="form-group" style="margin-bottom:1.25rem;">
                            <label class="form-label">{{ $permit_document->document_name }} <span class="required">{{ ($permit_document->is_required) ? '*' : '' }}</span> <small style="color:#aaa">{{ $permit_document->notes }}</small></label>
                            <div class="upload-zone" onclick="document.getElementById('upload_{{ $permit_document->document_code }}').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div class="upload-text">Klik untuk muat naik atau ambil gambar (max 5 kali)</div>
                                <div class="upload-hint">JPG, PNG, PDF — Maks 5MB</div>
                            </div>
                            <input type="file" id="upload_{{ $permit_document->document_code }}" name="upload[{{ $permit_document->document_code }}][file][]" accept="image/*,application/pdf"
                                multiple style="display:none" onchange="previewUpload(this,'{{ $permit_document->document_code }}')" {{ ($permit_document->is_required) ? 'required' : '' }}>
                            <div id="preview_{{ $permit_document->document_code }}" style="display:none" class="upload-preview">
                                <div class="file-name w-100" id="fname_{{ $permit_document->document_code }}"></div>
                                <div class="text-end mt-0">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="buangUpload('{{ $permit_document->document_code }}')">
                                        Buang Semua
                                    </button>
                                </div>
                            </div>
                        </div>
                            @if($permit_document->document_code == 'SPB')
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">No Akaun Bank <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][No Akaun Bank]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Pemegang <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][Nama Pemegang]" placeholder="" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Nama Bank <span class="required">*</span></label>
                                    <select class="form-control" name="upload[{{ $permit_document->document_code }}][info][Nama Bank]" required>
                                        <option value="">-- Pilih Bank --</option>
                                        @foreach(\App\Services\MpsPermit::BANK_NAMES as $bank_name)
                                        <option value="{{ $bank_name }}">{{ $bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Cawangan Bank <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="upload[{{ $permit_document->document_code }}][info][Cawangan Bank]" placeholder="" required>
                                </div>
                            </div>
                            @endif
                        @endif
                    @endforeach
                </div>
                @else
                <div id="noDocMsg">
                    <div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <h4>Tiada Dokumen Diperlukan</h4>
                        <p>Permit ini tidak memerlukan sebarang dokumen muat naik. Sila teruskan ke langkah seterusnya.</p>
                    </div>
                </div>
                @endif
            </div>
            <div class="pemohon-card-footer">
                <a class="btn btn-secondary" href="{{ url('permit/permohonan/' . $ref_no . '/step7') }}"><i class="fas fa-chevron-left"></i> Kembali</a>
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
const uploadFiles = {};

function previewUpload(input,id){
    if(!uploadFiles[id]){
        uploadFiles[id]=new DataTransfer();
    }

    const dt=uploadFiles[id];

    Array.from(input.files).forEach(file=>{

        if(file.size>5*1024*1024){
            TOAST.error('Setiap fail mestilah kurang daripada 5MB');
            return;
        }

        const exists=Array.from(dt.files).some(f=>
            f.name===file.name &&
            f.size===file.size &&
            f.lastModified===file.lastModified
        );

        if(exists){
            return;
        }

        if(dt.files.length>=5){
            TOAST.error('Maksimum 5 fail dibenarkan');
            return;
        }

        dt.items.add(file);
    });

    input.files=dt.files;

    renderFiles(id);

    TOAST.success('Dokumen dimuat naik',dt.files.length+' fail dipilih');
}

function renderFiles(id){

    const preview=document.getElementById('preview_'+id);
    const fname=document.getElementById('fname_'+id);

    fname.innerHTML='';

    if(!uploadFiles[id] || uploadFiles[id].files.length===0){
        preview.style.display='none';
        return;
    }

    Array.from(uploadFiles[id].files).forEach((file,index)=>{

        fname.innerHTML+=`
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
            <span>${index+1}. ${file.name}</span>
            <i class="fas fa-times text-danger"
                style="cursor:pointer"
                onclick="removeFile('${id}',${index})"></i>
        </div>
        `;

    });

    preview.style.display='flex';
}

function removeFile(id,index){

    const oldDt=uploadFiles[id];
    const newDt=new DataTransfer();

    Array.from(oldDt.files).forEach((file,i)=>{
        if(i!==index){
            newDt.items.add(file);
        }
    });

    uploadFiles[id]=newDt;

    document.getElementById('upload_'+id).files=newDt.files;

    renderFiles(id);
}

function buangUpload(id){

    uploadFiles[id]=new DataTransfer();

    document.getElementById('upload_'+id).files=uploadFiles[id].files;
    document.getElementById('upload_'+id).value='';

    renderFiles(id);
}
</script>
@endpush
