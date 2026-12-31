@php
    if ($permit_type->approval_type == 'auto') {
        $total = $permit->total_price;
    } else {
        $total = $permit->status == 'pending' ? 20 : $permit->total_price - $permit->charge_processing;
    }
@endphp
@include('payment.summary')
