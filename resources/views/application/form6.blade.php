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
    @if(empty($ssm))
    <form class="row mb-3" action="{{ url('permohonan/' . $ref_no . '/step6/store') }}" method="post" enctype="multipart/form-data" data-loading-text="Dokumen SSM sedang disemak. Proses ini mungkin mengambil masa sehingga 1 minit.">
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
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-2">Dokumen Pendaftaran SSM (Profil Syarikat / Profil Perniagaan) <span class="badge bg-danger">Wajib</span></h1>
                    <p class="mb-2">Diperolehi dari Suruhanjaya Syarikat Malaysia / Koperasi / Badan Profesional.</p>
                    <ul class="doc-upload-tips">
                        <li>Muat naik PDF asal jika ada, atau ambil gambar setiap muka surat</li>
                        <li>Pastikan tulisan & nombor jelas (tidak kabur)</li>
                        <li>Elakkan silau/pantulan cahaya dan bayang-bayang</li>
                    </ul>
                    @include('application.partials.doc-upload', ['name' => 'file_ssms', 'multiple' => true, 'required' => true, 'requiredMessage' => 'Sila muat naik dokumen pendaftaran SSM.'])
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2 mb-3">
                <button class="btn btn-primary btn-submit" type="submit">
                    Klik untuk Proses SSM
                </button>
            </div>
        </div>
    </form>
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
                            Klik untuk muat naik semula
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
<script src="{{ asset('js/doc-upload.js') }}?v=1"></script>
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
@endpush
