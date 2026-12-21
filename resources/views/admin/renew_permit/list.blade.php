@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 col-md-6 offset-md-6 mb-3">
        <select class="form-select w-100" onChange="window.location.href=this.value">
            <option value="{{ url('admin/renew_permit/list') }}">Semua Permit</option>
            @foreach($permit_types as $permit_type)
            <option value="{{ url('admin/renew_permit/list') . '?permit_type_id=' . $permit_type->id }}" {{ (!empty($permit_type_id) && $permit_type_id == $permit_type->id) ? 'selected' : '' }}>{{ $permit_type->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Pembaharuan Permit Penjaja</h5>
                <table id="renew_permit_table" class="table table-striped table-borderless" style="font-size: 70%">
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
        $('#renew_permit_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/admin/renew_permit/data") }}',
                data: function (data) {
                    data.permit_type_id = '{{ $permit_type_id }}';
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Permit', data: 'name' },
                { sTitle: 'Pemilik', data: 'hawker' },
                { sTitle: 'Jenis Permit', data: 'permit_type' },
                { sTitle: 'Harga (RM)', data: 'total_price', className: 'text-end' },
                { sTitle: 'Tempoh Permit', data: 'period', className: 'text-center' },
                { sTitle: 'Date Time', data: 'date', className: 'text-end' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@endpush
