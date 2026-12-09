@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<form class="row mb-3" action="{{ @$action }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">
                <h5 class="fw-bold text-primary">BAHAGIAN B: RISIKO</h5>
                @php
                if ($compliance_no == 1) {
                    $title = 'RISIKO KESIHATAN AWAM';
                } elseif ($compliance_no == 2) {
                    $title = 'RISIKO KEBAKARAN';
                } elseif ($compliance_no == 3) {
                    $title = 'RISIKO KESELAMATAN PREMIS';
                } elseif ($compliance_no == 4) {
                    $title = 'RISIKO PEMATUHAN LESEN';
                } else {
                    $title = 'RISIKO OPERASI DAN SEJARAH';
                }
                @endphp
                <h6 class="fw-bold text-primary">BAHAGIAN B{{ $compliance_no }}: {{ $title }}</h6>
                <hr>
                @php $i = 1; $x = 1; @endphp
                @foreach($compliance_risk as $section => $risks)
                <h6 class="fw-bold text-primary">B{{ $compliance_no }}.{{ $i }}. {{ $section }}</h6>
                    @foreach($risks as $risk)
                    <div class="form-check">
                        <input class="form-check-input mb-3" type="checkbox" id="{{ $x }}" name="risk[]" value="{{ $risk->id }}" {{ (!empty($risk_array) && in_array($risk->id, $risk_array)) ? 'checked' : '' }}>
                        <label class="form-check-label" for="{{ $x }}">{{ $risk->risk }}</label>
                    </div>
                    @php $x++; @endphp
                    @endforeach
                @php $i++; @endphp
                @endforeach
                <hr>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Catatan {{ $title }}</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="risk_remark" rows="5">{{ @$remark }}</textarea>
                    </div>
                </div>
                <hr>
                <div id="ocrUploadArea">
                    <div class="ocr-upload-btn" onclick="document.getElementById('capture').click()">
                        <i class="fas fa-id-card"></i>
                        <span class="upload-label" id="uploadLabel">Tangkap Gambar</span>
                        <span class="upload-sub">JPG, PNG — Maks 5MB</span>
                    </div>
                    <input type="file" id="capture" accept="image/*" capture="environment" style="display:none">
                </div>
                <hr>
                <h5 class="fw-bold">Senarai Gambar <small class="text-muted">(Maksimum 10 gambar)</small></h5>
                <div id="image-list" class="row"></div>
                <div class="row">
                    @if(!empty($compliance_image))
                        @php $file_images = json_decode($compliance_image->file_path_array); @endphp
                        @foreach($file_images as $file_image)
                        <div class="col-6 col-md-4 mb-3">
                            <div class="card">
                                <img class="img-fluid" style="width:100%; object-fit:contain;" src="{{ asset('storage/' . $file_image) }}">
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <a href="{{ @$back }}" class="btn btn-outline-primary mb-3">
                                <i class="fa fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" id="btn-submit" type="submit">
                                Seterusnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const captureInput = document.getElementById('capture');
    const imageList = document.getElementById('image-list');
    let images = [];
    const MAX_IMAGES = 10;
    const MAX_FILE_SIZE = 5 * 1024 * 1024;

    captureInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        if (images.length >= MAX_IMAGES) {
            Swal.fire({ icon: 'warning', text: 'Maksimum 10 gambar sahaja.' });
            this.value = '';
            return;
        }
        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            Swal.fire({ icon: 'error', text: 'Hanya gambar JPG dan PNG dibenarkan.' });
            this.value = '';
            return;
        }
        if (file.size > MAX_FILE_SIZE) {
            Swal.fire({ icon: 'error', text: 'Saiz gambar mestilah tidak melebihi 5MB.' });
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (event) {
            const img = new Image();
            img.onload = function () {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const scale = Math.min(1, 1600 / Math.max(img.width, img.height));
                canvas.width = Math.round(img.width * scale);
                canvas.height = Math.round(img.height * scale);
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                const timestamp = new Date().toLocaleString('en-GB', {
                    timeZone: 'Asia/Kuala_Lumpur',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });
                const fontSize = Math.max(12, Math.round(canvas.width * 0.025));
                const padding = Math.max(10, Math.round(canvas.width * 0.015));
                ctx.font = `bold ${fontSize}px Arial`;
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                const textWidth = ctx.measureText(timestamp).width;
                const boxWidth = Math.min(canvas.width, textWidth + padding * 2);
                const boxHeight = fontSize + padding * 2;
                const boxX = canvas.width - boxWidth;
                // const boxY = Math.max(0, canvas.height - boxHeight);
                const boxY = 0;
                ctx.fillStyle = 'rgba(0, 0, 0, 0.65)';
                ctx.fillRect(boxX, boxY, boxWidth, boxHeight);
                ctx.fillStyle = '#ffffff';
                ctx.fillText(timestamp, canvas.width - padding, boxY + boxHeight / 2);
                images.push(canvas.toDataURL('image/jpeg', 0.85));
                renderImages();
                Swal.fire({
                    icon: 'success',
                    text: 'Gambar berjaya ditambah.',
                    timer: 1200,
                    showConfirmButton: false
                });
            };
            img.onerror = function () {
                Swal.fire({ icon: 'error', text: 'Gambar tidak dapat diproses.' });
            };
            img.src = event.target.result;
        };
        reader.onerror = function () {
            Swal.fire({ icon: 'error', text: 'Gambar tidak dapat dibaca.' });
        };
        reader.readAsDataURL(file);
        this.value = '';
    });

    function renderImages() {
        imageList.innerHTML = '';
        images.forEach((img, index) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 mb-3';
            col.innerHTML = `
                <div class="card h-100">
                    <img src="${img}" class="img-fluid" style="width:100%; height:200px; object-fit:contain;">
                    <div class="card-body p-2 text-center">
                        <button type="button" class="btn btn-danger text-white btn-sm" onclick="removeImage(${index})">
                            <i class="fas fa-trash me-1"></i> Padam
                        </button>
                    </div>
                </div>`;
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'compliance_images[]';
            hiddenInput.value = img;
            col.appendChild(hiddenInput);
            imageList.appendChild(col);
        });
    }

    function removeImage(index) {
        images.splice(index, 1);
        renderImages();
    }
</script>
@endpush
