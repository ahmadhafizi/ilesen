@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-6 offset-md-6 mb-3">
        <select class="form-select w-100" onChange="window.location.href=this.value">
            <option value="{{ url('admin/renew/list') }}">Semua Pembaharuan &amp; Lanjut Tempoh</option>
            @foreach($filters as $value => $label)
            <option value="{{ url('admin/renew/list') . '?jenis=' . $value }}" {{ $jenis === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Pembaharuan &amp; Lanjut Tempoh Lesen</h5>
                <table id="renew_table" class="table table-striped table-borderless" style="font-size: 70%">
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
        $('#renew_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/admin/renew/data") }}',
                data: function (data) {
                    data.jenis = '{{ $jenis }}';
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Jenis', data: 'jenis' },
                { sTitle: 'Perniagaan', data: 'name' },
                { sTitle: 'Pemohon', data: 'requestor' },
                { sTitle: 'Dibayar (RM)', data: 'paid', className: 'text-end' },
                { sTitle: 'Tempoh Lesen', data: 'expiration_date', className: 'text-center' },
                { sTitle: 'Date Time', data: 'date', className: 'text-end' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@endpush
