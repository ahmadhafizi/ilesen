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
    <form action="{{ url('permohonan/' . $ref_no . '/step8/store') }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold"><a href="{{ url('permohonan/' . $ref_no . '/step7') }}" class="btn btn-primary btn-sm"><i class="fa-solid fa-circle-chevron-left"></i> Kembali</a> Langkah 8/{{ total_step() }}</h1>
                    <h2>Anda akan dimaklumkan jumlah caj yang perlu dibayar kepada MPS.</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card mb-3">
                <div class="card-header bg-primary"></div>
                <div class="card-body">
                    <h1 class="fw-bold mb-3">Lesen Perniagaan</h1>
                    <table class="table table-borderless mb-3">
                        <thead>
                            <tr>
                                <td>No.</td>
                                <td>Nama</td>
                                <td class="text-end">Harga (RM)</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Caj Lesen Premis</td>
                                <td class="text-end">{{ number_format($license_price, 2) }}</td>
                            </tr>
                            @if(!empty($cagaran_price))
                            <tr>
                                <td>1.1</td>
                                <td>Cagaran</td>
                                <td class="text-end">{{ number_format($cagaran_price, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td>2</td>
                                <td>Papan Tanda Iklan</td>
                                <td class="text-end">{{ number_format($store_sign_price, 2) }}</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Fi Memproses Permohonan</td>
                                <td class="text-end">{{ number_format($fee, 2) }}</td>
                            </tr>
                            <tr class="table-success">
                                <td></td>
                                <td class="fw-bold">Jumlah</td>
                                <td class="fw-bold text-end">{{ number_format($total_price, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <h2 class="text-danger">Selepas klik "BUAT BAYARAN", anda tidak dibenarkan membuat sebarang pertukaran maklumat permohonan</h2>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-8 offset-md-2">
            <div class="d-grid gap-2">
                <button class="btn btn-primary" id="btn-submit" type="submit">
                    BUAT BAYARAN
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
</script>
@endpush
