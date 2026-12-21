@extends('layouts.app')

@push('styles')
<style>
    * {
        font-size: 100% !important;
    }
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold text-center">{{ $title ?? 'PEMBAHARUAN LESEN PERNIAGAAN' }}</h1>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary header-1"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Sila masukkan nombor SSM anda seperti yang tertera pada sijil lesen anda dan klik butang ‘SEARCH’.</h1>
                    <input type="text" class="form-control mb-3" id="input-ssm" placeholder="No. SSM (Contoh: 123456-A)">
                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-primary" id="btn-search">
                            SEARCH
                        </button>
                    </div>
                    <hr>
                    <table id="application_table" class="table table-striped table-borderless">
                        <thead class="table-primary" style="--cui-table-bg: #5046e5 !important; --cui-table-color: white !important"></thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        $('#btn-search').on('click', function () {
            myTable.ajax.reload();
        });
        var myTable = $('#application_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Ptip',
            ajax: {
                url: '{{ $data_url ?? url("/pembaharuan/list/data") }}',
                data: function (data) {
                    data.ssm = $('#input-ssm').val();
                },
            },
            columns: [
                // { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                // { sTitle: 'Reference No.', data: 'ref_no' },
                { sTitle: 'Perniagaan', data: 'company', width: '40%' },
                { sTitle: 'Alamat Premis', data: 'address', width: '40%' },
                { sTitle: '', data: 'detail', width: '20%' },
            ],
        });
        $('#application_table').on('xhr.dt', function (e, settings, json) {
            if ($('#input-ssm').val() != '') {
                if (json.recordsFiltered > 0) {
                    Toast.fire({
                        icon: 'success',
                        title: 'Berjaya dijumpai'
                    });
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: 'Tiada rekod maklumat'
                    });
                }
            }
        });
    });
</script>
@endpush
