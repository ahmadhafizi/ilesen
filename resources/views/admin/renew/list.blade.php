@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Pembaharuan</h5>
                <table id="renew_table" class="table table-striped table-borderless">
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
        var myTable = $('#renew_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/admin/renew/data") }}',
                data: function (data) {
                    //
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                // { sTitle: 'Reference No.', data: 'ref_no' },
                { sTitle: 'Company Name', data: 'name' },
                // { sTitle: 'Status', data: 'status', className: 'text-end' },
                { sTitle: 'Harga (RM)', data: 'total_price', className: 'text-end' },
                { sTitle: 'Tarikh Tamat', data: 'expiration_date', className: 'text-end' },
                { sTitle: 'Date Time', data: 'date', className: 'text-end' },
                // { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@endpush
