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
                        <td>Nama:</td>
                        <td>{{ ucwords(strtoupper($requestor->name)) }}</td>
                        <td></td>
                        <td>Receipt No:</td>
                        <td>{{ $payment->ref_no }}</td>
                    </tr>
                    <tr>
                        <td>Phone:</td>
                        <td>{{ @$requestor->phone }}</td>
                        <td></td>
                        <td>Payment For:</td>
                        <td>{{ strtoupper($payment->type) }}</td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td>{{ @$requestor->email }}</td>
                        <td></td>
                        <td>Date/Time</td>
                        <td>{{ date('d F Y', strtotime($payment->created_at)) }}</td>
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
                        <th colspan=4>Payment Info</th>
                        <th class="text-end">Amount (RM)</th>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan=4>Caj Lesen Premis</td>
                        <td class="text-end">RM{{ $license_price }}</td>
                    </tr>
                    @if(!empty($cagaran_price))
                    <tr>
                        <td colspan=4>Cagaran</td>
                        <td class="text-end">RM{{ $cagaran_price }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan=4>Papan Tanda Iklan</td>
                        <td class="text-end">RM{{ $store_sign_price }}</td>
                    </tr>
                    <tr>
                        <td colspan=4>Fi Memproses Permohonan</td>
                        <td class="text-end">RM{{ $fee }}</td>
                    </tr>
                    <tr>
                        <td colspan=5><hr></td>
                    </tr>
                    <tr>
                        <td class="text-end" colspan=4><b>TOTAL PAID</b></td>
                        <td class="text-end"><b>{{ number_format($total_price, 2) }}</b></td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <td colspan=5><br></td>
                    </tr>
                    <tr>
                        <td colspan=5><b>NOTE: THIS RECEIPT IS COMPUTER-GENERATED. NO SIGNATURE IS REQUIRED.</b></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="footer">
            <img src="{{ public_path('certificate/footer-cert.png') }}">
        </div>
    </div>
</body>
