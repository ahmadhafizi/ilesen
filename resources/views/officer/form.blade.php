@extends('layouts.master')

@push('styles')
<style>
    input[type="date"]::-webkit-calendar-picker-indicator,
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5 class="fw-bold text-primary">Pematuhan @if(isset($method)) (Reschedule) @endif</h5>
                <br>
                <form action="{{ @$action }}" method="post" class="row">
                    @csrf
                    @if(isset($method))
                    {{ method_field($method) }}
                    @endif
                    <label class="col-sm-3 col-form-label mb-3">Tarikh Pematuhan</label>
                    <div class="col-sm-9 mb-3">
                        <input type="datetime-local" class="form-control" id="datetime_start" name="datetime_start" value="{{ @$compliance->datetime_start }}" required>
                    </div>
                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-success text-white" type="submit">
                            @if(isset($method))
                            Update
                            @else
                            Save
                            @endif
                        </button>
                    </div>
                </form>
                <hr>
                <h5 class="fw-bold text-primary">Maklumat Lesen Perniagaan</h5>
                <br>
                <table class="table table-bordered">
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Perniagaan</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama Lesen</td>
                        <td>{{ @$application->license_name }}</td>
                        <td class="fw-bold text-primary">Nama Syarikat/Perniagaan</td>
                        <td>{{ @$application->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama Syarikat/Perniagaan</td>
                        <td>{{ @$application->name }}</td>
                        <td class="fw-bold text-primary">SSM No</td>
                        <td>{{ @$application->ssm_no }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Fail SSM</td>
                        <td colspan=3>
                            @if(!empty($file_ssm))
                                @php $file_ssms = json_decode($file_ssm->file_path_array); $x = 1; @endphp
                                @foreach($file_ssms as $ssm)
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" onclick="window.open('{{ asset('storage/' . $ssm) }}', '_blank');">Lihat <span class="badge bg-info">{{ $x }}</span></button>
                                @php $x++; @endphp
                                @endforeach
                                </p>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Waktu Perniagaan</td>
                        <td>{{ @$application->open_time }} - {{ @$application->close_time }}</td>
                        <td class="fw-bold text-primary">Saiz Syarikat</td>
                        <td>{{ @$application->company_size }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Nama </td>
                        <td>{{ @$requestor->name }}</td>
                        <td class="fw-bold text-primary">Sah Sehingga</td>
                        <td>{{ date('d/m/Y', strtotime(@$application->expiration_date)) }}</td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Alamat Premis</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Unit </td>
                        <td>{{ @$business_address->unit }}</td>
                        <td class="fw-bold text-primary">Jalan </td>
                        <td>{{ @$business_address->street }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Taman/Kampung </td>
                        <td>{{ @$business_address->district }}</td>
                        <td class="fw-bold text-primary">Bandar </td>
                        <td>{{ @$business_address->city }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Poskod </td>
                        <td>{{ @$business_address->postcode }}</td>
                        <td class="fw-bold text-primary">Zone / Kawasan </td>
                        <td>{{ @$business_address->zone }} / {{ @$business_address->location }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">Lokasi </td>
                        <td><a class="btn btn-outline-primary rounded-pill btn-sm" href="{{ 'https://www.google.com/maps/search/?api=1&query=' . @$business_address->lat . ',' . @$business_address->lng }}" target="_blank">View Location<i class="fas fa-map-marked-alt"></i></a></td>
                        <td class="fw-bold text-primary"></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan=4 class="fw-bold text-white bg-primary">Maklumat Lesen</td>
                    </tr>
                    <tr>
                        <td class="fw-bold text-primary">No </td>
                        <td class="fw-bold text-primary">Kod</td>
                        <td class="fw-bold text-primary">Butiran</td>
                        <td class="fw-bold text-primary">Harga (RM)</td>
                    </tr>
                    @php $i = 1; @endphp
                    @foreach($licenses_info_array as $license_info)
                    <tr>
                        <td>{{ $i }}</td>
                        <td>{{ @$license_info['code'] }}</td>
                        <td>{{ @$license_info['desc'] }}</td>
                        <td>{{ @$license_info['amount'] }}</td>
                    </tr>
                    @php $i++; @endphp
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
