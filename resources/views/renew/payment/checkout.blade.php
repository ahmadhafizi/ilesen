@php
    $lines = $licenses_info_array->where('amount', '>', 0)->map(function ($line) {
        return ['name' => $line['desc'], 'amount' => $line['amount']];
    });
    if (empty($extension)) {
        $items = $lines;
    } else {
        $items = [
            ['name' => 'Caj Lanjut Tempoh (30% daripada RM' . number_format($license_subtotal, 2) . ')', 'amount' => $extension_amount, 'lines' => $lines],
        ];
    }
@endphp
@include('payment.summary', ['total' => $amount])
