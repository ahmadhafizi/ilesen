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
    <form action="{{ url('permohonan/' . $ref_no . '/step1/store') }}" method="post" class="row was-validated mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold">Langkah 1/{{ total_step() }}</h1>
                    <h2 class="fw-bold">Sekarang anda boleh memulakan permohonan lesen anda.</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header {{ ($application->step > 1) ? 'bg-success' : 'bg-danger' }} header-1"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Sila tanda pada kotak.</h1>
                    <p class="mb-1">Akujanji:</p>
                    <div class="form-check">
                        <input class="form-check-input mb-3 input-1" type="checkbox" id="1" value="1" required {{ ($application->step > 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="1">
                        Saya mengaku dan mengesahkan <b>semua maklumat yang dikemukakan adalah benar</b>. Pihak Berkuasa Berlesen juga boleh menghendaki saya untuk memberi apa-apa dokumen atau maklumat tambahan sekiranya diperlukan.
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input mb-3 input-1" type="checkbox" id="2" value="1" required {{ ($application->step > 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="2">
                        Pihak Berkuasa Berlesen <b>berhak membatalkan lesen perniagaan</b> saya pada bila-bila masa selepas pemberian lesen sekiranya didapati dokumen atau pengisytiharan yang diberikan palsu, mengelirukan atau tidak tepat.
                        </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                Klik untuk langkah ke 2
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('.input-1').on('change', function() {
        if ($('#1').is(':checked') && $('#2').is(':checked')) {
            if ($('.header-1').hasClass('bg-danger')) {
                $('.header-1').removeClass('bg-danger');
            }
            if (!$('.header-1').hasClass('bg-success')) {
                $('.header-1').addClass('bg-success');
            }
        } else {
            if (!$('.header-1').hasClass('bg-danger')) {
                $('.header-1').addClass('bg-danger');
            }
            if ($('.header-1').hasClass('bg-success')) {
                $('.header-1').removeClass('bg-success');
            }
        }
    });
</script>
@endpush
