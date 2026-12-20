@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/doc-upload.css') }}?v=2">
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
    <form class="row mb-3" action="{{ url('permohonan/' . $ref_no . '/step4/store') }}" method="post" enctype="multipart/form-data" data-loading-text="Kad Pengenalan sedang disemak. Sila tunggu sebentar.">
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
                    <h1 class="fw-bold mb-2">Kad Pengenalan Pemohon / Pemilik Perniagaan <span class="badge bg-danger">Wajib</span></h1>
                    <ul class="doc-upload-tips">
                        <li>Muat naik muka hadapan kad pengenalan sahaja</li>
                        <li>Pastikan tulisan & nombor jelas (tidak kabur)</li>
                        <li>Elakkan silau/pantulan cahaya dan bayang-bayang</li>
                    </ul>
                    @include('application.partials.doc-upload', ['name' => 'requestor_file_ic', 'required' => true, 'requiredMessage' => 'Sila muat naik Kad Pengenalan pemohon.'])
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-2">Kad Pengenalan Wakil Pemohon <span class="badge bg-secondary">Jika Ada</span></h1>
                    @include('application.partials.doc-upload', ['name' => 'representative_file_ic'])
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk Proses
                </button>
            </div>
        </div>
    </form>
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
                            Klik untuk muat naik semula
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk langkah ke 5
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/doc-upload.js') }}?v=1"></script>
<script>
    $(document).ready(function() {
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
@endpush
