@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="container">
    <br>
    <div class="row mb-3">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h6 class="fw-bold text-center">PEMBAHARUAN PERMIT PENJAJA</h6>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h6 class="fw-bold">Senarai Permit Yang Layak untuk Pembaharuan:</h6>
                    <ol>
                        <li>Permit Individu Meja Lipat / Kereta Tolak / Kaki Lima</li>
                        <li>Permit Penjaja Statik</li>
                        <li>Permit Meja / Kerusi</li>
                        <li>Permit IKS (Industri Kecil Sederhana)</li>
                        <li>Permit Food Truck / Penjaja Beredar</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Sila masukkan nombor IC anda seperti yang tertera pada permit penjaja dan klik butang ‘SEARCH’.</h6>
                    <input type="text" class="form-control mb-3" id="input-ic" placeholder="No. IC (Contoh: 961234567891)" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                    <div class="d-grid gap-2 mb-3">
                        <button class="btn btn-primary" id="btn-search">
                            SEARCH
                        </button>
                    </div>
                    <hr>
                    <table id="permit_table" class="table table-striped table-borderless" style="font-size: 80%">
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
        var myTable = $('#permit_table').DataTable({
            responsive: true,
            ordering: false,
            searching: true,
            serverSide: true,
            pageLength: 20,
            dom: 'Ptip',
            ajax: {
                url: '{{ url("/permit/pembaharuan/list/data") }}',
                data: function (data) {
                    data.ic = $('#input-ic').val();
                },
            },
            columns: [
                { sTitle: 'No', data: 'DT_RowIndex', className: 'text-center' },
                { sTitle: 'Company', data: 'name' },
                { sTitle: 'Pemilik', data: 'hawker' },
                { sTitle: 'Aktiviti', data: 'activity' },
                { sTitle: 'Jenis Permit', data: 'permit_type' },
                { sTitle: 'Alamat', data: 'address', className: 'text-end' },
                { sTitle: 'Tarikh Tempoh', data: 'date', className: 'text-end' },
                { sTitle: '', data: 'detail' },
            ],
        });
        $('#permit_table').on('xhr.dt', function (e, settings, json) {
            if ($('#input-ic').val() != '') {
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
