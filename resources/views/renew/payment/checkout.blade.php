@extends('layouts.app')

@push('styles')
<style>
</style>
@endpush

@section('content')
<div class="container">
    <br>
    <form action="{{ @$action }}" method="post" class="row mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card" style="border-radius: 30px">
                <div class="card-body">
                    <div class="container">
                        <table class="table table-borderless">
                            <tr>
                                <td colspan=2><h2>Payment Summary</h2><br></td>
                            </tr>
                            @foreach($licenses_info_array as $license_info)
                            @if($license_info['amount'] > 0.00)
                            <tr>
                                <td>{{ $license_info['desc'] }}</td>
                                <td class="text-end">{{ $license_info['amount'] }}</td>
                            </tr>
                            @endif
                            @endforeach
                            @if(!empty($extension))
                            <tr>
                                <td colspan=2><hr></td>
                            </tr>
                            <tr>
                                <td>Jumlah Aktiviti &amp; Papan Tanda</td>
                                <td class="text-end">{{ number_format($license_subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td>Caj Lanjut Tempoh (30%)</td>
                                <td class="text-end">{{ number_format($extension_amount, 2) }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td colspan=2><hr></td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td class="text-end fw-bold"><h2>RM{{ number_format($amount, 2) }}</h2></td>
                            </tr>
                        </table>
                        <hr>
                        <div class="mb-3 row">
                            <label class="col-sm-4 col-form-label fw-bold">Select Payment Method</label>
                            <div class="col-sm-8">
                                <div class="d-grid gap-2 mb-3">
                                    <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                                        <input type="radio" class="btn-check btn-fpx" name="bank_channel" value="01" id="btnradio2" autocomplete="off" checked>
                                        <label class="btn btn-outline-primary" for="btnradio2"><i class="fa-solid fa-building-columns"></i> | Bank Online Transfer</label>

                                        <input type="radio" class="btn-check btn-mpgs" name="bank_channel" value="05" id="btnradio1" autocomplete="off">
                                        <label class="btn btn-outline-primary" for="btnradio1"><i class="fa-solid fa-money-check"></i> | Credit or Debit Card</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="bank_select" class="mb-3 row">
                            <label for="bank_id" class="col-sm-4 col-form-label fw-bold">Select Bank</label>
                            <div class="col-sm-8">
                                <select id="bank_id" name="bank_id" class="form-control text-center">
                                    @if($test)
                                    <option value="TEST0021">SBI Bank A (TEST)</option>
                                    <option value="TEST0022">SBI Bank B (TEST)</option>
                                    <option value="TEST0023">SBI Bank C (TEST)</option>
                                    @endif
                                    @forelse($banks as $bank)
                                    <option value="{{ $bank->CODE }}">{{ $bank->NAME }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg" type="submit" name="pay" value="paynow">
                                Pay Now
                            </button>
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('.btn-fpx').click(function(e) {
        Swal.fire({
            text: "Pembayaran Bank Online Transfer",
            icon: "success",
            allowOutsideClick: true,
            showConfirmButton: false,
            timer: 1000
        });
        if($("#bank_select").hasClass("d-none")){
            $('#bank_select').removeClass('d-none');
        }
    });
    $('.btn-mpgs').click(function(e) {
        Swal.fire({
            text: "Pembayaran Credit or Debit Card",
            icon: "success",
            allowOutsideClick: true,
            showConfirmButton: false,
            timer: 1000
        });
        if(!$("#bank_select").hasClass("d-none")){
            $('#bank_select').addClass('d-none');
        }
    });
</script>
@endpush
