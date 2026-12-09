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
    @endphp
    <div class="{{ ($i == 1) ? '' : 'page-break' }}">
        <img src="{{ public_path('certificate/background-permit.png') }}" class="bg">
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
            <h2 style="color: white"><b>{{ strtoupper($permit->license_name) }} {{ date('Y', strtotime($permit->tarikh_tamat)) }}</b></h2>
            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 10px">
                    <tr>
                        <td style="width: 15%"></td>
                        <td style="width: 50%"></td>
                        <td style="width: 15%"></td>
                        <td style="width: 20%"><b>Mukasurat: {{ $i }}/ 1</b></td>
                    </tr>
                    <tr>
                        <td><b>NAMA</b></td>
                        <td>: {{ strtoupper(@$hawker->name) }}</td>
                        <td><b>NO. AKAUN</b></td>
                        <td>: {{ @$permit->account_no }}</td>
                    </tr>
                    @php
                        preg_match('/\((.*?)\)/', $permit->ssm_no, $ssm_bracket);
                        if(!empty($ssm_bracket[1])) {
                            $ssm_no_end = $ssm_bracket[1];
                        } else {
                            $ssm_no_end = $permit->ssm_no;
                        }
                    @endphp
                    <tr>
                        <td><b>NO. KP</b></td>
                        <td>: {{ @$hawker->ic_no }} / ({{ $ssm_no_end }})</td>
                        <td><b>NO. BIL</b></td>
                        <td>: {{ @$permit->series_no }}</td>
                    </tr>
                    <tr>
                        <td><b>NAMA SYKT.</b></td>
                        <td>: {{ strtoupper(@$permit->name) }}</td>
                        <td><b>NO. RUJUKAN</b></td>
                        <td>: {{ @$permit->file_no }}</td>
                    </tr>
                    <tr>
                        <td><b>LOKASI PERNIAGAAN</b></td>
                        <td>: {{ strtoupper(@$address->street) }},<br>&nbsp; {{ strtoupper(@$address->district) }}<br>&nbsp; {{ @$address->postcode }}, {{ strtoupper(@$address->city) }}, SELANGOR</td>
                        <td><b>TARIKH</b></td>
                        <td>: {{ date('d-m-Y', strtotime($permit->created_at)) }}</td>
                    </tr>
                </table>
            </div>
            <br>
            <div style="color: white; background: black; border-radius: 10px; margin-left: 15px; margin-right: 15px; margin-bottom: 15px; text-align: center">
                <b>KETERANGAN</b>
            </div>
            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 10px">
                    <tr>
                        <td style="width: 15%"><b>JENIS PERMIT</b></td>
                        <td style="width: 35%">: {{ @$permit_type->name }}
                            @if($permit->charge_khemah > 0.00)
                            <br>&nbsp; Permit Khemah Perniagaan
                            @endif
                        </td>
                        <td style="width: 15%"><b>AKTIVITI</b></td>
                        <td style="width: 35%">: {{ ucwords(strtolower(@$permit->activity_type)) }}</td>
                    </tr>
                    <tr>
                        <td><b>NO. TELEFON</b></td>
                        <td>: {{ @$hawker->phone }}</td>
                        <td><b>BIL. PEMBANTU</b></td>
                        <td>: {{ (!empty($helper)) ? $helper : 0 }}</td>
                    </tr>
                    <tr>
                        <td><b>TEMPOH</b></td>
                        <td>: {{ date('d M Y', strtotime($permit->tarikh_mula)) . ' - ' . date('d M Y', strtotime($permit->tarikh_tamat)) }}</td>
                        <td><b>MASA PERNIAGAAN</b></td>
                        <td>: {{ $permit->waktu_operasi }}</td>
                    </tr>

                    @if($permit_type->id == 7)
                        @php
                        $permit_bilangan_meja = '';
                        if (!empty($permit->bilangan_di_kaki_lima)) {
                            $permit_bilangan_meja .= ' Kaki Lima (';
                            $bilangan_di_kaki_lima = explode('-', $permit->bilangan_di_kaki_lima);
                            $permit_bilangan_meja .= $bilangan_di_kaki_lima[0] . ' unit, ' . $bilangan_di_kaki_lima[1] . ' - ' . $bilangan_di_kaki_lima[1];
                            $permit_bilangan_meja .= ')<br>';
                        }
                        if (!empty($permit->bilangan_di_parking)) {
                            $permit_bilangan_meja .= '&nbsp; Parking (';
                            $bilangan_di_parking = explode('-', $permit->bilangan_di_parking);
                            $permit_bilangan_meja .= $bilangan_di_parking[0] . ' unit, ' . $bilangan_di_parking[1] . ' - ' . $bilangan_di_parking[1];
                            $permit_bilangan_meja .= ')<br>';
                        }
                        if (!empty($permit->bilangan_di_kawasan_lapang)) {
                            $permit_bilangan_meja .= '&nbsp; Kawasan Lapang (';
                            $bilangan_di_kawasan_lapang = explode('-', $permit->bilangan_di_kawasan_lapang);
                            $permit_bilangan_meja .= $bilangan_di_kawasan_lapang[0] . ' unit, ' . $bilangan_di_kawasan_lapang[1] . ' - ' . $bilangan_di_kawasan_lapang[1];
                            $permit_bilangan_meja .= ')';
                        }
                        @endphp
                        <tr>
                            <td><b>MAKLUMAT MEJA</b></td>
                            <td colspan=3>: {!! nl2br(@$permit_bilangan_meja) !!}</td>
                        </tr>
                    @endif

                    @if(!empty($permit->mps_remark))
                        <tr>
                            <td><b>SYARAT MPS</b></td>
                            <td colspan=3>: {!! nl2br(@$permit->mps_remark) !!}</td>
                        </tr>
                    @endif

                    <tr>
                        <td></td>
                    </tr>
                </table>
            </div>
            <br>
            <div style="color: white; background: black; border-radius: 10px; margin-left: 15px; margin-right: 15px; margin-bottom: 15px; text-align: center">
                <b>BUTIR-BUTIR PERMIT</b>
            </div>
            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 15px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 10px">
                    <tr>
                        <th>KOD GL</th>
                        <th>BUTIR-BUTIR PERMIT</th>
                        <th colspan=2>KIRAAN</th>
                        <th class="text-end">JUMLAH (RM)</th>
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

                        @if ($permit_type->id == 11)
                        <td>Caj Permit</td>
                        <td colspan=2>{{ $permit->bilangan_penjaja_kelompok }} Penjaja x RM360 bagi tempoh 6 bulan</td>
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
                        <td class="text-end" colspan=4><b>JUMLAH (RM)</b></td>
                        <td class="text-end"><b>{{ number_format($permit->total_price, 2) }}</b></td>
                    </tr>
                </table>
            </div>
            <div style="margin-left: 0px; margin-right: 0px;">
                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%; font-size: 10px">
                    <tr>
                        <td style="width: 50%">
                            <div style="background: white; border-radius: 10px; margin-left: 0px; margin-right: 15px;">
                                <div style="padding-left: 15px;padding-right: 15px; padding-top: 15px;padding-bottom: 15px; width: 100%;">
                                    <p style="margin: 0px"><b>SYARAT KHAS</b></p>
                                    <p style="margin-bottom: 0rem">Lesen ini hendaklah sentiasa dipamerkan di premis yang dilesenkan</p>
                                    <p style="margin-bottom: 0rem">dan hendaklah diperbaharui setelah tamat tempoh.</p>
                                    <p style="margin-bottom: 0rem">Bayaran diakui sah apabila dicetak dengan komputer.</p>
                                    <img style="align: center; height: 70px !important" src="{{ public_path('certificate/signature-ydp.png') }}">
                                    <p style="margin: 0px"><b>YANG DIPERTUA</b></p>
                                    <p style="margin: 0px"><b>MAJLIS PERBANDARAN SELAYANG</b></p>
                                </div>
                            </div>
                        </td>
                        <td style="width: 50%">
                            <div style="background: white; border-radius: 10px; margin-left: 15px; margin-right: 0px;">
                                <table style="padding-left: 15px;padding-right: 15px; padding-top: 15px; width: 100%; font-size: 12px">
                                    <tr>
                                        <td><b>JUMLAH PERLU DIBAYAR</b></td>
                                        <td><div style="text-align: center; border-radius: 10px; border: 1px solid blue; padding: 5px;">RM{{ number_format($permit->total_price, 2) }}</div></td>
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
                                        <td>{{ date('d/m/Y', strtotime($payment->updated_at)) }}</td>
                                        <td>{{ $payment->amount }}</td>
                                    </tr>
                                    @endforeach
                                </table>
                            </div>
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
            <h2><b><u>SYARAT-SYARAT AM</u></b></h2>
            <ol>
                @if($permit_type->id == 1 || $permit_type->id == 2)
                <li>Peniaga dan pembantu mestilah daripada Warganegara Malaysia sahaja.</li>
                <li>Peniaga dan pembantu diwajibkan untuk mendapatkan suntikan TY2 dan Sijil Kursus Pengendali Makanan (menjual makanan/minuman).</li>
                <li>Keluasan tapak yang dibenarkan adalah 10 x 10 kaki sahaja.</li>
                <li>Aktiviti Perniagaan hanya dibenarkan secara bungkus sahaja.</li>
                <li>Menjaga kebersihan lokasi perniagaan.</li>
                <li>Peniaga wajib meletakkan pelapik getah sebagai alas bagi aktiviti melibatkan memasak atau menggoreng.</li>
                <li>Tidak dibenarkan meninggalkan apa-apa barang selepas waktu perniagaan.</li>
                <li>Dilarang menjalankan aktiviti perniagaan di atas petak parkir berbayar kecuali mendapat kebenaran dari Majlis.</li>
                <li>Tidak membina struktur kekal di lokasi.</li>
                <li>Lokasi perniagaan hendaklah 9m dari simpang jalan dan 3.6m dari pili bomba.</li>
                <li>Tidak dibenarkan menjalankan perniagaan 40m dari pagar sekolah.</li>
                <li>Barang-barang perniagaan yang diletakkan tidak menghalang kaki lima sekurang-kurangnya 3 kaki.</li>
                <li>Barang-barang perniagaan yang diletakkan tidak membahayakan dan tidak dibenarkan menggantung barang di kaki lima.</li>
                <li>Penggunaan polisterina, straw plastik dan pemberian beg plastik adalah tidak dibenarkan.</li>
                @endif
                @if($permit_type->id == 3)
                <li>Peniaga dan pembantu mestilah daripada Warganegara Malaysia sahaja.</li>
                <li>Menjalankan aktiviti perniagaan yang diluluskan sahaja.</li>
                <li>Peniaga perlu memastikan sisa buah buahan, tebu dan kelapa diikat kemas semasa dan selepas aktiviti dan diletakkan di dalam tong sampah di lokasi perniagaan.</li>
                <li>Penggunaan polisterina, straw plastik dan pemberian beg plastik adalah tidak dibenarkan.</li>
                @endif
                @if($permit_type->id == 4 ||$permit_type->id == 5 || $permit_type->id == 6)
                <li>Menjalankan promosi di lokasi yang diluluskan.</li>
                <li>Tempoh promosi bergantung kepada tarikh yang diluluskan.</li>
                <li>Menjaga kebersihan di sekitar lokasi promosi yang diluluskan.</li>
                <li>Menjalankan aktiviti perniagaan yang diluluskan sahaja.</li>
                <li>Kelulusan permit maksimum 3 bulan di tempat yang sama.</li>
                @endif
                @if($permit_type->id == 7)
                <li>Kerusi meja yang diletakkan tidak menghalang laluan pejalan kaki sekurang-kurangnya 3 kaki.</li>
                <li>Waktu meletak kerusi meja bermula jam 6.00 petang hingga 3.00 pagi di lot parkir awam / atas jalan.</li>
                <li>Barang-barang perniagaan yang diletakkan adalah tidak membahayakan.</li>
                <li>Menjaga kebersihan di sekitar kawasan perniagaan.</li>
                <li>Peniaga perlu mendapatkan insuran awam (Public Liability).</li>
                <li>Pelekat permit wajib ditampal di meja dan boleh dilihat dengan jelas.</li>
                @endif
                @if($permit_type->id == 8)
                <li>Kain rentang hanya dibenarkan di hadapan premis perniagaan dan frame MPS sahaja.</li>
                <li>Ukuran bagi kain rentang adalah 16 kaki x 3 kaki. Sekiranya ukuran melebihi saiz yang ditetapkan, harga akan mengikut kiraan yang telah ditetapkan oleh MPS.</li>
                <li>Kain rentang hendaklah diturunkan selepas tamat tempoh.</li>
                <li>Pemotongan cagaran akan dikenakan selepas 14 hari selepas tamat tempoh permit.</li>
                <li>Pihak MPS berhak menarik balik permit ini sekiranya melanggar syarat-syarat yang ditetapkan.</li>
                @endif
                @if($permit_type->id == 9)
                <li>Permit dikeluarkan oleh Majlis Perbandaran Selayang (MPS) berdasarkan satu permit bagi satu kenderaan, satu lokasi serta dalam tempoh masa yang tertentu (kecuali permohonan berkelompok).</li>
                <li>Perniagaan hendaklah dijalankan oleh pemegang permit sendiri.</li>
                <li>Tidak dibenarkan mendirikan apa-apa struktur binaan di tapak perniagaan.</li>
                <li>Pelekat akan diberikan kepada semua pemegang trak makanan, barangan dan perkhidmatan apabila kelulusan telah dikeluarkan.</li>
                @endif
                @if($permit_type->id == 10 || $permit_type->id == 11 || $permit_type->id == 12)
                <li>Tidak membina tambahan struktur pada premis yang sedia ada di lokasi.</li>
                <li>Menjaga kebersihan lokasi premis.</li>
                <li>Menyediakan perangkap minyak.</li>
                <li>Perlu Menyediakan tong sampah yang bersesuaian dengan aktiviti yang dijalankan.</li>
                @endif
                @if($permit_type->id == 13)
                <li>Tidak membina tambahan struktur pada premis yang sedia ada di lokasi.</li>
                <li>Menjaga kebersihan lokasi premis.</li>
                <li>Menyediakan perangkap minyak.</li>
                <li>Perlu Menyediakan tong sampah yang bersesuaian dengan aktiviti yang dijalankan.</li>
                <li>Menyediakan sistem saliran air ke longkang yang sempurna.</li>
                @endif
            </ol>
        </div>
    </div>
    @php $i++; @endphp
</body>
