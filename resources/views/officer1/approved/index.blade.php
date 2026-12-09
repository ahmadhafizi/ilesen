@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Permit Penjaja (Menunggu Bayaran Penuh)</h5>
                <table id="permit_table" class="table table-striped table-borderless" style="font-size: 70%">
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
        var myTable = $('#permit_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/officer1/permit/approved/data") }}',
                data: function (data) {
                    //
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Company', data: 'name' },
                { sTitle: 'Pemilik', data: 'hawker' },
                { sTitle: 'Aktiviti', data: 'activity' },
                { sTitle: 'Jenis Permit', data: 'permit_type' },
                { sTitle: 'Zone', data: 'zone', className: 'text-end' },
                { sTitle: 'Date Time', data: 'date', className: 'text-end' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@endpush
