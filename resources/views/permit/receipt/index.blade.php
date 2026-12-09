<head>
    <title>MPS i-Lesen</title>
    <link rel="icon" sizes="16x16" href="{{ public_path('/images/logo-sm.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
        }
        @page {
            margin: 0px 0px 0px 0px;
        }
        .bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 794px;
            height: 1123px;
            z-index: -1;
        }
        .header {
            position: fixed;
            top: 0px;   /* match image height */
            left: 0;
            right: 0;
            height: auto;
            text-align: center;
        }
        .footer {
            position: fixed;
            bottom: 0px;   /* match image height */
            left: 0;
            right: 0;
            height: auto;
            text-align: center;
        }
        .header img {
            width: 100%;
            height: auto;
            object-fit: contain; /* DomPDF-safe */
        }
        .footer {
            position: fixed;
            bottom: 0px;   /* match image height */
            left: 0;
            right: 0;
            height: auto;
            text-align: center;
        }
        .footer img {
            width: 100%;
            height: auto;
            object-fit: contain; /* DomPDF-safe */
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div>
        <div class="header">
            <img src="{{ public_path('certificate/header-cert.jpeg') }}">
        </div>
        <div class="w-100 py-3">
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
            <h6 class="text-center"><b>MAMPAN * PROGRESIF * SEJAHTERA</b></h6>
            <br>
            <br>
            <h6 class="text-center"><b>PAYMENT RECEIPT</b></h6>
            <br>
            <table class="table table-bordered" style="padding: 20px; width: 100%; font-size: 14px">
                <thead>
                    <tr>
                        <td colspan=5>{{ ucwords(strtolower($hawker->name)) }}</td>
                    </tr>
                    <tr>
                        <td colspan=5>{{ ucwords(strtolower($permit->name)) }} - {{ ucwords(strtolower($permit->ssm_no)) }}</td>
                    </tr>
                    <tr>
                        <td colspan=5>{{ ucwords(strtolower($address->stress . ' ' . $address->district . ' ' . $address->city . ' ' . $address->postcode)) }}</td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                </thead>
                <thead style="background-color: #dddddd">
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <th>Code</th>
                        <th>Permit Details</th>
                        <th colspan=2>Calculation</th>
                        <th class="text-end">Amount (RM)</th>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    @if($permit->charge_permit > 0.00)
                    <tr>
                        <td>GL001</td>

                        @if ($permit_type->id == 1)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM3</td>
                        @endif

                        @if ($permit_type->id == 2)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x {{ $permit->bilangan_meja }} Meja x {{ $permit->bilangan_bulan * 30 }} Hari x RM3</td>
                        @endif

                        @if ($permit_type->id == 3)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM10</td>
                        @endif

                        @if ($permit_type->id == 4)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM5</td>
                        @endif

                        @if ($permit_type->id == 5)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x {{ $permit->bilangan_hari }} Hari x RM5</td>
                        @endif

                        @if ($permit_type->id == 6)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_hari }} Hari x RM10</td>
                        @endif

                        @if ($permit_type->id == 7)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_meja }} Meja x RM30 x {{ $permit->bilangan_bulan }} Bulan</td>
                        @endif

                        @if ($permit_type->id == 8)
                        @php $saiz_gegantung = explode('-', $permit->saiz_harga_gegantung); @endphp
                        <td>Caj Gegantung</td>
                        <td colspan=2>{{ $permit->bilangan_unit_gegantung }} Unit x RM {{ $saiz_gegantung[1] }} x {{ $permit->bilangan_bulan }} Bulan</td>
                        @endif

                        @if ($permit_type->id == 9)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_bulan }} Bulan x RM60</td>
                        @endif

                        @if ($permit_type->id == 10)
                        <td>Caj Permit</td>
                        <td colspan=2>RM360 bagi tempoh 6 bulan</td>
                        @endif

                        @if ($permit_type->id == 12)
                        <td>Caj Permit</td>
                        <td colspan=2>RM1000 bagi tempoh 6 bulan</td>
                        @endif

                        @if ($permit_type->id == 13)
                        <td>Caj Permit</td>
                        <td colspan=2>RM200 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif

                        <td class="text-end">{{ number_format($permit->charge_permit, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_sticker > 0.00)
                    <tr>
                        <td>GL002</td>
                        <td>Caj Pelekat</td>
                        <td colspan=2>RM2 x {{ @$permit->bilangan_unit_pelekat }} Unit</td>
                        <td class="text-end">{{ number_format($permit->charge_sticker, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_parking > 0.00)
                    <tr>
                        <td>GL003</td>
                        <td>Caj Parking</td>
                        @if($permit_type->id == 1)
                        <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif
                        @if($permit_type->id == 2)
                        <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif
                        @if($permit_type->id == 3)
                        <td colspan=2>RM21 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif
                        @if($permit_type->id == 7)
                        <td colspan=2>RM30 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif
                        @if($permit_type->id == 9)
                        <td colspan=2>RM96 x {{ @$permit->bilangan_bulan }} Bulan</td>
                        @endif
                        <td class="text-end">{{ number_format($permit->charge_parking, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_assistant > 0.00)
                    <tr>
                        <td>GL004</td>
                        <td>Caj Pembantu</td>
                        <td colspan=2>RM50 x {{ @$permit->bilangan_pembantu }} Pembantu</td>
                        <td class="text-end">{{ number_format($permit->charge_assistant, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_khemah > 0.00)
                    <tr>
                        <td>GL007</td>
                        <td>Permit Khemah</td>
                        <td colspan=2>({{ $permit->bilangan_petak }} Petak + 2) x RM5 x {{ $permit->bilangan_hari }} Hari</td>
                        <td class="text-end">{{ number_format($permit->charge_khemah, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_cagaran > 0.00)
                    <tr>
                        <td>GL005</td>
                        <td>Cagaran (Dikembalikan selepas tamat)</td>
                        <td colspan=2></td>
                        <td class="text-end">{{ number_format($permit->charge_cagaran, 2) }}</td>
                    </tr>
                    @endif

                    @if($permit->charge_visualiklan > 0.00)
                    <tr>
                        <td>GL008</td>
                        <td>Caj Visual Iklan</td>
                        <td colspan=2>RM{{ number_format($permit->charge_visualiklan, 2) }} bagi tempoh 6 bulan</td>
                        <td class="text-end">{{ number_format($permit->charge_visualiklan, 2) }}</td>
                    </tr>
                    @endif

                    <tr>
                        <td>GL006</td>
                        <td>Fi Pemprosesan</td>
                        <td colspan=2></td>
                        <td class="text-end">{{ number_format($permit->charge_processing, 2) }}</td>
                    </tr>

                    <tr>
                        <td colspan=5><hr></td>
                    </tr>

                    <tr>
                        <td class="text-end" colspan=4><b>TOTAL PAID</b></td>
                        <td class="text-end"><b>{{ number_format($permit->total_price, 2) }}</b></td>
                    </tr>

                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                </tbody>
                <thead style="background-color: #dddddd">
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <th colspan=2>Reference No</th>
                        <th colspan=2>Description</th>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    @foreach($payments as $payment)
                    <tr>
                        <td>{{ date('d F Y', strtotime($payment->updated_at)) }}</td>
                        <td colspan=2>{{ $payment->ref_no }}</td>
                        <td colspan=2>{{ ucwords($payment->type) }}</td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="footer">
            <img src="{{ public_path('certificate/footer-cert.png') }}">
        </div>
    </div>
</body>
