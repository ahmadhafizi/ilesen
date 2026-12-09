@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<form class="row mb-3" action="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/document/store' }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3 ">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">
                <h5 class="fw-bold text-primary">BAHAGIAN A: SEMAKAN DOKUMEN</h5>
                <h6 class="fw-bold text-primary">Senarai dokumen yang akan disemak, tandakan jika patuh pada tick box</h6>
                <hr>
                <div class="form-check">
                    <input class="form-check-input mb-3" type="checkbox" id="1" name="document[]" value="Dokumen SSM (Maklumat Syarikat)" {{ (!empty($document_array) && in_array('Dokumen SSM (Maklumat Syarikat)', $document_array)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="1">Dokumen SSM (Maklumat Syarikat)</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input mb-3" type="checkbox" id="2" name="document[]" value="Perjanjian sewa / Penjanjian Sewa Beli / Geran Tanah" {{ (!empty($document_array) && in_array('Perjanjian sewa / Penjanjian Sewa Beli / Geran Tanah', $document_array)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="2">Perjanjian sewa / Penjanjian Sewa Beli / Geran Tanah</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input mb-3" type="checkbox" id="3" name="document[]" value="Visual Iklan Berwarna (disahkan Oleh Dewan Bahasa dan Pustaka)" {{ (!empty($document_array) && in_array('Visual Iklan Berwarna (disahkan Oleh Dewan Bahasa dan Pustaka)', $document_array)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="3">Visual Iklan Berwarna (disahkan Oleh Dewan Bahasa dan Pustaka)</label>
                </div>
                <hr>
                <h6 class="fw-bold text-primary">Dokumen Tambahan</h6>
                @php $i = 4; @endphp
                @forelse($extra_documents_array as $extra_document_array)
                <div class="form-check">
                    <input class="form-check-input mb-3" type="checkbox" id="{{ $i }}" name="document[]" value="{{ $extra_document_array }}" {{ (!empty($document_array) && in_array($extra_document_array, $document_array)) ? 'checked' : '' }}>
                    <label class="form-check-label" for="{{ $i }}">{{ $extra_document_array }}</label>
                </div>
                @php $i++; @endphp
                @empty
                Tiada
                @endforelse
                <hr>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label fw-bold">Catatan Dokumen</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="remark" rows="5">{{ @$remark }}</textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <a href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/amendment' }}" class="btn btn-outline-primary mb-3">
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
</script>
@endpush
