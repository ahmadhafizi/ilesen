@extends('layouts.app')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }

    .card-section-title {
        font-weight: bold;
        color: #0d6efd;
    }
</style>
@endpush

@section('content')
@if(empty($amendment))
<form class="row mb-3" action="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/amendment/store' }}" method="post">
    @csrf
    <div class="col-12 col-md-8 offset-md-2 my-3">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">
                <h6 class="fw-bold text-primary">PINDAAN MAKLUMAT BUTIR-BUTIR LESEN</h6>
                <hr>
                <h6 class="card-section-title">Maklumat Lesen Semasa</h6>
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
                <hr>
                <div class="row">
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <a href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no }}" class="btn btn-outline-primary mb-3">
                                <i class="fa fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit">
                                Seterusnya
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@else
    <div class="col-12 col-md-8 offset-md-2 my-3">
        <div class="card shadow mx-2">
            <div class="card-body mx-2 overflow-auto">
                <h6 class="fw-bold text-primary">PINDAAN MAKLUMAT BUTIR-BUTIR LESEN</h6>
                <hr>
                <h6 class="card-section-title">Maklumat Lesen Semasa</h6>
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
                <h6 class="fw-bold text-primary mb-3">Sila pastikan semua maklumat pindaan yang telah dibuat adalah tepat sebelum meneruskan pematuhan</h6>
                    <table class="table table-striped table-borderless">
                        <thead>
                            <tr class="table-primary" style="--cui-table-bg: #5046e5 !important; --cui-table-color: white !important">
                                <td>Maklumat</td>
                                <td>Penambahan</td>
                                <td class="text-end">Harga (RM)</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $type = [
                                    'activity' => 'Aktiviti',
                                    'store_sign' => 'Papan Tanda',
                                ];
                            @endphp
                            @foreach($amendment_items as $amendment_item)
                                @php
                                    if ($amendment_item->type == 'activity') {
                                        $amendment_datas = [];
                                        $old_datas = [];
                                        $licenses = json_decode($amendment_item['data'], true);
                                        $licenses = json_decode($licenses, true);
                                        foreach($licenses as $license) {
                                            $activity_desc = $license['activity_desc'];
                                            foreach ($license['activity'] as $activity) {
                                                if (!empty($activity['size'])) {
                                                    $activity_name = $activity['activity'];
                                                    $size          = (int) $activity['size'];
                                                    if ($activity_name == 'PEJABAT URUSAN') {
                                                        $license_find = App\Models\License::where('activity_desc', $activity_name);
                                                    } else {
                                                        $license_find = App\Models\License::where('activity_desc', $activity_desc);
                                                    }
                                                    if ($activity_name != 'MENIAGA' && $activity_name != 'PEJABAT URUSAN') {
                                                        $license_find = $license_find->where('activity', $activity_name);
                                                    }
                                                    $license_find = $license_find->where('min_size', '<=', $size)->where('max_size', '>=', $size);
                                                    $license_find = $license_find->first();

                                                    $description1 = '';
                                                    $description1 .= $license_find->activity_desc;
                                                    if (!empty($license_find->activity)) {
                                                        $description1 .= ' (' . $license_find->activity . ')';
                                                    }
                                                    if (!empty($license_find->size)) {
                                                        $description1 .= ' (' . $license_find->size . ')';
                                                    }

                                                    array_push($amendment_datas, $description1);
                                                }
                                            }
                                        }
                                    } elseif ($amendment_item->type == 'store_sign') {
                                        $amendment_datas = [];
                                        $old_datas = [];
                                        $store_signs = json_decode($amendment_item['data'], true);
                                        $store_signs = json_decode($store_signs, true);
                                        foreach ($store_signs as $store_sign) {
                                            $description2 = '';
                                            $description2 .= 'IKLAN PAPAN TANDA ' . $store_sign['size'] . ' M2';
                                            if (!empty($store_sign['double_side'])) {
                                                $description2 .= ' DUA MUKA';
                                            }
                                            if (!empty($store_sign['description'])) {
                                                $description2 .= ' (' . $store_sign['description'] . ')';
                                            }
                                            array_push($amendment_datas, $description2);
                                        }
                                    } else {
                                        $amendment_datas = json_decode($amendment_item['data'], true);
                                        $old_datas = json_decode($amendment_item['old_data'], true);
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $type[$amendment_item->type] }}</td>
                                    <td>
                                        @foreach($amendment_datas as $value)
                                            {{ $value }} <br><br>
                                        @endforeach
                                    </td>
                                    <td class="text-end">{{ $amendment_item->total_price }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td class="text-end fw-bold" colspan=2>JUMLAH</td>
                                <td class="text-end fw-bold">{{ $amendment->total_price }}</td>
                            </tr>
                        </tfoot>
                    </table>

                <div class="d-grid gap-2">
                    <button class="btn btn-warning" id="btn-delete-amendment" type="button">
                        Klik untuk pilih semula
                    </button>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <a href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no }}" class="btn btn-outline-primary mb-3">
                                <i class="fa fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-grid gap-2">
                            <a class="btn btn-primary w-100" href="{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/document' }}">
                                Seterusnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function () {
        $('#btn-delete-amendment').on('click', function(e) {
            $.ajax({
                url: "{{ url('pematuhan/officer') . '/' . $compliance->id . '/' . $application->ref_no . '/amendment/delete' }}",
                type: 'get',
                success: function(response){
                    location.reload();
                }
            });
        });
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

    @if(empty($amendment))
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
    @endif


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
