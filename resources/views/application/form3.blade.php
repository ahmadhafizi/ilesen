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
    <form action="{{ url('permohonan/' . $ref_no . '/step3/store') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf

        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step2') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 3/{{ total_step() }}</h1>
                    <h2 class="fw-bold">Sekarang anda akan memasukan maklumat papan tanda perniagaan.</h2>
                </div>
            </div>
        </div>

        @if(count($store_signs) == 0)

        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Jumlah Papan Tanda <b>(Disahkan oleh Dewan Bahasa dan Pustaka)</b></label>
                        <label class="form-label">Pastikan anda ada <b>Kelulusan Dewan Bahasa dan Pustaka</b></label>
                        <select id="jumlah_papan_tanda" class="form-control" required>
                            <option value="">-- Sila Pilih --</option>
                            @for($i = 0; $i <= 10; $i++)
                                @if($clinic_activity)
                                    @if($i > 0)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                    @endif
                                @else
                                <option value="{{ $i }}">{{ $i }}</option>
                                @endif
                            @endfor
                        </select>
                    </div>

                    <div id="papan_tanda_container"></div>

                    <hr>

                    <div class="text-end">
                        <h4>Jumlah Perlu Dibayar:
                            RM <span id="grand_total">0.00</span>
                        </h4>
                    </div>

                    <input type="hidden" id="price" name="price">

                </div>
            </div>
        </div>

        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" type="submit">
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
                                <th>Papan Tanda</th>
                                <th class="text-end">Harga (RM)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; $total_amount = 0; @endphp

                            @foreach($store_signs as $store_sign)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>
                                    Papan Tanda Saiz {{ $store_sign->size }} M2 {{ ($store_sign->double_side) ? '(Dua Muka)' : '' }}
                                    <br>Keterangan : {{ $store_sign->description }}
                                </td>
                                <td class="text-end">{{ $store_sign->price }}</td>
                            </tr>
                            @php
                                $i++;
                                $total_amount += $store_sign->price;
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
                        <button class="btn btn-warning" id="btn-delete-store_sign" type="button">
                            Klik untuk pilih semula
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    Klik untuk langkah ke 4
                </button>
            </div>
        </div>

        @endif

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selectJumlah = document.getElementById('jumlah_papan_tanda');
    const container = document.getElementById('papan_tanda_container');
    const grandTotalDisplay = document.getElementById('grand_total');

    const basePrice = 120;
    const baseMeter = 8;
    const extraPerMeter = 12;

    selectJumlah.addEventListener('change', function () {

        container.innerHTML = '';
        grandTotalDisplay.innerHTML = '0.00';

        let jumlah = parseInt(this.value);
        if (!jumlah) return;

        for (let i = 1; i <= jumlah; i++) {

            let html = `
                <div class="card p-3 mb-3">
                    <h5>Papan Tanda ${i}</h5>

                    <div class="mb-2">
                        <label>Saiz iklan meter persegi</label>
                        <input type="number" step="0.01" min="0"
                            class="form-control meter-input"
                            name="sign[${i}][size]" data-index="${i}" required>
                    </div>

                    <div class="mb-2">
                        <label>Keterangan visual iklan</label>
                        <input type="text"
                            class="form-control"
                            name="sign[${i}][description]" required>
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox"
                            class="form-check-input checkbox-double"
                            data-index="${i}"
                            id="checkbox${i}"
                            name="sign[${i}][double_side]" value="1">
                        <label class="form-check-label" for="checkbox${i}">
                            Adakah Dua Muka?
                        </label>
                    </div>

                    <input type="hidden"
                        name="sign[${i}][price]" id="item_total_${i}">

                    <div>
                        Harga: RM <span class="item-total" id="item_total1_${i}">0.00</span>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', html);
        }

        attachListeners();
    });

    function attachListeners() {

        document.querySelectorAll('.meter-input').forEach(input => {
            input.addEventListener('input', calculateItemPrice);
        });

        document.querySelectorAll('.checkbox-double').forEach(cb => {
            cb.addEventListener('change', calculateItemPrice);
        });
    }

    function calculateItemPrice() {

        let index = this.dataset.index;
        let meterInput = document.querySelector('.meter-input[data-index="' + index + '"]');
        let checkbox = document.getElementById('checkbox' + index);

        let meter = parseFloat(meterInput.value) || 0;
        let price = 0;

        if (meter > 0) {
            if (meter <= baseMeter) {
                price = basePrice;
            } else {
                let extraMeter = meter - baseMeter;
                price = basePrice + (extraMeter * extraPerMeter);
            }

            // ✅ DOUBLE PRICE
            if (checkbox && checkbox.checked) {
                price *= 2;
            }
        }

        document.getElementById('item_total_' + index).value = price.toFixed(2);
        document.getElementById('item_total1_' + index).innerHTML = price.toFixed(2);

        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.item-total').forEach(el => {
            total += parseFloat(el.innerHTML) || 0;
        });

        grandTotalDisplay.innerHTML = total.toFixed(2);
    }

});
</script>

<script>
$(document).ready(function() {
    $('#btn-delete-store_sign').on('click', function() {
        $.get("{{ url('store_sign/delete') . '/' . $ref_no }}", function() {
            location.reload();
        });
    });
});
</script>
@endpush
