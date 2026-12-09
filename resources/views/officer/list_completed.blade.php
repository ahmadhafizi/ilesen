@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5>Pematuhan Selesai</h5>
                <table id="application_table" class="table table-striped table-borderless">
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
        var myTable = $('#application_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/officer/completed/data") }}',
                data: function (data) {
                    //
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                // { sTitle: 'Reference No.', data: 'ref_no' },
                { sTitle: 'Status', data: 'status' },
                { sTitle: 'Peniaga', data: 'name' },
                { sTitle: 'Alamat/Phone', data: 'address' },
                { sTitle: 'Zone', data: 'zone' },
                { sTitle: 'Date Time', data: 'date' },
                { sTitle: 'Markah', data: 'score' },
                { sTitle: '', data: 'detail' },
            ],
        });
    });
</script>
@endpush
