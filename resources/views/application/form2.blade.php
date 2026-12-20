@extends('layouts.app')

@push('styles')
<style>
    * {
        font-size: 100% !important;
    }
    .select2-search__field {
        background-color: white;
        color: black;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form action="{{ url('permohonan/' . $ref_no . '/step2/store') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step1') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 2/{{ total_step() }}</h1>
                    <h2 class="fw-bold">Sekarang anda akan memulakan permohonan lesen anda.</h2>
                </div>
            </div>
        </div>
        @if(empty($application_licenses))
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <div class="mb-3 row">
                        <label class="col-sm-12 form-label fw-bold">Pilih jenis-jenis perniagaan yang dijalankan:</label>
                        <div class="col-sm-12">
                            <select class="form-control" id="select-license" name="activity_desc">
                                <option value=""></option>
                                @foreach($activity_descs as $activity_desc)
                                <option value="{{ $activity_desc->activity_desc }}">{{ $activity_desc->activity_desc }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3" id="activity-div">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk proses
                </button>
            </div>
        </div>
        @else
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <table class="table table-borderless mb-3">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Lesen</th>
                                <th class="text-end">Harga (RM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                            $i = 1;
                            $total_amount = 0;
                            @endphp

                            @foreach($application_licenses as $application_license)
                                @php $license = App\Models\License::find($application_license->license_id); @endphp
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        {{ $license->activity_desc }}
                                        <br>{{ (!empty($license->activity)) ? '(' . $license->activity . ')' : '' }} {{ (!empty($license->size)) ? '(' . $license->size . ')' : '' }}
                                    </td>
                                    <td class="text-end">{{ $license->amount }}</td>
                                </tr>
                                @if($license->cagaran_amount > 0)
                                @php
                                    $i++;
                                    $total_amount = $total_amount + $license->cagaran_amount;
                                @endphp
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>
                                        Cagaran
                                    </td>
                                    <td class="text-end">{{ $license->cagaran_amount }}</td>
                                </tr>
                                @endif
                                @php
                                    $i++;
                                    $total_amount = $total_amount + $license->amount;
                                @endphp
                            @endforeach
                            <tr class="table-success">
                                <td></td>
                                <td class="fw-bold text-end">Jumlah</td>
                                <td class="fw-bold text-end">{{ number_format($total_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" id="btn-delete-license" type="button">
                            Klik untuk pilih semula
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk langkah ke 3
                </button>
            </div>
        </div>
        @endif
    </form>
</div>
@endsection

@push('scripts')
<link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#select-license').select2({
            placeholder: "Carian di sini...",
            allowClear: true
        });
        $('#select-license').on('change', function(e) {
            $.ajax({
                url: "{{ url('license/select') }}",
                type: 'get',
                data: {
                    activity_desc: this.value,
                },
                success: function(response){
                    $('#activity-div').html(response);
                }
            });
        });
        $('#btn-delete-license').on('click', function(e) {
            $.ajax({
                url: "{{ url('license/delete') . '/' . $ref_no }}",
                type: 'get',
                success: function(response){
                    location.reload();
                }
            });
        });
    });
</script>
@endpush
