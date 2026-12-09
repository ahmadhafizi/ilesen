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
    @php
        $i = 1;
        $chunks = $licenses_info_array->chunk(4);
        $total_pages = $chunks->count();
    @endphp
    @foreach($chunks as $chunk)
    <div class="{{ ($i == 1) ? '' : 'page-break' }}">
        <img src="{{ public_path('certificate/background.png') }}" class="bg">
        <div class="header">
            <img src="{{ public_path('certificate/header-cert.jpeg') }}">
        </div>
        <div class="text-center w-100 py-1" style="font-size: 120%">
            <br>
            <br>
            <br>
            <br>
            <br>
            <h6 style="color: yellow"><b>MAMPAN * PROGRESIF * SEJAHTERA</b></h6>
            <br>
            <h2 style="color: white"><b>{{ strtoupper($application->license_name) }} {{ date('Y', strtotime($application->expiration_date)) }}</b></h2>
            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 12px">
                    <tr>
                        <td></td>
                        <td></td>
                        <td colspans=2 class="text-end"><b>Mukasurat: {{ $i }}/{{ $total_pages }}</b></td>
                    </tr>
                    <tr>
                        <td><b>NO. AKAUN</b></td>
                        <td>: {{ $application->account_no }}</td>
                        <td><b>NO. SIRI</b></td>
                        <td>: {{ $application->series_no }}</td>
                    </tr>
                    @php
                        preg_match('/\((.*?)\)/', $application->ssm_no, $ssm_bracket);
                        if(!empty($ssm_bracket[1])) {
                            $ssm_no_end = $ssm_bracket[1];
                        } else {
                            $ssm_no_end = $application->ssm_no;
                        }
                    @endphp
                    <tr>
                        <td><b>NO. KP / NO. PENDAFTARAN</b></td>
                        <td>: {{ @$requestor->ic_no }} / ({{ $ssm_no_end }})</td>
                        <td><b>NO. RUJUKAN</b></td>
                        <td>: {{ $application->file_no }}</td>
                    </tr>
                    <tr>
                        <td><b>NAMA</b></td>
                        <td>: {{ @$application->name }}</td>
                        <td><b>TARIKH TAMAT</b></td>
                        <td>: {{ date('d/m/Y', strtotime($application->expiration_date)) }}</td>
                    </tr>
                    <tr>
                        <td><b>ALAMAT PREMIS</b></td>
                        <td>: {{ @$business_address->unit }} {{ @$business_address->street }},<br>{{ @$business_address->district }}<br>{{ @$business_address->postcode }}, {{ @$business_address->city }}, SELANGOR</td>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </div>
            <h5 style="color: white"><b>BUTIR-BUTIR LESEN</b></h5>
            <div style="background: black; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 5px;padding-bottom: 5px; width: 100%; font-size: 12px; color: white">
                    <tr>
                        <td>KOD RUJUKAN</td>
                        <td style="text-align: center">KETERANGAN</td>
                        <td style="text-align: right">BAYARAN (RM)</td>
                    </tr>
                </table>
            </div>
            <br>
            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 12px">
                    @foreach($chunk as $item)
                    <tr>
                        <td style="width: 10%">{{ $item['code'] }}</td>
                        <td style="width: 80%">{{ $item['desc'] }}</td>
                        <td style="width: 10%; text-align: right">{{ $item['amount'] }}</td>
                    </tr>
                    @endforeach
                </table>
            </div>
            <div style="margin-left: 0px; margin-right: 0px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 12px">
                    <tr>
                        <td style="width: 50%">
                            <div style="background: white; border-radius: 10px; margin-left: 0px; margin-right: 15px;">
                                <div style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%;">
                                    <p style="margin: 0px"><b>SYARAT KHAS</b></p>
                                    <p style="font-size: 12px; margin-bottom: 0rem">Lesen ini hendaklah sentiasa dipamerkan di premis yang dilesenkan dan khendaklah diperbaharui setelah tamat tempoh.</p>
                                    <p style="font-size: 12px; margin-bottom: 0rem">Bayaran diakui sah apabila dicetak dengan komputer.</p>
                                    <img style="align: center; height: 80px !important" src="{{ public_path('certificate/signature-ydp.png') }}">
                                    <p style="margin: 0px"><b>YANG DIPERTUA</b></p>
                                    <p style="margin: 0px"><b>MAJLIS PERBANDARAN SELAYANG</b></p>
                                </div>
                            </div>
                        </td>
                        <td style="width: 50%">
                            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 0px;">
                                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px; width: 100%; font-size: 12px">
                                    <tr>
                                        <td colspan=2>
                                            @if(!empty($fee))
                                            <b>Fi Memproses Permohonan</b> RM{{ $fee }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><b>JUMLAH PERLU DIBAYAR</b></td>
                                        <td><div style="text-align: center; border-radius: 10px; border: 1px solid blue; padding: 5px;">RM{{ number_format($application->total_price, 2) }}</div></td>
                                    </tr>
                                </table>
                                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 80px; width: 100%; font-size: 12px">
                                    <tr>
                                        <td><b><u>NO RESIT</u></b></td>
                                        <td><b><u>TARIKH</u></b></td>
                                        <td><b><u>AMOUNT</u></b></td>
                                    </tr>
                                    @foreach($payments as $payment)
                                    <tr>
                                        <td>{{ $payment->ref_no }}</td>
                                        <td>{{ date('d/m/Y', strtotime($payment->created_at)) }}</td>
                                        <td>{{ $payment->amount }}</td>
                                    </tr>
                                    @endforeach
                                    @foreach($renews as $renew)
                                    <tr>
                                        <td>{{ $renew->ref_no }}</td>
                                        <td>{{ date('d/m/Y', strtotime($renew->created_at)) }}</td>
                                        <td>{{ $renew->amount }}</td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div style="margin-left: 0px; margin-right: 0px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 12px">
                    <tr>
                        <td style="text-align: center; color: white; width: 50%">
                            <img style="height: 60px" src="{{ public_path('storage/' . $certificate->qr_filepath_verify) }}?v={{ rand(10, 10000) }}">
                            <br><br>
                            <h6><b>PENGESAHAN</b></h6>
                        </td>
                        <td style="text-align: center; color: white; width: 50%">
                            <img style="height: 60px" src="{{  public_path('storage/' . $certificate->qr_filepath_renew) }}?v={{ rand(10, 10000) }}">
                            <br><br>
                            <h6><b>PEMBAHARUAN</b></h6>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="footer">
            <img src="{{ public_path('certificate/footer-cert.png') }}">
        </div>
    </div>
    <div class="page-break">
        <div style="padding-left: 40px;padding-right: 40px; padding-top: 100px;padding-bottom: 20px; font-size: 12px; word-wrap: break-word">
            <h2><b><u>KENYATAAN PENTING</u></b></h2>
            <ol>
                <li>Setiap lesen yang dikeluarkan oleh Majlis Perbandaran Selayang akan tamat pada 31 Disember setiap tahun dan hendaklah diperbaharui sebelum atau pada tarikh tersebut. Caj Fi proses lewat sebanyak 10% daripada jumlah lesen akan dikenakan bagi bayaran selepas 31 Disember.</li>
                <li>Pemegang-pemegang lesen hendaklah sentiasa mematuhi peruntukan Akta Kerajaan Tempatan 1976, Akta Jalan, Parit dan Bangunan 1974 dan semua Undang-Undang Kecil Majlis Perbandaran Selayang yang dibuat dibawahnya serta segala syarat tambahan yang dikeluarkan oleh Majlis Perbandaran Selayang dari semasa ke semasa termasuk pindaan-pindaan yang dibuat ke atasnya.</li>
                <!-- <li>Pemegang-pemegang lesen hendaklah hadir ke Ibu Pejabat Majlis Perbandaran Selayang dengan membawa lesen atau salinan lesen tahun sebelumnya jika tidak menerima Notis Pemberitahuan Pembaharuan Lesen Perniagaan.</li> -->
                <li>Sebarang pertukaran atau perubahan maklumat di dalam lesen atau pembatalan lesen perlulah dikemukakan kepada Jabatan Pelesenan, Majlis Perbandaran Selayang.</li>
                <li><b>Lesen premis hendaklah dipamerkan di tempat yang mudah dilihat</b> bagi memudahkan kerja-kerja pematuhan syarat-syarat pelesenan oleh pihak Majlis.</li>
                <li>Setiap premis perlu menyediakan <b>Peti Pertolongan Cemas</b> yang lengkap dan sempurna serta mengadakan <b>Alat Pemadam Api</b> yang diluluskan oleh Jabatan Bornba dan Penyelamat dan tidak tamat tempoh.</li>
                <li>Seluruh premis di kawasan dalam dan luar hendaklah sentiasa bersih, berkeadaan baik, serta bebas daripada serangga dan rodensia. <b>Pemegang lesen perlu melantik syarikat kawalan serangga secara berkala (bulanan).</b></li>
                <li>Setiap premis dikehendaki menyediakan tong sampah MGB bersaiz sekurang-kurangnya 120L atau 660L (premis makanan) yang mencukupi serta berkeadaan bersih dan baik.</li>
                <li><b>Bagi premis makanan, perangkap minyak dan lemak perlu disediakan dan diselenggara secara bulanan dengan melantik syarikat yang berkelayakan atau yang berdaftar dengan pihak Majlis.</b></li>
                <li><b>Setiap premis di dalam kawasan industri yang mempunyai sisa buangan industri perlu melantik syarikat yang berkelayakan atau yang berdaftar dengan pihak Majlis.</b></li>
                <li><b>Tiada pemberian beg plastik secara percuma. Pemegang lesen perlu mendaftar kepada Majlis untuk mengenakan RM0.20 kepada pelanggan bagi setiap pemberian beg plastik. Penggunaan bekas polisterin adalah dilarang sama sekali.</b></li>
                <li>Pemegang Lesen Barang Lusuh perlu menghantar salinan <b>Lesen Berniaga Barang-Barang Lusuh yang dikeluarkan oleh pihak Polis Diraja Malaysia (PDRM) sebelum 30 Jun setiap tahun ke Jabatan Pelesenan.</b></li>
                <li>Pemegang Lesen Hiburan perlu mengemukakan <b>Duti Hiburan, yang dikeluarkan oleh Unit Cukai Hiburan, Jabatan Perbendaharaan Negeri Selangor untuk mendapatkan Lesen Perniagaan atau sebelum 30 Jun  setiap tahun ke Jabatan Pelesenan.</b></li>
                <li>Ketidakpatuhan kepada syarat-syarat pelesenan boleh menyebabkan cagaran dipotong mengikut kadar yang ditentukan oleh pihak Majlis.</li>
                <li>Setiap visual iklan perlu mengutamakan Bahasa Melayu. Jika bahasa Melayu digunakan dengan bahasa lain (Bahasa Inggeris, Mandarin dan Tamil), perkataan dalam Bahasa Melayu hendaklah <b>30% lebih besar</b> daripada bahasa lain dan diutamakan dari segi kedududukan. Pengesahan nahu daripada Dewan Bahasa dan Pustaka (DBP) adalah syarat kelulusan paparan iklan.</li>
            </ol>
        </div>
    </div>
    @php $i++; @endphp
    @endforeach
</body>
