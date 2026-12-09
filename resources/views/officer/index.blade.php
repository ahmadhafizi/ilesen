@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diterima</h5>
                <h3>{{ $total_new }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Dijadualkan</h5>
                <h3>{{ $total_scheduled }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Diaudit</h5>
                <h3>{{ $total_audited }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-3 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body text-center mx-2">
                <h5>Pematuhan Selesai</h5>
                <h3>{{ $total_completed }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 mb-3 d-none">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Pematuhan</h5>
                <div class="mb-3 row">
                    <div class="col-sm-12" id="div_map">
                        <div id="map" style="height: 400px; width: 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function initMap() {
        const locations = [
            @foreach($addresses as $address)
            { lat: {{ $address->lat }}, lng: {{ $address->lng }} },
            @endforeach
        ];

        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 12,
            center: locations[0],
            mapId: "2da310b37c9a43cceddd471f",
        });

        const bounds = new google.maps.LatLngBounds();
        const infoWindow = new google.maps.InfoWindow();

        locations.forEach((loc, index) => {

            const marker = new google.maps.marker.AdvancedMarkerElement({
                position: loc,
                map,
                title: "Location " + (index + 1),
                content: createCustomMarker(),
            });

            bounds.extend(loc);

            marker.addListener("click", () => {
                infoWindow.setContent("Marker #" + (index + 1));
                infoWindow.open({
                    anchor: marker,
                    map,
                });
            });
        });

        map.fitBounds(bounds);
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
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyATJf0C-UF_gqQNFs-392OuRZiv-Ho0u2o&callback=initMap&loading=async&libraries=marker" async defer></script>
@endpush
