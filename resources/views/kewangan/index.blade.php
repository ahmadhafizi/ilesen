@extends('layouts.master')

@push('styles')
<style>
    .status-card {
        color: inherit;
        text-decoration: none;
        border: 0;
        transition: transform .15s;
    }
    .status-card:hover {
        transform: translateY(-3px);
    }
    .status-card.active {
        background-color: var(--status-tint);
    }
    .status-semua {
        --status-tint: #E0F2FE;
    }
    .status-dihantar {
        --status-tint: #DCFCE7;
    }
    .status-belum {
        --status-tint: #FFEDD5;
    }
    #payment_table .col-reason {
        min-width: 140px;
    }
    #payment_table th,
    #payment_table td {
        padding-left: 6px;
        padding-right: 6px;
    }
    #payment_table th:last-child,
    #payment_table td:last-child {
        position: sticky;
        right: -1px;
    }
    #payment_table td:last-child {
        background-color: #fff;
    }
    .mps-data {
        min-width: 165px;
        max-width: 280px;
        max-height: 170px;
        overflow-y: auto;
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    @foreach(['semua' => 'Semua Bayaran', 'dihantar' => 'Sudah Dihantar ke MPS', 'belum' => 'Belum Dihantar ke MPS'] as $key => $label)
    @php
        $value = $key == 'semua' ? null : $key;
        $query = http_build_query(array_filter(['status' => $value, 'jenis' => $jenis, 'dari' => $dari, 'hingga' => $hingga]));
    @endphp
    <div class="col-12 col-md-4 mb-3">
        <a class="card shadow h-100 status-card status-{{ $key }} {{ $status === $value ? 'active' : '' }}" href="{{ url('kewangan/home') . ($query ? '?' . $query : '') }}" @if($status === $value) aria-current="true" @endif>
            <div class="card-body">
                <div class="text-secondary">{{ $label }}</div>
                <div class="fs-4 fw-bold">RM {{ number_format($totals[$key]['amount'], 2) }}</div>
                <div class="small">{{ number_format($totals[$key]['count']) }} bayaran</div>
            </div>
        </a>
    </div>
    @endforeach
    <div class="col-12 col-md-4 mb-3">
        <div class="input-group">
            <label class="input-group-text" for="dari">Dari</label>
            <input type="date" id="dari" class="form-control payment-date" value="{{ $dari }}">
        </div>
    </div>
    <div class="col-12 col-md-4 mb-3">
        <div class="input-group">
            <label class="input-group-text" for="hingga">Hingga</label>
            <input type="date" id="hingga" class="form-control payment-date" value="{{ $hingga }}">
        </div>
    </div>
    <div class="col-12 col-md-4 mb-3 d-flex gap-2">
        <button type="button" id="filter-date" class="btn btn-primary text-white flex-fill text-nowrap">Tapis Tarikh</button>
        @if($dari || $hingga)
        <button type="button" id="clear-date" class="btn btn-outline-secondary flex-fill text-nowrap">Kosongkan Tarikh</button>
        @endif
    </div>
    <div class="col-12 col-md-4 mb-3">
        <select id="status" class="form-select w-100 payment-filter" aria-label="Status MPS">
            <option value="">Semua Status MPS</option>
            <option value="dihantar" {{ $status === 'dihantar' ? 'selected' : '' }}>Sudah Dihantar ke MPS</option>
            <option value="belum" {{ $status === 'belum' ? 'selected' : '' }}>Belum Dihantar ke MPS</option>
            <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu MPS (Rekod Manual)</option>
        </select>
    </div>
    <div class="col-12 col-md-4 mb-3">
        <select id="jenis" class="form-select w-100 payment-filter" aria-label="Jenis Bayaran">
            <option value="">Semua Jenis Bayaran</option>
            @foreach($types as $value => $label)
            <option value="{{ $value }}" {{ $jenis === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 col-md-4 mb-3">
        <button type="button" id="excel" class="btn btn-success text-white w-100 text-nowrap">Download Excel</button>
    </div>
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2">
                <h5>Senarai Bayaran</h5>
                <div class="overflow-auto">
                <table id="payment_table" class="table table-striped table-borderless" style="font-size: 70%; width: 100%">
                    <thead class="table-dark"></thead>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        var status = @json($status);
        var jenis = @json($jenis);
        var dari = @json($dari);
        var hingga = @json($hingga);

        function pageUrl(path, dates, search) {
            var params = new URLSearchParams();
            if ($('#status').val()) params.set('status', $('#status').val());
            if ($('#jenis').val()) params.set('jenis', $('#jenis').val());
            if (dates[0]) params.set('dari', dates[0]);
            if (dates[1]) params.set('hingga', dates[1]);
            if (search) params.set('cari', search);
            return path + (params.toString() ? '?' + params.toString() : '');
        }

        function reload(dates) {
            window.location.href = pageUrl('{{ url("kewangan/home") }}', dates);
        }

        function reloadWithDates() {
            reload([$('#dari').val(), $('#hingga').val()]);
        }

        $('.payment-filter').on('change', reloadWithDates);
        $('#filter-date').on('click', reloadWithDates);
        $('.payment-date').on('keydown', function (event) {
            if (event.key === 'Enter') reloadWithDates();
        });
        $('#clear-date').on('click', function () {
            reload([]);
        });

        $('#excel').on('click', function () {
            var button = $(this).prop('disabled', true).text('Sila tunggu...');
            fetch(pageUrl('{{ url("kewangan/bayaran/excel") }}', [dari, hingga], table.search())).then(function (response) {
                var name = (response.headers.get('Content-Disposition') || '').match(/filename="?([^";]+\.xlsx)/);
                if (!response.ok || !name) throw new Error();
                return response.blob().then(function (blob) {
                    var link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = name[1];
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    setTimeout(function () { URL.revokeObjectURL(link.href); }, 10000);
                });
            }).catch(function () {
                Swal.fire({ icon: 'error', title: 'Excel gagal dimuat turun', text: 'Muat semula halaman dan cuba lagi.' });
            }).then(function () {
                button.prop('disabled', false).text('Download Excel');
            });
        });

        var table = $('#payment_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            searchDelay: 500,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/kewangan/bayaran/data") }}',
                data: function (data) {
                    data.status = status;
                    data.jenis = jenis;
                    data.dari = dari;
                    data.hingga = hingga;
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Tarikh Bayaran', data: 'date' },
                { sTitle: 'No Rujukan', data: 'ref_no' },
                { sTitle: 'Pembayar', data: 'payer' },
                { sTitle: 'Jenis Bayaran', data: 'jenis' },
                { sTitle: 'No Resit', data: 'receipt' },
                { sTitle: 'Jumlah (RM)', data: 'total', className: 'text-end' },
                { sTitle: 'Status MPS', data: 'mps', className: 'text-center' },
                { sTitle: 'Sebab Belum Dihantar', data: 'reason', className: 'col-reason' },
                { sTitle: 'Data MPS', data: 'data' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@include('kewangan.send')
@endpush
