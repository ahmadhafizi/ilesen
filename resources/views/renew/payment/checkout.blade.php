@php
    $lines = $licenses_info_array->where('amount', '>', 0)->map(function ($line) {
        return ['name' => $line['desc'], 'amount' => $line['amount']];
    });
    if (empty($extension)) {
        $items = $lines;
        if (!empty($penalty)) {
            $items = $lines->push(['name' => 'Caj Denda Lewat (10% daripada RM' . number_format($amount - $penalty, 2) . ')', 'amount' => $penalty]);
            $note  = 'Caj denda dikenakan kerana lesen telah tamat pada ' . date('d/m/Y', strtotime($application->expiration_date)) . '.';
        }
    } else {
        $items = [
            ['name' => 'Caj Lanjut Tempoh (30% daripada RM' . number_format($license_subtotal, 2) . ')', 'amount' => $extension_amount, 'lines' => $lines],
        ];
    }
@endphp
@include('payment.summary', ['total' => $amount, 'note' => $note ?? null])
