@extends('layouts.app')

@push('styles')
@include('payment.styles')
@endpush

@php
    $retry_url = $payment->status == 3 ? $payment->retryUrl() : null;
    $states = [
        1 => ['is-success', 'fa-check', 'Payment Successful', 'Thank you for your payment.'],
        3 => ['is-failed', 'fa-xmark', 'Payment Unsuccessful', 'The payment failed and was not completed.'],
        4 => ['is-pending', 'fa-clock', 'Payment Pending Authorization', 'Waiting for payment authorization.'],
    ];
    [$class, $icon, $heading, $message] = $states[$payment->status] ?? ['is-pending', 'fa-clock', 'Payment Pending', 'Your payment is still being processed.'];
@endphp

@section('content')
<div class="checkout">
    <div class="checkout-card">
        <div class="checkout-result">
            <img src="{{ asset('images/v2/ilesen-logo.png') }}" alt="iLesen">
            <div class="checkout-status {{ $class }}"><i class="fa-solid {{ $icon }}"></i></div>
            <h1>{{ $heading }}</h1>
            <p>{{ $message }}</p>
            <strong>RM{{ number_format($payment->amount, 2) }}</strong>
        </div>
        <div class="checkout-body">
            <dl class="checkout-facts">
                <div>
                    <dt>Payment For</dt>
                    <dd>{{ $payment->title() }}</dd>
                </div>
                @if($payment->penalty > 0)
                <div>
                    <dt>Caj Denda Lewat (10%)</dt>
                    <dd>RM{{ number_format($payment->penalty, 2) }} (termasuk dalam jumlah)</dd>
                </div>
                @endif
                <div>
                    <dt>Reference Number</dt>
                    <dd>{{ $payment->ref_no }}</dd>
                </div>
                @if($payment->buyer_bank_name)
                <div>
                    <dt>Payment Method</dt>
                    <dd>{{ $payment->buyer_bank_name }}</dd>
                </div>
                @endif
                <div>
                    <dt>Date and Time</dt>
                    <dd>{{ date('d M Y h:i:s A', strtotime($payment->created_at)) }}</dd>
                </div>
                @if($payment->status == 3 && $payment->status_description)
                <div>
                    <dt>Reason</dt>
                    <dd>{{ $payment->status_description }}</dd>
                </div>
                @endif
            </dl>
            @if($payment->status == 1 && $payment->type == 'permit penjaja processing')
            <p class="checkout-note">Permohonan anda sedang diproses. Caj permit akan dibayar selepas permohonan diluluskan.</p>
            @endif
            <div class="checkout-actions">
                @if($payment->status == 1 && $payment->type != 'permit penjaja processing')
                <a href="{{ url('semakan/lesen') }}" class="btn btn-primary btn-lg">Semak Lesen, Permit &amp; Resit</a>
                @endif
                @if($retry_url)
                <a href="{{ $retry_url }}" class="btn btn-primary btn-lg">Cuba Semula</a>
                @endif
                <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-lg">Laman Utama</a>
            </div>
        </div>
    </div>
</div>
@endsection
