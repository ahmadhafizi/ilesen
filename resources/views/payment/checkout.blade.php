@php
    $items = [['name' => 'Caj Lesen Premis', 'amount' => $license_price, 'lines' => $activity_lines]];
    if (!empty($cagaran_price)) {
        $items[] = ['name' => 'Cagaran', 'amount' => $cagaran_price];
    }
    $items[] = ['name' => 'Papan Tanda Iklan', 'amount' => $store_sign_price, 'lines' => $sign_lines];
    $items[] = ['name' => 'Fi Memproses Permohonan', 'amount' => $fee];
    if (!empty($deduct)) {
        $items[] = ['name' => 'Bayaran Terdahulu', 'amount' => -$deduct];
    }
@endphp
@include('payment.summary', ['total' => $total_price, 'pay_later' => true])
