@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<form class="row mb-3" action="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/index/store' }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">

                <h5 class="fw-bold text-primary">MAKLUMAT AUDIT PEMATUHAN PERATURAN LESEN</h5>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Nama Pegawai MPS</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" value="{{ $user_officer->name }}" disabled>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Pegawai Bersama:</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="other_officer" rows="5">{{ @$compliance->other_officer }}</textarea>
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold text-primary">MAKLUMAT PEMILIK PERNIAGAAN</h6>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Nama:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="requestor_name" name="requestor_name" value="{{ @$requestor->name }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">IC Number:</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="requestor_ic_no" name="requestor_ic_no" value="{{ @$requestor->ic_no }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Phone Pemilik</label>
                    <div class="col-sm-9">
                        <div class="input-group">
                            <span class="input-group-text">60</span>
                            <input type="text" class="form-control" id="requestor_phone" name="requestor_phone" value="{{ substr(@$requestor->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Emel:</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="requestor_email" name="requestor_email" value="{{ @$requestor->email }}">
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Fail IC:</label>
                    <div class="col-sm-9">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" onclick="window.open('{{ asset('storage/' . ($file_ic->file_path ?? '')) }}', '_blank');">Lihat IC</button>
                    </div>
                </div>

                <hr>

                <h6 class="fw-bold text-primary">MAKLUMAT SYARIKAT</h6>
                <p><b>Nama Syarikat:</b> {{ @$application->name }}</p>
                <p><b>SSM No:</b> {{ @$application->ssm_no }}</p>
                <p><b>Alamat:</b> {{ @$business_address->unit . ', ' . @$business_address->street . ', ' . @$business_address->district . ', ' . @$business_address->city . ', ' . @$business_address->postcode  }}</p>
                <p><b>Zon/Kawasan:</b> {{ @$business_address->zone }} / {{ @$business_address->location }}</p>

                @if(!empty($application->open_time))
                <p><b>Waktu perniagaan:</b> {{ @$application->open_time }} - {{ @$application->close_time }}</p>
                @endif

                @if(!empty($file_ssm))
                    <p><b>Fail SSM:</b>
                    @php $file_ssms = json_decode($file_ssm->file_path_array); $x = 1; @endphp
                    @foreach($file_ssms as $ssm)
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" onclick="window.open('{{ asset('storage/' . $ssm) }}', '_blank');">Lihat <span class="badge bg-info">{{ $x }}</span></button>
                    @php $x++; @endphp
                    @endforeach
                    </p>
                @endif

                <hr>

                <h6 class="fw-bold text-primary">MAKLUMAT LESEN SEMENTARA</h6>
                <table class="table table-striped table-borderless">
                    <tr>
                        <th>Aktiviti</th>
                        <th>Harga (RM)</th>
                    </tr>
                    @foreach($licenses_info_array as $license_info)
                    <tr>
                        <td>{{ @$license_info['desc'] }}</td>
                        <td>{{ @$license_info['amount'] }}</td>
                    </tr>
                    @endforeach
                </table>

                <hr>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Jika aktiviti tidak patuh (Aktiviti Perniagaan)</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="license_remark" rows="5">{{ @$compliance->license_remark }}</textarea>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Jika aktiviti tidak patuh (Papan Tanda)</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="store_sign_remark" rows="5">{{ @$compliance->store_sign_remark }}</textarea>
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

                <p class="fw-bold">Senarai Gambar <small class="text-muted">(Maksimum 10 gambar)</small></p>
                <br>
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

                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit">
                        Seterusnya
                    </button>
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
    captureInput.addEventListener('change', async function (event) {
        const file = event.target.files[0];
        if (!file) {
            return;
        }
        event.target.value = '';
        if (images.length >= MAX_IMAGES) {
            Swal.fire({
                icon: 'warning',
                text: 'Maksimum 10 gambar sahaja'
            });
            return;
        }
        if (!file.type.startsWith('image/')) {
            Swal.fire({
                icon: 'error',
                text: 'Sila pilih fail gambar sahaja.'
            });
            return;
        }
        if (file.size > MAX_FILE_SIZE) {
            Swal.fire({
                icon: 'warning',
                text: 'Saiz gambar tidak boleh melebihi 5MB.'
            });
            return;
        }
        const capturedAt = new Date();
        captureInput.disabled = true;
        try {
            const imageData = await processImage(file, capturedAt);
            images.push(imageData);
            renderImages();
            Swal.fire({
                icon: 'success',
                text: 'Gambar Ditangkap',
                timer: 1000,
                showConfirmButton: false
            });
        } catch (error) {
            console.error('Image processing error:', error);
            Swal.fire({
                icon: 'error',
                text: 'Gambar tidak dapat diproses. Sila cuba lagi.'
            });
        } finally {
            captureInput.disabled = false;
        }
    });
    function processImage(file, capturedAt) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            const imageURL = URL.createObjectURL(file);
            img.onload = function () {
                URL.revokeObjectURL(imageURL);
                try {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    const MAX_DIMENSION = 1600;
                    let width = img.naturalWidth;
                    let height = img.naturalHeight;
                    if (!width || !height) {
                        throw new Error('Invalid image dimensions');
                    }
                    if (Math.max(width, height) > MAX_DIMENSION) {
                        const scale = MAX_DIMENSION / Math.max(width, height);
                        width = Math.round(width * scale);
                        height = Math.round(height * scale);
                    }
                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);
                    const timestamp = new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Kuala_Lumpur',
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(capturedAt);
                    const fontSize = Math.max(
                        11,
                        Math.min(32, Math.round(canvas.width / 28))
                    );
                    const padding = Math.max(
                        6,
                        Math.round(canvas.width * 0.01)
                    );
                    ctx.font = 'bold ' + fontSize + 'px Arial';
                    ctx.textAlign = 'right';
                    ctx.textBaseline = 'middle';
                    const textWidth = ctx.measureText(timestamp).width;
                    const boxWidth = textWidth + (padding * 2);
                    const boxHeight = fontSize + (padding * 2);
                    const x = canvas.width - padding;
                    const y = padding;
                    ctx.fillStyle = 'rgba(0, 0, 0, 0.6)';
                    ctx.fillRect(
                        x - boxWidth,
                        y,
                        boxWidth,
                        boxHeight
                    );
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillText(
                        timestamp,
                        x - padding,
                        y + (boxHeight / 2)
                    );
                    const imageData = canvas.toDataURL(
                        'image/jpeg',
                        0.8
                    );
                    resolve(imageData);
                } catch (error) {
                    reject(error);
                }
            };
            img.onerror = function () {
                URL.revokeObjectURL(imageURL);
                reject(new Error('Failed to load image'));
            };
            img.src = imageURL;
        });
    }
    function renderImages() {
        imageList.innerHTML = '';
        images.forEach((img, index) => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 mb-3';
            col.innerHTML = `
                <div class="card">
                    <img
                        class="img-fluid"
                        style="width:100%; object-fit:contain;"
                        alt="Gambar ${index + 1}"
                    >
                    <div class="card-body p-2 text-center">
                        <button
                            type="button"
                            class="btn btn-danger rounded-pill text-white btn-sm"
                        >
                            Padam
                        </button>
                    </div>
                </div>
            `;
            col.querySelector('img').src = img;
            col.querySelector('button').addEventListener('click', function () {
                removeImage(index);
            });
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
