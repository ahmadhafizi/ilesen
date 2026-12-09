@extends('layouts.app')

@push('styles')
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <br>
            <div class="card shadow mb-3">
                <div class="card-header bg-success"></div>
                <div class="card-body text-center">
                    @if($payment->status == 1)
                    <i class="fa-solid fa-circle-check fa-2xl text-success"></i>
                    <br><br>
                    <h1>Payment Successful</h1>
                    <span>Thank you for your payment.</span>

                    @elseif($payment->status == 3)
                    <i class="fa-solid fa-circle-xmark fa-2xl text-danger"></i>
                    <br><br>
                    <h1>Payment Unsuccessful</h1>
                    <span>The payment failed and was not completed.</span>

                    @elseif($payment->status == 4)
                    <i class="fa-solid fa-circle-exclamation fa-2xl text-danger"></i>
                    <br><br>
                    <h1>Payment Pending Authorization</h1>
                    <span>Waiting for payment authorization.</span>

                    @else
                    <i class="fa-solid fa-circle-exclamation fa-2xl text-danger"></i>
                    <br><br>
                    <h1>Payment Pending</h1>
                    <span>Your payment is still being processed.</span>
                    @endif
                    <hr>
                    <div class="row mx-0">
                        <div class="col-6 mb-3 text-start"><span>Reference Number:</span></div>
                        <div class="col-6 mb-3 text-end"><span>{{ @$payment->ref_no }}</span></div>
                        <div class="col-6 mb-3 text-start"><span>Payment For:</span></div>
                        <div class="col-6 mb-3 text-end"><span>{{ ucwords(@$payment->type) }}</span></div>
                        <div class="col-6 mb-3 text-start"><span>Amount:</span></div>
                        <div class="col-6 mb-3 text-end"><span>RM {{ number_format(@$payment->amount, 2) }}</span></div>
                        <div class="col-6 mb-3 text-start"><span>Payment Method:</span></div>
                        <div class="col-6 mb-3 text-end"><span>{{ @$payment->buyer_bank_name }}</span></div>
                        <div class="col-6 mb-3 text-start"><span>Date and Time:</span></div>
                        <div class="col-6 mb-3 text-end"><span>{{ date('d M Y h:i:s A', strtotime($payment->created_at)) }}</h5></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
