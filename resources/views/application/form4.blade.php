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
    @if(empty($requestor_ic))
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step3') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 4/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan memuat naik dokumen Kad Pengenalan Pemilik.</h2>
                </div>
            </div>
        </div>
        <!-- MOBILE VIEW -->
        <form class="col-12 col-md-8 offset-md-2 d-block d-md-none" action="{{ url('permohonan/' . $ref_no . '/step4/store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="mobile">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <ul>
                        <li>Ambil gambar melintang (potrait) untuk paparan lebih jelas</li>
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
                    <div class="row">
                        <div class="col-6">
                            <!-- IC PEMOHON -->
                            <h6 class="fw-bold">Kad Pengenalan Pemohon <span class="text-white">(PERLU ADA)</span></h6>
                            <img id="preview1" class="img-fluid mb-2 d-none"/>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success text-white btn-sm" onclick="setTarget(1)">
                                    Ambil / Tukar Gambar
                                </button>
                            </div>
                            <input type="hidden" id="file_ic1" name="requestor_file_ic" required>
                        </div>
                        <div class="col-6">
                            <!-- IC WAKIL -->
                            <h6 class="fw-bold">Kad Pengenalan Wakil (JIKA ADA)</h6>
                            <img id="preview2" class="img-fluid mb-2 d-none"/>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success text-white btn-sm" onclick="setTarget(2)">
                                    Ambil / Tukar Gambar
                                </button>
                            </div>
                            <input type="hidden" id="file_ic2" name="representative_file_ic">
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk Proses
                </button>
            </div>
        </form>
        <!-- DESKTOP VIEW -->
        <form class="col-12 col-md-8 offset-md-2 d-none d-md-block" action="{{ url('permohonan/' . $ref_no . '/step4/store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="desktop">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Anda perlu memuat naik muka hadapan kad pengenalan pemohon / pemilik perniagaan.</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kad Pengenalan Pemohon</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" id="requestor_file_ic" name="requestor_file_ic" accept="image/*" capture="environment" required>
                            <small style="color: grey; font-size: 80% !important">Format diterima: JPG/JPEG/PNG. Saiz maks: 5MB.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Muat naik muka hadapan kad pengenalan wakil pemohon (Jika Ada)</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kad Pengenalan Wakil Pemohon</label>
                        <div class="col-sm-9">
                            <input type="file" class="form-control" id="representative_file_ic" name="representative_file_ic" accept="image/*" capture="environment">
                            <small style="color: grey; font-size: 80% !important">Format diterima: JPG/JPEG/PNG. Saiz maks: 5MB.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk Proses
                </button>
            </div>
        </form>
    </div>
    @else
    <form action="{{ url('permohonan/' . $ref_no . '/step4/store') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step3') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 4/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan memuat naik dokumen Kad Pengenalan Pemilik.</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Maklumat Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Pemohon</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="requestor_name" name="requestor_name" value="{{ (!empty($requestor->name)) ? $requestor->name : @$requestor_ic->name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Kad Pengenalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="requestor_ic_no" name="requestor_ic_no" value="{{ (!empty($requestor->ic_no)) ? $requestor->ic_no : @$requestor_ic->ic_no }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon Bimbit:</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control" id="requestor_phone" name="requestor_phone" value="{{ substr(@$requestor->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel:</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="requestor_email" name="requestor_email" value="{{ @$requestor->email }}" required>
                        </div>
                    </div>
                    @if(!empty($representative_ic))
                    <h1 class="fw-bold mb-3">Maklumat Wakil Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Wakil Pemohon:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="representative_name" name="representative_name" value="{{ (!empty($representative->name)) ? $representative->name : @$representative_ic->name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kad Pengenalan:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control input-s1" id="representative_ic_no" name="representative_ic_no" value="{{ (!empty($representative->ic_no)) ? $representative->ic_no : @$representative_ic->ic_no }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Telefon Bimbit:</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <span class="input-group-text">60</span>
                                <input type="text" class="form-control" id="representative_phone" name="representative_phone" value="{{ substr(@$representative->phone, 3) }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Emel:</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="representative_email" name="representative_email" value="{{ @$representative->email }}">
                        </div>
                    </div>
                    @endif
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="btn-delete-ic" type="button">
                            Klik untuk muat turun semula
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" type="submit">
                    Klik untuk langkah ke 5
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
        $('form[action$="step4/store"]').on('submit', function(e) {
            if ($(this).data('submitted')) {
                e.preventDefault();
                return false;
            }
            $(this).data('submitted', true);
            $(this).find('button[type="submit"]').prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm me-2"></span>Sedang diproses...');
        });

        $('#btn-delete-ic').on('click', function(e) {
            $.ajax({
                url: "{{ url('ic/delete') . '/' . $ref_no }}",
                type: 'get',
                success: function(response){
                    location.reload();
                }
            });
        });
    });
</script>
<script>
    let currentTarget = 1; // default: IC Pemohon

    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');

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

    // SWITCH TARGET (1 or 2)
    function setTarget(target) {
        currentTarget = target;

        Swal.fire({
            text: target === 1 ? "Ambil gambar IC Pemohon" : "Ambil gambar IC Wakil",
            icon: "info",
            timer: 1200,
            showConfirmButton: false
        });
    }

    // CAPTURE
    document.getElementById('capture').addEventListener('click', () => {

        const ctx = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);

        const imageData = canvas.toDataURL('image/png');

        if (currentTarget === 1) {
            document.getElementById('file_ic1').value = imageData;

            let preview = document.getElementById('preview1');
            preview.src = imageData;
            preview.classList.remove('d-none');

        } else {
            document.getElementById('file_ic2').value = imageData;

            let preview = document.getElementById('preview2');
            preview.src = imageData;
            preview.classList.remove('d-none');
        }

        Swal.fire({
            text: "Gambar berjaya diambil",
            icon: "success",
            timer: 1000,
            showConfirmButton: false
        });
    });
</script>
@endpush
