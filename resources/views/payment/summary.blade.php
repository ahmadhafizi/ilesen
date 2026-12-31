@extends('layouts.app')

@push('styles')
@include('payment.styles')
@endpush

@section('content')
<form action="{{ $action }}" method="post" class="checkout">
    @csrf
    <div class="checkout-card">
        <div class="checkout-head">
            <img src="{{ asset('images/v2/ilesen-logo.png') }}" alt="iLesen">
            <div>
                <small>Payment Summary</small>
                <h1>{{ $details['Bayaran Untuk'] }}</h1>
            </div>
        </div>
        <div class="checkout-body">
            <dl class="checkout-details">
                @foreach(collect($details)->except('Bayaran Untuk') as $label => $value)
                <div>
                    <dt>{{ $label }}</dt>
                    <dd>{{ $value }}</dd>
                </div>
                @endforeach
            </dl>

            <h2>Butiran Bayaran</h2>
            @foreach($items as $item)
            <div class="checkout-item">
                <div class="checkout-row">
                    <span>{{ $item['name'] }}</span>
                    <span>RM{{ number_format($item['amount'], 2) }}</span>
                </div>
                @foreach($item['lines'] ?? [] as $line)
                <div class="checkout-row checkout-line">
                    <span>{{ $line['name'] }}</span>
                    <span>{{ $line['amount'] === null ? '' : 'RM' . number_format($line['amount'], 2) }}</span>
                </div>
                @endforeach
            </div>
            @endforeach
            <div class="checkout-total">
                <span>Total</span>
                <strong>RM{{ number_format($total, 2) }}</strong>
            </div>
            @if(!empty($note))
            <p class="checkout-note">{{ $note }}</p>
            @endif

            <div class="checkout-pay">
                <h2>Select Payment Method</h2>
                <div class="checkout-methods">
                    <div>
                        <input type="radio" class="btn-check" name="bank_channel" value="01" id="channel_fpx" autocomplete="off" checked>
                        <label for="channel_fpx"><i class="fa-solid fa-building-columns"></i> Bank Online Transfer</label>
                    </div>
                    <div>
                        <input type="radio" class="btn-check" name="bank_channel" value="05" id="channel_card" autocomplete="off">
                        <label for="channel_card"><i class="fa-solid fa-credit-card"></i> Credit or Debit Card</label>
                    </div>
                </div>
                <div id="bank_select" class="mb-4">
                    <label for="bank_id" class="form-label fw-bold">Select Bank</label>
                    <select id="bank_id" name="bank_id" class="form-select">
                        @if($test)
                        <option value="TEST0021">SBI Bank A (TEST)</option>
                        <option value="TEST0022">SBI Bank B (TEST)</option>
                        <option value="TEST0023">SBI Bank C (TEST)</option>
                        @endif
                        @foreach($banks ?? [] as $bank)
                        <option value="{{ $bank->CODE }}">{{ $bank->NAME }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-lg btn-submit" type="submit" name="pay" value="paynow">Pay Now</button>
                    @if(!empty($pay_later))
                    <button class="btn btn-outline-secondary btn-lg" type="submit" name="pay" value="paylater">Pay Later</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function toggleBank() {
        $('#bank_select').toggleClass('d-none', $('#channel_card').is(':checked'));
    }
    $('input[name="bank_channel"]').on('change', toggleBank);
    $(window).on('pageshow', toggleBank);
</script>
@endpush
