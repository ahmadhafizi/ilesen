@extends('layouts.master')

@push('styles')
@endpush

@section('content')
<div class="row mb-3">
    <div class="col-12 mb-3">
        <div class="card shadow">
            <div class="card-header bg-primary"></div>
            <div class="card-body mx-2 overflow-auto">
                <h5>Pematuhan Diaudit</h5>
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
                url: '{{ url("/officer/audited/data") }}',
                data: function (data) {
                    //
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                // { sTitle: 'Reference No.', data: 'ref_no' },
                { sTitle: 'Peniaga', data: 'name' },
                { sTitle: 'Alamat/Phone', data: 'address' },
                { sTitle: 'Zone', data: 'zone' },
                { sTitle: 'Date Time', data: 'date' },
                { sTitle: 'Markah', data: 'score' },
                { sTitle: 'Pembayaran Pindaan', data: 'amendment' },
                { sTitle: '', data: 'detail' },
                { sTitle: '', data: 'feedback' },
                { sTitle: '', data: 'complete' },
                { sTitle: '', data: 'cancel' },
            ],
        });
        $('#application_table').on('click', '.btn-complete', function(e) {
            var r = confirm("Anda pasti untuk beri KELULUSAN LESEN PENUH? Tekan 'OK' untuk meneruskan.");
            if (r == true) {
            } else {
                e.preventDefault();
            }
        })
        $('#application_table').on('click', '.btn-cancel', function(e) {
            e.preventDefault();
            var reason = prompt("Anda pasti untuk BATALKAN LESEN? Sila nyatakan alasan pembatalan (maksimum 80 aksara).");
            if (reason === null) {
                return;
            }
            if (!reason.trim()) {
                alert('Sila nyatakan alasan pembatalan lesen.');
                return;
            }
            $('<form>', { method: 'POST', action: $(this).attr('href') })
                .append($('<input>', { type: 'hidden', name: '_token', value: '{{ csrf_token() }}' }))
                .append($('<input>', { type: 'hidden', name: 'cancellation_reason', value: reason.trim() }))
                .appendTo('body')
                .submit();
        })
    });
</script>
@endpush
