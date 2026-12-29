@extends('layouts.master')

@push('styles')
<style>
    .status-card {
        color: inherit;
        text-decoration: none;
        border: 2px solid transparent;
    }
    .status-card.active {
        border-color: #0284C7;
    }
</style>
@endpush

@section('content')
<div class="row mb-3">
    @foreach(['semua' => 'Semua Bayaran', 'dihantar' => 'Sudah Dihantar ke MPS', 'belum' => 'Belum Dihantar ke MPS'] as $key => $label)
    @php
        $value = $key == 'semua' ? null : $key;
        $query = http_build_query(array_filter(['status' => $value, 'jenis' => $jenis]));
    @endphp
    <div class="col-12 col-md-4 mb-3">
        <a class="card shadow h-100 status-card {{ $status === $value ? 'active' : '' }}" href="{{ url('kewangan/home') . ($query ? '?' . $query : '') }}" @if($status === $value) aria-current="true" @endif>
            <div class="card-body">
                <div class="text-secondary">{{ $label }}</div>
                <div class="fs-4 fw-bold">RM {{ number_format($totals[$key]['amount'], 2) }}</div>
                <div class="small">{{ number_format($totals[$key]['count']) }} bayaran</div>
            </div>
        </a>
    </div>
    @endforeach
    <div class="col-12 col-md-6 offset-md-6 mb-3">
        <select id="jenis" class="form-select w-100" aria-label="Jenis Bayaran">
            <option value="">Semua Jenis Bayaran</option>
            @foreach($types as $value => $label)
            <option value="{{ $value }}" {{ $jenis === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Bayaran</h5>
                <table id="payment_table" class="table table-striped table-borderless" style="font-size: 70%; width: 100%">
                    <thead class="table-dark"></thead>
                </table>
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

        $('#jenis').on('change', function () {
            var params = new URLSearchParams();
            if (status) params.set('status', status);
            if (this.value) params.set('jenis', this.value);
            window.location.href = '{{ url("kewangan/home") }}' + (params.toString() ? '?' + params.toString() : '');
        });

        $('#payment_table').DataTable({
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
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Tarikh Bayaran', data: 'date', className: 'text-nowrap' },
                { sTitle: 'No Rujukan', data: 'ref_no' },
                { sTitle: 'Pembayar', data: 'payer' },
                { sTitle: 'Jenis Bayaran', data: 'jenis' },
                { sTitle: 'No Resit', data: 'receipt' },
                { sTitle: 'Jumlah (RM)', data: 'total', className: 'text-end' },
                { sTitle: 'Status MPS', data: 'mps', className: 'text-center' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@include('kewangan.send')
@endpush
