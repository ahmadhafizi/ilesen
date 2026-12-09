@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    * {
        font-size: 100% !important;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form action="{{ url('pindaan/application/detail/' . $application->ref_no . '/update') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold text-center">PINDAAN LESEN PERNIAGAAN</h1>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Perniagaan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Syarikat/Perniagaan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="bus_name" name="bus_name" value="{{ (!empty($application->name)) ? $application->name : $ssm->company_name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No SSM</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="ssm_no" name="ssm_no" value="{{ (!empty($application->ssm_no)) ? $application->ssm_no : $ssm->registration_number }}" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Pemilik / Wakil</h6>
                </div>
                <div class="card-body">
                    <h1 class="fw-bold">Maklumat Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Pemohon</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="requestor_name" name="requestor_name" value="{{ (!empty($requestor->name)) ? $requestor->name : @$requestor_ic->name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Kad Pengenalan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="requestor_ic_no" name="requestor_ic_no" value="{{ (!empty($requestor->ic_no)) ? $requestor->ic_no : @$requestor_ic->ic_no }}" required>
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
                    @if(!empty($representative))
                    <h1 class="fw-bold mb-3">Maklumat Wakil Pemohon</h1>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Wakil Pemohon:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="representative_name" name="representative_name" value="{{ (!empty($representative->name)) ? $representative->name : @$representative_ic->name }}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kad Pengenalan:</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="representative_ic_no" name="representative_ic_no" value="{{ (!empty($representative->ic_no)) ? $representative->ic_no : @$representative_ic->ic_no }}" required>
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
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="fw-bold text-center">Maklumat Butir-Butir Lesen</h6>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">Maklumat Lesen Semasa</h6>
                    <table class="table table-striped table-borderless">
                        <tr>
                            <th>Aktiviti</th>
                            <th class="text-end">Harga (RM)</th>
                        </tr>
                        @foreach($licenses_info_array as $license_info)
                        <tr>
                            <td>{{ $license_info['desc'] }}</td>
                            <td class="text-end">{{ $license_info['amount'] }}</td>
                        </tr>
                        @endforeach
                    </table>
                    <hr>
                    <h6 class="card-section-title">Tambah / Pinda Aktiviti</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Aktiviti</label>
                        <select id="jumlah_aktiviti" class="form-control">
                            <option value="">-- Sila Pilih --</option>
                            @for($i=1; $i<=10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div id="aktiviti_container"></div>
                    <hr>
                    <h6 class="card-section-title">Maklumat Papan Tanda</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Papan Tanda</label>
                        <select id="jumlah_papan_tanda" class="form-control">
                            <option value="">-- Sila Pilih --</option>
                            @for($i=0; $i<=10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div id="papan_tanda_container"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-success text-white" type="submit">
                    HANTAR MAKLUMAT PINDAAN
                </button>
            </div>
        </div>
        <br><br><br>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        const jumlahAktiviti = document.getElementById('jumlah_aktiviti');
        const container = document.getElementById('aktiviti_container');

        jumlahAktiviti.addEventListener('change', function () {

            container.innerHTML = '';

            let jumlah = parseInt(this.value);
            if (!jumlah) return;

            let options = `<option value=""></option>`;

            @foreach($activity_descs as $a)
                options += `<option value="{{ $a->activity_desc }}">{{ $a->activity_desc }}</option>`;
            @endforeach

            for (let i = 1; i <= jumlah; i++) {

                let html = `
                    <div class="card p-3 mb-3 shadow-sm">
                        <h5 class="text-primary fw-bold">Aktiviti ${i}</h5>

                        <select class="form-control select-license"
                            data-index="${i}"
                            name="licenses[${i}][activity_desc]">
                            ${options} required
                        </select>

                        <div id="activity-div-${i}" class="mt-2"></div>
                    </div>
                `;

                container.insertAdjacentHTML('beforeend', html);
            }

            $('.select-license').select2({
                placeholder: "Carian di sini...",
                allowClear: true,
                width: '100%'
            });
        });
    });
    $(document).on('change', '.select-license', function () {
        let value = $(this).val();
        let index = $(this).data('index');
        if (!value) return;
        $.ajax({
            url: "{{ url('pematuhan/license/select') }}/" + index,
            type: "GET",
            data: {
                activity_desc: value
            },
            success: function (response) {
                $('#activity-div-' + index).html(response);
            }
        });
    });

    const selectJumlah = document.getElementById('jumlah_papan_tanda');
    const containerSign = document.getElementById('papan_tanda_container');

    const basePrice = 120;
    const baseMeter = 8;
    const extraPerMeter = 12;

    selectJumlah.addEventListener('change', function () {

        containerSign.innerHTML = '';

        let jumlah = parseInt(this.value);
        if (!jumlah) return;

        for (let i = 1; i <= jumlah; i++) {

            let html = `
                <div class="card p-3 mb-3 shadow-sm">
                    <h5 class="text-primary fw-bold">Papan Tanda ${i}</h5>

                    <div class="mb-2">
                        <label>Saiz iklan meter persegi</label>
                        <input type="number"
                            step="0.01"
                            min="0"
                            class="form-control meter-input"
                            name="signs[${i}][size]"
                            data-index="${i}"
                            required>
                    </div>

                    <div class="mb-2">
                        <label>Keterangan visual iklan</label>
                        <input type="text"
                            class="form-control"
                            name="signs[${i}][description]"
                            required>
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox"
                            class="form-check-input checkbox-double"
                            id="checkbox${i}"
                            data-index="${i}"
                            name="signs[${i}][double_side]"
                            value="1">

                        <label for="checkbox${i}">
                            Adakah Dua Muka?
                        </label>
                    </div>

                    <input type="hidden"
                        name="signs[${i}][price]"
                        id="item_total_${i}">

                    <div>
                        Harga:
                        RM <span class="item-total"
                        id="item_total1_${i}">0.00</span>
                    </div>
                </div>
            `;

            containerSign.insertAdjacentHTML('beforeend', html);
        }

        attachListeners();
    });


    function attachListeners() {
        $('.meter-input').on('input', calculateItemPrice);
        $('.checkbox-double').on('change', calculateItemPrice);
    }


    function calculateItemPrice() {

        let index = $(this).data('index');

        let meter = parseFloat($('.meter-input[data-index="'+index+'"]').val()) || 0;
        let isDouble = $('#checkbox'+index).is(':checked');

        let price = 0;

        if (meter > 0) {
            if (meter <= baseMeter) {
                price = basePrice;
            } else {
                price = basePrice + ((meter - baseMeter) * extraPerMeter);
            }

            if (isDouble) {
                price *= 2;
            }
        }

        $('#item_total_' + index).val(price.toFixed(2));
        $('#item_total1_' + index).html(price.toFixed(2));
    }
</script>
@endpush
