@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <div class="row mb-3">
                    <div class="col"><h5>Pematuhan Diterima</h5></div>
                    <div class="col text-end">
                        <label for="">Lihat: </label>
                        <div class="btn-group">
                            @if($show == 'all')
                            <a class="btn btn-outline-primary" href="{{ url('officer/kakilima') . '?show=zone' }}">By Zone</a>
                            <a class="btn btn-primary" href="{{ url('officer/kakilima') . '?show=all' }}">Semua</a>
                            @else
                            <a class="btn btn-primary" href="{{ url('officer/kakilima') . '?show=zone' }}">By Zone</a>
                            <a class="btn btn-outline-primary" href="{{ url('officer/kakilima') . '?show=all' }}">Semua</a>
                            @endif
                        </div>
                    </div>
                </div>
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
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        let select_view = $('input[name="select_view"]:checked').val();
        var myTable = $('#application_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Pftip',
            ajax: {
                url: '{{ url("/officer/kakilima/data") }}',
                data: function (data) {
                    data.select_view = '{{ $show }}';
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center', width: '3%' },
                // { sTitle: 'Reference No.', data: 'ref_no' },
                { sTitle: 'Peniaga', data: 'name', width: '25%' },
                { sTitle: 'Alamat/Phone', data: 'address', width: '40%' },
                { sTitle: 'Zone', data: 'zone', width: '12%' },
                { sTitle: 'Date Time', data: 'date', width: '10%' },
                { sTitle: '', data: 'detail', width: '10%' },
            ],
        });
    });

    $(document).on('change', '.zone-select', function () {
        let select = $(this);

        let address_id = select.data('address-id');
        let zone = select.val();

        $.ajax({
            url: '{{ url("/officer/change_zone") }}',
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
