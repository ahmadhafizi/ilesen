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
    <form action="{{ url('permohonan/' . $ref_no . '/step5/store') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step4') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 5/{{ total_step() }}</h1>
                    <h2>Sekarang anda akan mengisi Alamat Premis Perniagaan</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary s2-header"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Alamat Premis Perniagaan</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">No Unit</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control input-s2" id="unit" name="unit" maxlength="50" value="{{ @$address->unit }}" required>
                            <small class="text-muted">No unit/lot sahaja, contoh: NO 12-1. Maksimum 50 huruf dan nombor.</small>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Jalan</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control input-s2" id="street" name="street" maxlength="80" value="{{ @$address->street }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Taman/Kampung</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control input-s2" id="district" name="district" maxlength="80" value="{{ @$address->district }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Bandar</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control input-s2" id="city" name="city" maxlength="80" value="{{ @$address->city }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Poskod</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control input-s2" id="postcode" name="postcode" value="{{ @$address->postcode }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Zon</label>
                        <div class="col-sm-8">
                            <select class="form-select" id="zone" name="zone" required>
                                <option value="">Please select</option>
                                <option value="1" {{ (!empty($address) && $address->zone == '1') ? 'selected' : '' }}>GOMBAK</option>
                                <option value="2" {{ (!empty($address) && $address->zone == '2') ? 'selected' : '' }}>SELAYANG</option>
                                <option value="3" {{ (!empty($address) && $address->zone == '3') ? 'selected' : '' }}>KEPONG</option>
                                <option value="4" {{ (!empty($address) && $address->zone == '4') ? 'selected' : '' }}>RAWANG</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">Premis anda dikawasan mana</label>
                        <div class="col-sm-8">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="location" id="inlineRadio1" value="komersial" {{ (!empty($address) && $address->location == 'KOMERSIAL') ? 'checked' : '' }} {{ (empty($address)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="inlineRadio1">Komersial</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="location" id="inlineRadio2" value="industri" {{ (!empty($address) && $address->location == 'INDUSTRI') ? 'checked' : '' }}>
                                <label class="form-check-label" for="inlineRadio2">Industri</label>
                            </div>
                        </div>
                    </div>
                    @if(!empty($address->lat) && !empty($address->lng))
                    <div class="mb-3 row">
                        <div class="col-sm-12" id="div_map">
                            <div id="map" style="height: 400px; width: 100%;"></div>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="btn-delete-address" type="button">
                            Klik untuk pilih semula
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                Klik untuk langkah ke 6
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@if(!empty($address->lat) && !empty($address->lng))
<script>
    async function initMap() {
        const position = { lat: {{ $address->lat }}, lng: {{ $address->lng }} };

        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: position,
            mapId: "2da310b37c9a43cceddd471f", // optional
        });

        const marker = new google.maps.marker.AdvancedMarkerElement({
            position,
            map,
            title: "Async Loaded Marker",
            content: createCustomMarker(),
        });
    }

    function createCustomMarker() {
        const div = document.createElement("div");
        div.style.width = "40px";
        div.style.height = "40px";
        div.style.backgroundImage =
            "url('https://cdn-icons-png.flaticon.com/512/684/684908.png')";
        div.style.backgroundSize = "contain";
        div.style.backgroundRepeat = "no-repeat";
        div.style.transform = "translate(-50%, -100%)";
        return div;
    }
    $(document).ready(function() {
        $('#btn-delete-address').on('click', function(e) {
            $.ajax({
                url: "{{ url('address/delete') . '/' . $ref_no }}",
                type: 'get',
                success: function(response){
                    location.reload();
                }
            });
        });
    });
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATJf0C-UF_gqQNFs-392OuRZiv-Ho0u2o&callback=initMap&loading=async&libraries=marker" async defer></script>
@endif
@endpush
