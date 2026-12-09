@extends('layouts.master')

@push('styles')
<style>
    /* .form-select {
        width: 115%
    } */
</style>
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-body mx-2 overflow-auto">
                <h5>Senarai Permit Penjaja (Permohonan Baharu)</h5>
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
            autoWidth: false,
            ajax: {
                url: '{{ url("/officer1/permit/processing/data") }}',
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
            columnDefs: [
                { targets: 5, width: '70px' }
            ]
        });
    });
    $(document).on('change', '.zone-select', function () {
        let select = $(this);

        let address_id = select.data('address-id');
        let zone = select.val();

        $.ajax({
            url: '{{ url("/officer1/change_zone") }}',
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                address_id: address_id,
                zone: zone
            },
            beforeSend: function () {
                select.prop('disabled', true);
            },
            success: function (response) {
                Swal.fire({
                    text: response.message,
                    icon: "success",
                    allowOutsideClick: true, showConfirmButton: false, timer: 2000
                });
            },
            error: function (err) {
                Swal.fire({
                    text: 'Sorry Please Try Again',
                    icon: "error",
                    allowOutsideClick: true, showConfirmButton: false, timer: 2000
                });
                $('#application_table').DataTable().ajax.reload(null, false);
            },
            complete: function () {
                select.prop('disabled', false);
            }
        });
    });
</script>
@endpush
