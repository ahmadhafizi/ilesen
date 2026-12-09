@extends('layouts.app')

@push('styles')
<style>
    * {
        font-size: 100% !important;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    @if(empty($ssm))
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step5') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 6/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan memuat naik dokumen Maklumat Profil Perniagaan / Syarikat.</h2>
                </div>
            </div>
        </div>
        <form class="col-12 col-md-8 offset-md-2 d-block d-md-none" action="{{ url('permohonan/' . $ref_no . '/step6/store') }}" method="post" class="col-12 col-md-8 offset-md-2" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="mobile">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Anda perlu perolehi dari pihak Suruhanjaya Syarikat Malaysia / Koperasi / Badan Profesional.</h1>
                    <h1 class="fw-bold mb-3">Dokumen Pendaftaran SSM (Profil Syarikat / Profil Perniagaan)</h1>
                    <ul>
                        <li>Pastikan tulisan & nombor jelas (tidak kabur)</li>
                        <li>Elakkan silau/pantulan cahaya dan bayang-bayang</li>
                    </ul>
                    <hr>
                    <video id="video" autoplay playsinline style="width:100%"></video>
                    <canvas id="canvas" class="d-none"></canvas>
                    <div class="d-grid gap-2 mt-2">
                        <button type="button" id="capture" class="btn btn-success text-white">
                            Tangkap Gambar
                        </button>
                    </div>
                    <hr>
                    <h5 class="fw-bold">Senarai Gambar <small class="text-muted">(Maksimum 10 gambar)</small></h5>
                    <div id="image-list" class="row"></div>
                </div>
            </div>
            <div class="d-grid gap-2 mb-3">
                <button class="btn btn-primary btn-submit" type="submit">
                    Klik untuk Proses SSM
                </button>
            </div>
        </form>
        <form class="col-12 col-md-8 offset-md-2 d-none d-md-block" action="{{ url('permohonan/' . $ref_no . '/step6/store') }}" method="post" class="col-12 col-md-8 offset-md-2" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="desktop">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Anda perlu perolehi dari pihak Suruhanjaya Syarikat Malaysia / Koperasi / Badan Profesional.</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-6 col-form-label">Dokumen Pendaftaran SSM (Profil Syarikat / Profil Perniagaan)</label>
                        <div class="col-sm-6">
                            <input type="file" class="form-control" style="border-color: #dbdfe6; background-image: none;" id="file_ssm" name="file_ssms[]">
                            <small style="color: grey; font-size: 80% !important">Format diterima: PDF. Saiz maks: 5MB.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2 mb-3">
                <button class="btn btn-primary btn-submit" type="submit">
                    Klik untuk Proses SSM
                </button>
            </div>
        </form>
    </div>
    @else
    <form class="row mb-3" action="{{ url('permohonan/' . $ref_no . '/step6/store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step5') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 6/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan memuat naik dokumen Maklumat Profil Perniagaan / Syarikat.</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s1-header"></div>
                <div class="card-body">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Syarikat/Perniagaan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s4" id="bus_name" name="bus_name" value="{{ (!empty($application->name)) ? $application->name : $ssm->company_name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No SSM</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="ssm_no" name="ssm_no" value="{{ (!empty($application->ssm_no)) ? $application->ssm_no : $ssm->registration_number }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @php $ssm_address = json_decode(@$ssm->business_address); @endphp
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s3-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Alamat Surat Menyurat</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Unit</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_unit" name="mail_addr_unit" value="{{ (!empty($mail_address)) ? $mail_address->unit : @$ssm_address->unit_number }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_street" name="mail_addr_street" value="{{ (!empty($mail_address)) ? $mail_address->street : @$ssm_address->road_name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Taman/Kampung</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_district" name="mail_addr_district" value="{{ (!empty($mail_address)) ? $mail_address->district : @$ssm_address->taman_building_name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Bandar</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_city" name="mail_addr_city" value="{{ (!empty($mail_address)) ? $mail_address->city : @$ssm_address->city }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Poskod</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s3" id="mail_addr_postcode" name="mail_addr_postcode" value="{{ (!empty($mail_address)) ? $mail_address->postcode : @$ssm_address->postcode }}" required>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="btn-delete-ssm" type="button">
                            Klik untuk muat turun semula
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk langkah ke 7
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#btn-delete-ssm').on('click', function(e) {
            $.ajax({
                url: "{{ url('ssm/delete') . '/' . $ref_no }}",
                type: 'get',
                success: function(response){
                    location.reload();
                }
            });
        });
    });
</script>
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const imageList = document.getElementById('image-list');

    let images = []; // store base64 images
    const MAX_IMAGES = 10;

    // CAMERA INIT
    navigator.mediaDevices.getUserMedia({
        video: { facingMode: "environment" },
        audio: false
    })
    .then(stream => {
        video.srcObject = stream;
    })
    .catch(err => {
        console.error("Camera error:", err);
    });

    // CAPTURE IMAGE
    document.getElementById('capture').addEventListener('click', () => {

        if (images.length >= MAX_IMAGES) {
            Swal.fire({
                icon: 'warning',
                text: 'Maksimum 10 gambar sahaja'
            });
            return;
        } else {
            Swal.fire({
                icon: 'success',
                text: 'Gambar Ditangkap',
                timer: 1200,
                showConfirmButton: false
            });
        }

        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);

        const imageData = canvas.toDataURL('image/png');

        images.push(imageData);

        renderImages();
    });

    // RENDER IMAGE LIST
    function renderImages() {
        imageList.innerHTML = '';

        images.forEach((img, index) => {

            let col = document.createElement('div');
            col.className = 'col-6 mb-3';

            col.innerHTML = `
                <div class="card">
                    <img src="${img}" class="img-fluid">
                    <div class="card-body p-2 text-center">
                        <button type="button" class="btn btn-danger rounded pill text-white btn-sm" onclick="removeImage(${index})">
                            Padam <svg class="nav-icon" style="height: 14px; width: 14px"><use xlink:href="{{ asset('coreui/vendors/@coreui/icons/svg/free.svg#cil-x-circle') }}"></use></svg>
                        </button>
                    </div>
                </div>

                <input type="hidden" name="file_ssms[]" value="${img}">
            `;

            imageList.appendChild(col);
        });
    }

    // REMOVE IMAGE
    function removeImage(index) {
        images.splice(index, 1);
        renderImages();
    }
</script>
@endpush
