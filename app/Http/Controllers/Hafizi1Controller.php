<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Application;
use App\Models\ApplicationLicense;
use App\Models\License;
use App\Models\Requestor;
use App\Models\StoreSign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class Hafizi1Controller extends Controller
{
    public function dataLicense()
    {
        $data_licenses = '[
                            {
                            "object_code": "711010",
                            "object_desc": "LESEN PENJAJA BERGERAK",
                            "activity_code": "02-001-00",
                            "activity_desc": "PENJAJA (KERETA TOLAK)",
                            "transaction_code": "11023",
                            "transaction_desc": "PENJAJA BERGERAK",
                            "amount": "48.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711010",
                            "object_desc": "LESEN PENJAJA BERGERAK",
                            "activity_code": "02-002-00",
                            "activity_desc": "PENJAJA (MOTORSIKAL/VAN/LORI KECIL DLL)",
                            "transaction_code": "11023",
                            "transaction_desc": "PENJAJA BERGERAK",
                            "amount": "48.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711010",
                            "object_desc": "LESEN PENJAJA BERGERAK",
                            "activity_code": "02-003-00",
                            "activity_desc": "PENJAJA (MEJA LIPAT)",
                            "transaction_code": "11023",
                            "transaction_desc": "PENJAJA BERGERAK",
                            "amount": "48.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711030",
                            "object_desc": "LESEN GERAI",
                            "activity_code": "01-175-00",
                            "activity_desc": "PASAR SWASTA",
                            "transaction_code": "11024",
                            "transaction_desc": "GERAI",
                            "amount": "300.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711030",
                            "object_desc": "LESEN GERAI",
                            "activity_code": "02-005-00",
                            "activity_desc": "PENJAJA (STATIK) / GERAI / STALL",
                            "transaction_code": "11024",
                            "transaction_desc": "GERAI",
                            "amount": "120.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711030",
                            "object_desc": "LESEN GERAI",
                            "activity_code": "02-008-00",
                            "activity_desc": "GERAI DALAM PASAR",
                            "transaction_code": "11024",
                            "transaction_desc": "GERAI",
                            "amount": "120.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "02-004-00",
                            "activity_desc": "PENJAJA (PETAK PASAR HARIAN)",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "48.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "02-006-00",
                            "activity_desc": "PENJAJA PASAR MALAM",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "24.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "08-001-00",
                            "activity_desc": "LESEN PENJAJA PASAR MALAM",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "24.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "08-002-00",
                            "activity_desc": "SEWA TAPAK PASAR MALAM",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "72.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "08-003-00",
                            "activity_desc": "BAYARAN TAG NAMA",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "10.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "08-005-00",
                            "activity_desc": "JUALAN PATIL LESEN",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "10.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711040",
                            "object_desc": "HARIAN DAN  PASAR MALAM/PAGI",
                            "activity_code": "08-006-00",
                            "activity_desc": "YURAN PROSES LESEN PASAR MALAM",
                            "transaction_code": "11011",
                            "transaction_desc": "PASAR PAGI HARIAN",
                            "amount": "10.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "711990",
                            "object_desc": "LESEN PENJAJA (LAIN-LAIN)",
                            "activity_code": "14-001-00",
                            "activity_desc": "PASAR TANI",
                            "transaction_code": "11055",
                            "transaction_desc": "PASAR TANI",
                            "amount": "24.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "00-001-01",
                            "activity_desc": "LESEN PERNIAGAAN MAKANAN (KTK)",
                            "transaction_code": "11100",
                            "transaction_desc": "LESEN PERNIAGAAN MAKANAN  (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-01",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-02",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-03",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-04",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-05",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-06",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-001-07",
                            "activity_desc": "DAGING TERMASUK AYAM DAN ITIK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-01",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-02",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-03",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-04",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-05",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-06",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-002-07",
                            "activity_desc": "IKAN DAN HIDUPAN HASIL LAUT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-01",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-02",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-03",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-04",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-05",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-06",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-07",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-08",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-003-09",
                            "activity_desc": "GULA (TERMASUK GULA MELAKA & PEMANIS TIRUAN)",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-01",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-02",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-03",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-04",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-05",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-06",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-004-07",
                            "activity_desc": "KOKO @ KELUARAN KOKO",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-01",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-02",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-03",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-04",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-05",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-06",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-005-07",
                            "activity_desc": "KOPI DAN SERBUK KOPI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-01",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-02",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-03",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-04",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-05",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-06",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-006-07",
                            "activity_desc": "KOPRA DAN KELAPA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-01",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-02",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-03",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-04",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-05",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-06",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-07",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-08",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-007-09",
                            "activity_desc": "MINYAK MASAK TERMASUK MINYAK BIJAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-01",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "360.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-02",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-03",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-04",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-05",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-06",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-07",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-08",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-008-09",
                            "activity_desc": "MINYAK KELAPA SAWIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-01",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-02",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-03",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-04",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-05",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-06",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-07",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-08",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-009-09",
                            "activity_desc": "PADI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-01",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-02",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-03",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-04",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-05",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-06",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-07",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-08",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-010-09",
                            "activity_desc": "MENGGILING & MENGISAR BHN MAKANAN, HERBA, REMPAH RATUS, BHN2 YG DIKISAR DSB",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-01",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-02",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-03",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-04",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-05",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-06",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-07",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-08",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-011-09",
                            "activity_desc": "PUSAT PENYEMBELIHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-01",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-02",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-03",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-04",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-05",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-06",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-012-07",
                            "activity_desc": "SAGU,UBI,PISANG,KELADI & HASIL LAIN YG DIBUAT DARIPADANYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-01",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "360.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-02",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-03",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-04",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-05",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-06",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-013-07",
                            "activity_desc": "TEH",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-01",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-02",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-03",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-04",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-05",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-06",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-014-07",
                            "activity_desc": "KONFEKSI TEPUNG TERMASUK PASTA, KEK DAN PASTRI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-01",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-02",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-03",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-04",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-05",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-06",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-07",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-08",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-015-09",
                            "activity_desc": "AISKRIM",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-01",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-02",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-03",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-04",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-05",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-06",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-07",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-08",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-016-09",
                            "activity_desc": "AGAR-AGAR & SEJENIS DGNNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-01",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-02",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-03",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-04",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-05",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-06",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-07",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-08",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-017-09",
                            "activity_desc": "MADU & MANISAN-MANISAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-01",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "150.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-02",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-03",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-04",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-05",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-06",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-07",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-08",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-018-09",
                            "activity_desc": "JERUK, BUAH-BUAHAN & SAYUR-SAYURAN YG DIAWET",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-01",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "150.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-02",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-03",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-04",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-05",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 200 MP",
                            "min_size": "0",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-06",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "201-1000 MP",
                            "min_size": "201",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-019-07",
                            "activity_desc": "KACANG TANAH,BIJIRIN,SOYA & BIJIRIN DAN KEKACANG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 1000 MP",
                            "min_size": "1001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-01",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-02",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-03",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-04",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-05",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-06",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-07",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-08",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-020-09",
                            "activity_desc": "AIR BATU",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-01",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-02",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-03",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-04",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-05",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-06",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-07",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-08",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-021-09",
                            "activity_desc": "KONFEKSI GULA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-01",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-02",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-03",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-04",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-05",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-06",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-07",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-08",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-022-09",
                            "activity_desc": "ROTI,BISKUT & ROTI-ROTI LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-01",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-02",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-03",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-04",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-05",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-06",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-07",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-08",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-023-09",
                            "activity_desc": "MAJERIN,MENTEGA,KEJU & HASIL TENUSU YG LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-01",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-02",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-03",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-04",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-05",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-06",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-07",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-08",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-024-09",
                            "activity_desc": "MENTEGA KACANG,JEM & BHN SAPUAN LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-01",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-02",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-03",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-04",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-05",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-06",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-07",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-08",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-025-09",
                            "activity_desc": "MINUMAN RINGAN TERMASUK MINUMAN BERKARBONAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-01",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-02",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-03",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-04",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-05",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-06",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-07",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-08",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-026-09",
                            "activity_desc": "MINUMAN KERAS BERALKOHOL",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-01",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-02",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-03",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-04",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-05",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-06",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-07",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-08",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-027-09",
                            "activity_desc": "MENGETIN,MEMBOTOL, MEMBUNGKUS SEBARANG MAKANAN & MINUMAN DLM BEKAS YG MAMPAT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-01",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-02",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-03",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-04",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-05",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-06",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-07",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-08",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-028-09",
                            "activity_desc": "PERASA MAKANAN,MENGAWET MAKANAN, PATI MAKANAN PEWARNA DLM BEKAS & PERENCAH MAKANAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-01",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-02",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-03",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-04",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-05",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-06",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-07",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-08",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-029-09",
                            "activity_desc": "SOS DAN CUKA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-01",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-02",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-03",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-04",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-05",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-06",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-07",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-08",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-030-09",
                            "activity_desc": "SUSU TERMASUK SUSU PEKAT,SUSU SKIM DAN BAHAN TENUSU LAIN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-01",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-02",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "200.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-03",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-04",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-05",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-06",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-07",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-08",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-031-09",
                            "activity_desc": "TELUR DAN HASIL TELUR",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-01",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-02",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-03",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-04",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-05",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "4000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-06",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500 MP",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-07",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "501-1000 MP",
                            "min_size": "501",
                            "max_size": "1000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-08",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "1001-2000 MP",
                            "min_size": "1001",
                            "max_size": "2000"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "25-032-09",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 2000 MP",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-001-01",
                            "activity_desc": "KATERING",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-001-02",
                            "activity_desc": "KATERING",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-001-03",
                            "activity_desc": "KATERING",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-003-01",
                            "activity_desc": "COFFEE HOUSE DAN LOUNGE",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-003-02",
                            "activity_desc": "COFFEE HOUSE DAN LOUNGE",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "550.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-003-03",
                            "activity_desc": "COFFEE HOUSE DAN LOUNGE",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "800.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-004-01",
                            "activity_desc": "GERAI DALAM KEDAI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "120.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-004-02",
                            "activity_desc": "GERAI LUAR KEDAI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-005-01",
                            "activity_desc": "KANTIN/CAFETERIA SEKOLAH DAN INSTITUSI PENDIDIKAN KERAJAAN SEPENUHNYA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-005-02",
                            "activity_desc": "KANTIN/CAFETERIA KELAB,INSTITUSI PENDIDIKAN SWASTA/PERSENDIRIAN,BANGUNAN KERAJAAN, SEPARUH KERAJAAN DAN KILANG",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "400.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-006-01",
                            "activity_desc": "RESTOREN, KEDAI MAKAN,KEDAI KOPI, BAR SUSU DAN BAR SNACK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-006-02",
                            "activity_desc": "RESTOREN, KEDAI MAKAN,KEDAI KOPI, BAR SUSU DAN BAR SNACK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-006-03",
                            "activity_desc": "RESTOREN, KEDAI MAKAN,KEDAI KOPI, BAR SUSU DAN BAR SNACK",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-007-01",
                            "activity_desc": "KEDAI RUNCIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-007-02",
                            "activity_desc": "KEDAI RUNCIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-007-03",
                            "activity_desc": "KEDAI RUNCIT",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "750.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-008-01",
                            "activity_desc": "MEMANGGANG DAGING BABI,ITIK DAN DAGING",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-009-01",
                            "activity_desc": "KEDAI BUAH-BUAHAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-010-01",
                            "activity_desc": "MESIN MENJUAL MAKANAN DAN MINUMAN",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "100.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-011-01",
                            "activity_desc": "MEDAN SELERA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-011-02",
                            "activity_desc": "MEDAN SELERA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "550.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-011-03",
                            "activity_desc": "MEDAN SELERA",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "800.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-012-01",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 90MP",
                            "min_size": "0",
                            "max_size": "90"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-012-02",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "550.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "91-120MP",
                            "min_size": "91",
                            "max_size": "120"
                        },
                        {
                            "object_code": "712010",
                            "object_desc": "LESEN PERNIAGAAN MAKANAN",
                            "activity_code": "26-012-03",
                            "activity_desc": "ESTABLISYMEN MAKANAN LAIN YG TIDAK TERMASUK DI DALAM JADUAL INI",
                            "transaction_code": "11013",
                            "transaction_desc": "PERNIAGAAN MAKANAN",
                            "amount": "800.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 121 MP",
                            "min_size": "122",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "00-001-02",
                            "activity_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN (KTK)",
                            "transaction_code": "11101",
                            "transaction_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-001-01",
                            "activity_desc": "ASBESTOS @ ZINK",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-001-02",
                            "activity_desc": "ASBESTOS @ ZINK",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-001-03",
                            "activity_desc": "ASBESTOS @ ZINK",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-001-04",
                            "activity_desc": "ASBESTOS @ ZINK",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-001-05",
                            "activity_desc": "ASBESTOS @ ZINK",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-002-01",
                            "activity_desc": "SIMEN @ BARANG DRPD SIMEN @ BATU",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-002-02",
                            "activity_desc": "SIMEN @ BARANG DRPD SIMEN @ BATU",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-002-03",
                            "activity_desc": "SIMEN @ BARANG DRPD SIMEN @ BATU",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "3000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-002-04",
                            "activity_desc": "SIMEN @ BARANG DRPD SIMEN @ BATU",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-002-05",
                            "activity_desc": "SIMEN @ BARANG DRPD SIMEN @ BATU",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-004-01",
                            "activity_desc": "BATA, GENTING, BUMBUNG,DINDING, LANTAI, BATU,MARMAR DAN BATU & BAHAN LAIN YG BERKAITAN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-004-02",
                            "activity_desc": "BATA, GENTING, BUMBUNG,DINDING, LANTAI, BATU,MARMAR DAN BATU & BAHAN LAIN YG BERKAITAN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-004-03",
                            "activity_desc": "BATA, GENTING, BUMBUNG,DINDING, LANTAI, BATU,MARMAR DAN BATU & BAHAN LAIN YG BERKAITAN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-004-04",
                            "activity_desc": "BATA, GENTING, BUMBUNG,DINDING, LANTAI, BATU,MARMAR DAN BATU & BAHAN LAIN YG BERKAITAN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-004-05",
                            "activity_desc": "BATA, GENTING, BUMBUNG,DINDING, LANTAI, BATU,MARMAR DAN BATU & BAHAN LAIN YG BERKAITAN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-005-01",
                            "activity_desc": "KUARI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-005-02",
                            "activity_desc": "KUARI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-005-03",
                            "activity_desc": "KUARI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-005-04",
                            "activity_desc": "KUARI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-005-05",
                            "activity_desc": "KUARI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-006-01",
                            "activity_desc": "LOJI CRUSHER & JENTERA",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-006-02",
                            "activity_desc": "LOJI CRUSHER & JENTERA",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-006-03",
                            "activity_desc": "LOJI CRUSHER & JENTERA",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-006-04",
                            "activity_desc": "LOJI CRUSHER & JENTERA",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-006-05",
                            "activity_desc": "LOJI CRUSHER & JENTERA",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "2000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-007-01",
                            "activity_desc": "BATCHING PLANT",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-007-02",
                            "activity_desc": "BATCHING PLANT",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-007-03",
                            "activity_desc": "BATCHING PLANT",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-007-04",
                            "activity_desc": "BATCHING PLANT",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-007-05",
                            "activity_desc": "BATCHING PLANT",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-008-01",
                            "activity_desc": "KAWAT DURI, KAWAT,JARING DAN PAGAR BERANGKAI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-008-02",
                            "activity_desc": "KAWAT DURI, KAWAT,JARING DAN PAGAR BERANGKAI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-008-03",
                            "activity_desc": "KAWAT DURI, KAWAT,JARING DAN PAGAR BERANGKAI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-008-04",
                            "activity_desc": "KAWAT DURI, KAWAT,JARING DAN PAGAR BERANGKAI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-008-05",
                            "activity_desc": "KAWAT DURI, KAWAT,JARING DAN PAGAR BERANGKAI",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-009-01",
                            "activity_desc": "BAHAN BANGUNAN DAN BINAAN LAIN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-009-02",
                            "activity_desc": "BAHAN BANGUNAN DAN BINAAN LAIN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-009-03",
                            "activity_desc": "BAHAN BANGUNAN DAN BINAAN LAIN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-009-04",
                            "activity_desc": "BAHAN BANGUNAN DAN BINAAN LAIN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712020",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN PEMBINAAN DAN BANGUNAN",
                            "activity_code": "18-009-05",
                            "activity_desc": "BAHAN BANGUNAN DAN BINAAN LAIN",
                            "transaction_code": "11025",
                            "transaction_desc": "PERNIAGAAN BAHAN BINAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712030",
                            "object_desc": "LESEN AUTOMOBIL & ALAT GANTI",
                            "activity_code": "00-001-03",
                            "activity_desc": "LESEN AUTOMOBIL & ALAT GANTI (KTK)",
                            "transaction_code": "11102",
                            "transaction_desc": "LESEN AUTOMOBIL & ALAT GANTI  (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "00-001-04",
                            "activity_desc": "LESEN PERTANIAN DAN PENTERNAKAN (KTK)",
                            "transaction_code": "11103",
                            "transaction_desc": "LESEN PERTANIAN DAN PENTERNAKAN (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-001-01",
                            "activity_desc": "TAPAK SEMAIAN TUMBUHAN DAN PASU",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-001-02",
                            "activity_desc": "TAPAK SEMAIAN TUMBUHAN DAN PASU",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-001-04",
                            "activity_desc": "TAPAK SEMAIAN TUMBUHAN DAN PASU",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-002-01",
                            "activity_desc": "LADANG TERNAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-002-02",
                            "activity_desc": "LADANG TERNAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-002-04",
                            "activity_desc": "LADANG TERNAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-003-01",
                            "activity_desc": "TEMPAT PEMBIAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-003-02",
                            "activity_desc": "TEMPAT PEMBIAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "100.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-003-04",
                            "activity_desc": "TEMPAT PEMBIAKAN",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-004-01",
                            "activity_desc": "KOLAM MEMANCING",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712040",
                            "object_desc": "LESEN PERTANIAN DAN PENTERNAKAN",
                            "activity_code": "24-005-02",
                            "activity_desc": "PENTERNAKAN BURUNG WALIT TIAP-TIAP TAMBAHAN 25M2 ATAU SEBAHAGIANNYA",
                            "transaction_code": "11027",
                            "transaction_desc": "TERNAKAN DAN LADANG",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "00-001-05",
                            "activity_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH (KTK)",
                            "transaction_code": "11104",
                            "transaction_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-001-01",
                            "activity_desc": "MEMBUAT GAM ATAU LILIN @ MENCAIRKAN LEMAK BINATANG",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-001-02",
                            "activity_desc": "MEMBUAT GAM ATAU LILIN @ MENCAIRKAN LEMAK BINATANG",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-001-03",
                            "activity_desc": "MEMBUAT GAM ATAU LILIN @ MENCAIRKAN LEMAK BINATANG",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-001-04",
                            "activity_desc": "MEMBUAT GAM ATAU LILIN @ MENCAIRKAN LEMAK BINATANG",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-001-05",
                            "activity_desc": "MEMBUAT GAM ATAU LILIN @ MENCAIRKAN LEMAK BINATANG",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-002-01",
                            "activity_desc": "DETERGEN, BAHAN PENCUCI DAN BAHAN BERKAITAN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-002-02",
                            "activity_desc": "DETERGEN, BAHAN PENCUCI DAN BAHAN BERKAITAN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-002-03",
                            "activity_desc": "DETERGEN, BAHAN PENCUCI DAN BAHAN BERKAITAN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-002-04",
                            "activity_desc": "DETERGEN, BAHAN PENCUCI DAN BAHAN BERKAITAN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-002-05",
                            "activity_desc": "DETERGEN, BAHAN PENCUCI DAN BAHAN BERKAITAN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-003-01",
                            "activity_desc": "UBAT GIGI, SABUN PEMBERSIH, ALAT SOLEK, BEDAK MUKA, KRIM RAMBUT, MINYAK RAMBUT ATAU SYAMPU",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-003-02",
                            "activity_desc": "UBAT GIGI, SABUN PEMBERSIH, ALAT SOLEK, BEDAK MUKA, KRIM RAMBUT, MINYAK RAMBUT ATAU SYAMPU",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-003-03",
                            "activity_desc": "UBAT GIGI, SABUN PEMBERSIH, ALAT SOLEK, BEDAK MUKA, KRIM RAMBUT, MINYAK RAMBUT ATAU SYAMPU",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-003-04",
                            "activity_desc": "UBAT GIGI, SABUN PEMBERSIH, ALAT SOLEK, BEDAK MUKA, KRIM/MINYAK RAMBUT @ SYAMPU",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-003-05",
                            "activity_desc": "UBAT GIGI, SABUN PEMBERSIH, ALAT SOLEK, BEDAK MUKA, KRIM RAMBUT, MINYAK RAMBUT ATAU SYAMPU",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-004-01",
                            "activity_desc": "PINGGAN MANGKUK DAN PERIUK",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-004-02",
                            "activity_desc": "PINGGAN MANGKUK DAN PERIUK",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-004-03",
                            "activity_desc": "PINGGAN MANGKUK DAN PERIUK",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-004-04",
                            "activity_desc": "PINGGAN MANGKUK DAN PERIUK",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-004-05",
                            "activity_desc": "PINGGAN MANGKUK DAN PERIUK",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-005-01",
                            "activity_desc": "PERALATAN KEPERLUAN RUMAH LAIN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-005-02",
                            "activity_desc": "PERALATAN KEPERLUAN RUMAH LAIN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-005-03",
                            "activity_desc": "PERALATAN KEPERLUAN RUMAH LAIN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-005-04",
                            "activity_desc": "PERALATAN KEPERLUAN RUMAH LAIN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712050",
                            "object_desc": "LESEN PERINDUSTRIAN PERALATAN & KEPERLUAN RUMAH",
                            "activity_code": "20-005-05",
                            "activity_desc": "PERALATAN KEPERLUAN RUMAH LAIN",
                            "transaction_code": "11028",
                            "transaction_desc": "PERALATAN KEPERLUAN RUMAH",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "00-001-06",
                            "activity_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI (KTK)",
                            "transaction_code": "11105",
                            "transaction_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-001-01",
                            "activity_desc": "PERMAIDANI, BENANG, TEKSTIL & BAHAN YG SEJENIS",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-001-02",
                            "activity_desc": "PERMAIDANI, BENANG, TEKSTIL & BAHAN YG SEJENIS",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-001-03",
                            "activity_desc": "PERMAIDANI, BENANG, TEKSTIL & BAHAN YG SEJENIS",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-001-04",
                            "activity_desc": "PERMAIDANI, BENANG, TEKSTIL & BAHAN YG SEJENIS",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-001-05",
                            "activity_desc": "PERMAIDANI, BENANG, TEKSTIL & BAHAN YG SEJENIS",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-002-01",
                            "activity_desc": "TALI BENANG,TALI PLASTIK,TALI GUNI DAN JERAMI ASLI LAIN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-002-02",
                            "activity_desc": "TALI BENANG,TALI PLASTIK,TALI GUNI DAN JERAMI ASLI LAIN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-002-03",
                            "activity_desc": "TALI BENANG,TALI PLASTIK,TALI GUNI DAN JERAMI ASLI LAIN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-002-04",
                            "activity_desc": "TALI BENANG,TALI PLASTIK,TALI GUNI DAN JERAMI ASLI LAIN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-002-05",
                            "activity_desc": "TALI BENANG,TALI PLASTIK,TALI GUNI DAN JERAMI ASLI LAIN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-003-01",
                            "activity_desc": "KILANG MENGAIT ATAU MENENUN, MEMBUAT FABRIK, TEKSTIL DAN KILANG PAKAIAN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-003-02",
                            "activity_desc": "KILANG MENGAIT ATAU MENENUN, MEMBUAT FABRIK, TEKSTIL DAN KILANG PAKAIAN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-003-03",
                            "activity_desc": "KILANG MENGAIT ATAU MENENUN, MEMBUAT FABRIK, TEKSTIL DAN KILANG PAKAIAN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-003-04",
                            "activity_desc": "KILANG MENGAIT ATAU MENENUN, MEMBUAT FABRIK, TEKSTIL DAN KILANG PAKAIAN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-003-05",
                            "activity_desc": "KILANG MENGAIT ATAU MENENUN, MEMBUAT FABRIK, TEKSTIL DAN KILANG PAKAIAN > 501M",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-004-01",
                            "activity_desc": "BATIK DAN SONGKET",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-004-02",
                            "activity_desc": "BATIK DAN SONGKET",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-004-03",
                            "activity_desc": "BATIK DAN SONGKET",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-004-04",
                            "activity_desc": "BATIK DAN SONGKET",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-004-05",
                            "activity_desc": "BATIK DAN SONGKET",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-005-01",
                            "activity_desc": "SARUNG KUSYEN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-005-02",
                            "activity_desc": "SARUNG KUSYEN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-005-03",
                            "activity_desc": "SARUNG KUSYEN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-005-04",
                            "activity_desc": "SARUNG KUSYEN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-005-05",
                            "activity_desc": "SARUNG KUSYEN",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-006-01",
                            "activity_desc": "BAHAN LAIN DARI KAIN DAN JERAMI",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-006-02",
                            "activity_desc": "BAHAN LAIN DARI KAIN DAN JERAMI",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-006-03",
                            "activity_desc": "BAHAN LAIN DARI KAIN DAN JERAMI",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-006-04",
                            "activity_desc": "BAHAN LAIN DARI KAIN DAN JERAMI",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712055",
                            "object_desc": "LESEN PERINDUSTRIAN KAIN & JERAMI",
                            "activity_code": "19-006-05",
                            "activity_desc": "BAHAN LAIN DARI KAIN DAN JERAMI",
                            "transaction_code": "11058",
                            "transaction_desc": "KAIN DAN JERAMI",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "00-001-07",
                            "activity_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA (KTK)",
                            "transaction_code": "11106",
                            "transaction_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-001-01",
                            "activity_desc": "ASID, PELARUT, ALKALI",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-001-02",
                            "activity_desc": "ASID, PELARUT, ALKALI",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-001-03",
                            "activity_desc": "ASID, PELARUT, ALKALI",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-001-04",
                            "activity_desc": "ASID, PELARUT, ALKALI",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-001-05",
                            "activity_desc": "ASID, PELARUT, ALKALI",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-002-01",
                            "activity_desc": "KALSIUM KARBIDA & SEJENIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-002-02",
                            "activity_desc": "KALSIUM KARBIDA & SEJENIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-002-03",
                            "activity_desc": "KALSIUM KARBIDA & SEJENIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-002-04",
                            "activity_desc": "KALSIUM KARBIDA & SEJENIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-002-05",
                            "activity_desc": "KALSIUM KARBIDA & SEJENIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-003-01",
                            "activity_desc": "CECAIR BERBAHAYA > 2LITER@ 23KG",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-003-02",
                            "activity_desc": "CECAIR BERBAHAYA > 2LITER@ 23KG",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-003-03",
                            "activity_desc": "CECAIR BERBAHAYA > 2LITER@ 23KG",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-003-04",
                            "activity_desc": "CECAIR BERBAHAYA > 2LITER@ 23KG",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-003-05",
                            "activity_desc": "CECAIR BERBAHAYA > 2LITER@ 23KG",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-004-01",
                            "activity_desc": "PETROL/DIESEL/LPG/LNG & GAS LAIN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-004-06",
                            "activity_desc": "PETROL/DIESEL/LPG/LNG & GAS LAIN < 10,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-004-07",
                            "activity_desc": "PETROL/DIESEL/LPG/LNG & GAS LAIN ANTARA 10,001 & 250,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-004-08",
                            "activity_desc": "PETROL/DIESEL/LPG/LNG & GAS LAIN < 250,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-005-01",
                            "activity_desc": "MINYAK TANAH & BAHAN API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-005-06",
                            "activity_desc": "MINYAK TANAH & BAHAN API < 10,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-005-07",
                            "activity_desc": "MINYAK TANAH & BAHAN API ANTARA 10,001 & 250,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-005-08",
                            "activity_desc": "MINYAK TANAH & BAHAN API < 250,000 LITER",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-006-01",
                            "activity_desc": "MINYAK PELINCIR & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-006-02",
                            "activity_desc": "MINYAK PELINCIR & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-006-03",
                            "activity_desc": "MINYAK PELINCIR & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-006-04",
                            "activity_desc": "MINYAK PELINCIR & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-006-05",
                            "activity_desc": "MINYAK PELINCIR & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-007-01",
                            "activity_desc": "BAJA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-007-02",
                            "activity_desc": "BAJA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-007-03",
                            "activity_desc": "BAJA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-007-04",
                            "activity_desc": "BAJA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-007-05",
                            "activity_desc": "BAJA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-008-01",
                            "activity_desc": "RACUN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-008-02",
                            "activity_desc": "RACUN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-008-03",
                            "activity_desc": "RACUN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-008-04",
                            "activity_desc": "RACUN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-008-05",
                            "activity_desc": "RACUN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-009-01",
                            "activity_desc": "BAHAN LETUPAN, MERCUN & BUNGA API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-009-02",
                            "activity_desc": "BAHAN LETUPAN, MERCUN & BUNGA API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "800.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-009-03",
                            "activity_desc": "BAHAN LETUPAN, MERCUN & BUNGA API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-009-04",
                            "activity_desc": "BAHAN LETUPAN, MERCUN & BUNGA API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-009-05",
                            "activity_desc": "BAHAN LETUPAN, MERCUN & BUNGA API",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "800.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-010-01",
                            "activity_desc": "MANCIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-010-02",
                            "activity_desc": "MANCIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-010-03",
                            "activity_desc": "MANCIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-010-04",
                            "activity_desc": "MANCIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-010-05",
                            "activity_desc": "MANCIS",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-011-01",
                            "activity_desc": "CAT, SELULOS & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-011-02",
                            "activity_desc": "CAT, SELULOS & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-011-03",
                            "activity_desc": "CAT, SELULOS & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-011-04",
                            "activity_desc": "CAT, SELULOS & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-011-05",
                            "activity_desc": "CAT, SELULOS & SEJENISNYA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-012-01",
                            "activity_desc": "UBAT FARMASI & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-012-02",
                            "activity_desc": "UBAT FARMASI & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-012-03",
                            "activity_desc": "UBAT FARMASI & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-012-04",
                            "activity_desc": "UBAT FARMASI & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-012-05",
                            "activity_desc": "UBAT FARMASI & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-013-01",
                            "activity_desc": "UBAT NYAMUK, PENYEMBUR SERANGGA & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-013-02",
                            "activity_desc": "UBAT NYAMUK, PENYEMBUR SERANGGA & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-013-03",
                            "activity_desc": "UBAT NYAMUK, PENYEMBUR SERANGGA & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-013-04",
                            "activity_desc": "UBAT NYAMUK, PENYEMBUR SERANGGA & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-013-05",
                            "activity_desc": "UBAT NYAMUK, PENYEMBUR SERANGGA & PRODUK BERKAITAN",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-014-01",
                            "activity_desc": "BAHAN PETROLEUM & CAMPURAN PETROLEUM",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-014-02",
                            "activity_desc": "BAHAN PETROLEUM & CAMPURAN PETROLEUM",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-014-03",
                            "activity_desc": "BAHAN PETROLEUM & CAMPURAN PETROLEUM",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-014-04",
                            "activity_desc": "BAHAN PETROLEUM & CAMPURAN PETROLEUM",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-014-05",
                            "activity_desc": "BAHAN PETROLEUM & CAMPURAN PETROLEUM",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-015-01",
                            "activity_desc": "AKTIVITI LAIN YANG GUNA @ HASIL BAHAN KIMIA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-015-02",
                            "activity_desc": "AKTIVITI LAIN YANG GUNA @ HASIL BAHAN KIMIA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-015-03",
                            "activity_desc": "AKTIVITI LAIN YANG GUNA @ HASIL BAHAN KIMIA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-015-04",
                            "activity_desc": "AKTIVITI LAIN YANG GUNA @ HASIL BAHAN KIMIA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712060",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN KIMIA",
                            "activity_code": "15-015-05",
                            "activity_desc": "AKTIVITI LAIN YANG GUNA @ HASIL BAHAN KIMIA",
                            "transaction_code": "11029",
                            "transaction_desc": "BAHAN KIMIA DAN PETROLEUM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "00-001-08",
                            "activity_desc": "LESEN PERINDUSTRIAN, PERUSAHAAN, PEMASANGAN & KEJURUTERAAN (KTK)",
                            "transaction_code": "11107",
                            "transaction_desc": "PERINDUSTRIAN, PERUSAHAAN, PEMASANGAN & KEJURUTERAAN (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-001-01",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-001-02",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-001-03",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "3000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-001-04",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-001-05",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-002-01",
                            "activity_desc": "LOJI PEMASANGAN KERETA MOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-002-02",
                            "activity_desc": "LOJI PEMASANGAN KERETA MOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-002-03",
                            "activity_desc": "LOJI PEMASANGAN KERETA MOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "2000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-002-04",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-002-05",
                            "activity_desc": "BADAN KERETA MOTOR ATAU KENDERAAN BERJENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-003-01",
                            "activity_desc": "ENJIN KENDERAAN ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-003-02",
                            "activity_desc": "ENJIN KENDERAAN ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-003-03",
                            "activity_desc": "ENJIN KENDERAAN ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-003-04",
                            "activity_desc": "ENJIN KENDERAAN ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-003-05",
                            "activity_desc": "ENJIN KENDERAAN ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-004-01",
                            "activity_desc": "ALAT GANTI & ALAT TAMBAHAN KENDERAAN BERMOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-004-02",
                            "activity_desc": "ALAT GANTI & ALAT TAMBAHAN KENDERAAN BERMOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-004-03",
                            "activity_desc": "ALAT GANTI & ALAT TAMBAHAN KENDERAAN BERMOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-004-04",
                            "activity_desc": "ALAT GANTI & ALAT TAMBAHAN KENDERAAN BERMOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-004-05",
                            "activity_desc": "ALAT GANTI & ALAT TAMBAHAN KENDERAAN BERMOTOR ATAU JENTERA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-005-01",
                            "activity_desc": "PENYAMAN UDARA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-005-02",
                            "activity_desc": "PENYAMAN UDARA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-005-03",
                            "activity_desc": "PENYAMAN UDARA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-005-04",
                            "activity_desc": "PENYAMAN UDARA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-005-05",
                            "activity_desc": "PENYAMAN UDARA",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-006-01",
                            "activity_desc": "MEMBAIKI, MENGECAT DAN SERVIS KENDERAAN BERMOTOR, JENTERA ATAU MESIN BERAT",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-006-02",
                            "activity_desc": "MEMBAIKI, MENGECAT DAN SERVIS KENDERAAN BERMOTOR, JENTERA ATAU MESIN BERAT < 500",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-006-03",
                            "activity_desc": "MEMBAIKI, MENGECAT DAN SERVIS KENDERAAN BERMOTOR, JENTERA ATAU MESIN BERAT",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-006-04",
                            "activity_desc": "MEMBAIKI, MENGECAT & SERVIS KENDERAAN BERMOTOR, JENTERA @ MESIN BERAT",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-006-05",
                            "activity_desc": "MEMBAIKI, MENGECAT & SERVIS KENDERAAN BERMOTOR, JENTERA @ MESIN BERAT",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-007-01",
                            "activity_desc": "ALAT ELEKTRONIK, ELEKTRIK ATAU MEKANIKAL",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-007-02",
                            "activity_desc": "ALAT ELEKTRONIK, ELEKTRIK ATAU MEKANIKAL",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-007-03",
                            "activity_desc": "ALAT ELEKTRONIK, ELEKTRIK ATAU MEKANIKAL",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-007-04",
                            "activity_desc": "ALAT ELEKTRONIK, ELEKTRIK ATAU MEKANIKAL",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-007-05",
                            "activity_desc": "ALAT ELEKTRONIK, ELEKTRIK ATAU MEKANIKAL",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-008-01",
                            "activity_desc": "KERJA KEJURUTERAAN DAN ELEKTRIK",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-008-02",
                            "activity_desc": "KERJA KEJURUTERAAN DAN ELEKTRIK",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-008-03",
                            "activity_desc": "KERJA KEJURUTERAAN DAN ELEKTRIK",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-008-04",
                            "activity_desc": "KERJA KEJURUTERAAN DAN ELEKTRIK",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-008-05",
                            "activity_desc": "KERJA KEJURUTERAAN DAN ELEKTRIK",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-009-01",
                            "activity_desc": "KERJA ELECTRO-PLATING DAN GULVANISING",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-009-02",
                            "activity_desc": "KERJA ELECTRO-PLATING DAN GULVANISING",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-009-03",
                            "activity_desc": "KERJA ELECTRO-PLATING DAN GULVANISING",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-009-04",
                            "activity_desc": "KERJA ELECTRO-PLATING DAN GULVANISING",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-009-05",
                            "activity_desc": "KERJA ELECTRO-PLATING DAN GULVANISING",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-010-01",
                            "activity_desc": "KERJA KIMPALAN",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-010-02",
                            "activity_desc": "KERJA KIMPALAN",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-010-03",
                            "activity_desc": "KERJA KIMPALAN",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-010-04",
                            "activity_desc": "KERJA KIMPALAN",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712070",
                            "object_desc": "LESEN PERINDUSTRIAN,PERUSAHAAN,PEMASANGAN DAN KEJURUTERAAN",
                            "activity_code": "21-010-05",
                            "activity_desc": "KERJA KIMPALAN",
                            "transaction_code": "11030",
                            "transaction_desc": "KEJURUTERAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "00-001-09",
                            "activity_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM (KTK)",
                            "transaction_code": "11108",
                            "transaction_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM  (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-001-01",
                            "activity_desc": "SUASA, AMALGAM & BAHAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-001-02",
                            "activity_desc": "SUASA, AMALGAM & BAHAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-001-03",
                            "activity_desc": "SUASA, AMALGAM & BAHAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-002-01",
                            "activity_desc": "ALUMINIUM, TEMBAGA,EMAS, PERAK, PIUTER, BESI, TIMAH PUTIH,KELULI & LOGAM LAIN (MENJUAL/MEMBERI PERKHDMATAN)",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-002-02",
                            "activity_desc": "ALUMINIUM, TEMBAGA,EMAS, PERAK, PIUTER, BESI, TIMAH PUTIH,KELULI & LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-002-03",
                            "activity_desc": "ALUMINIUM, TEMBAGA,EMAS, PERAK, PIUTER, BESI, TIMAH PUTIH,KELULI & LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-002-04",
                            "activity_desc": "ALUMINIUM, TEMBAGA,EMAS, PERAK, PIUTER, BESI, TIMAH PUTIH,KELULI & LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-002-05",
                            "activity_desc": "ALUMINIUM, TEMBAGA,EMAS, PERAK, PIUTER, BESI, TIMAH PUTIH,KELULI & LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-003-01",
                            "activity_desc": "MELEBUR BIJIH TIMAH, BESI & BAHAN LOGAM",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-003-02",
                            "activity_desc": "MELEBUR BIJIH TIMAH, BESI & BAHAN LOGAM",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-003-03",
                            "activity_desc": "MELEBUR BIJIH TIMAH, BESI & BAHAN LOGAM",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-003-04",
                            "activity_desc": "MELEBUR BIJIH TIMAH, BESI & BAHAN LOGAM",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-003-05",
                            "activity_desc": "MELEBUR BIJIH TIMAH, BESI & BAHAN LOGAM",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-004-01",
                            "activity_desc": "LOGAM BERNILAI & BATU PERMATA",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-004-02",
                            "activity_desc": "LOGAM BERNILAI & BATU PERMATA",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-004-03",
                            "activity_desc": "LOGAM BERNILAI & BATU PERMATA",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-004-04",
                            "activity_desc": "LOGAM BERNILAI & BATU PERMATA",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-004-05",
                            "activity_desc": "LOGAM BERNILAI & BATU PERMATA",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-005-01",
                            "activity_desc": "LOGAM SEKERAP",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-005-02",
                            "activity_desc": "LOGAM SEKERAP",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-005-03",
                            "activity_desc": "LOGAM SEKERAP",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-005-04",
                            "activity_desc": "LOGAM SEKERAP",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-005-05",
                            "activity_desc": "LOGAM SEKERAP",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-006-01",
                            "activity_desc": "AUTOMOBIL ALAT GANTIAN & AKSESORI MESIN/MOTOR/KENDERAAN BERMOTOR",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-006-02",
                            "activity_desc": "AUTOMOBIL ALAT GANTIAN & AKSESORI MESIN/MOTOR/KENDERAAN BERMOTOR",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-006-03",
                            "activity_desc": "AUTOMOBIL ALAT GANTIAN & AKSESORI MESIN/MOTOR/KENDERAAN BERMOTOR",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-006-04",
                            "activity_desc": "AUTOMOBIL ALAT GANTIAN & AKSESORI MESIN/MOTOR/KENDERAAN BERMOTOR",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-006-05",
                            "activity_desc": "AUTOMOBIL ALAT GANTIAN & AKSESORI MESIN/MOTOR/KENDERAAN BERMOTOR",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-007-01",
                            "activity_desc": "BASIKAL & MESIN RINGAN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-007-02",
                            "activity_desc": "BASIKAL & MESIN RINGAN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-007-03",
                            "activity_desc": "BASIKAL & MESIN RINGAN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-007-04",
                            "activity_desc": "BASIKAL & MESIN RINGAN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-007-05",
                            "activity_desc": "BASIKAL & MESIN RINGAN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-008-01",
                            "activity_desc": "PAM & PENAPIS",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-008-02",
                            "activity_desc": "PAM & PENAPIS",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-008-03",
                            "activity_desc": "PAM & PENAPIS",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-008-04",
                            "activity_desc": "PAM & PENAPIS",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-008-05",
                            "activity_desc": "PAM & PENAPIS",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-009-01",
                            "activity_desc": "PERUSAHAAN LOGAM @ PENGHASILAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-009-02",
                            "activity_desc": "PERUSAHAAN LOGAM @ PENGHASILAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "600.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-009-03",
                            "activity_desc": "PERUSAHAAN LOGAM @ PENGHASILAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-009-04",
                            "activity_desc": "PERUSAHAAN LOGAM @ PENGHASILAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712075",
                            "object_desc": "LESEN PERINDUSTRIAN BAHAN LOGAM",
                            "activity_code": "16-009-05",
                            "activity_desc": "PERUSAHAAN LOGAM @ PENGHASILAN LOGAM LAIN",
                            "transaction_code": "11059",
                            "transaction_desc": "BAHAN LOGAM",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712080",
                            "object_desc": "LESEN PERKHIDMATAN",
                            "activity_code": "00-000-06",
                            "activity_desc": "CAJ PERTUKARAN ALAMAT PREMIS",
                            "transaction_code": "11031",
                            "transaction_desc": "PERKHIDMATAN",
                            "amount": "10.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712080",
                            "object_desc": "LESEN PERKHIDMATAN",
                            "activity_code": "00-000-09",
                            "activity_desc": "LAIN-LAIN BAYARAN",
                            "transaction_code": "11031",
                            "transaction_desc": "PERKHIDMATAN",
                            "amount": "50.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712080",
                            "object_desc": "LESEN PERKHIDMATAN",
                            "activity_code": "00-000-10",
                            "activity_desc": "CAJ BAYARAN PROSES",
                            "transaction_code": "11031",
                            "transaction_desc": "PERKHIDMATAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-00",
                            "activity_desc": "BIL LOT TEMPAT KERETA (2-50)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "500.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-01",
                            "activity_desc": "BIL LOT TEMPAT KERETA (51-100)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "1000.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-02",
                            "activity_desc": "BIL LOT TEMPAT KERETA (101-200)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "1500.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-03",
                            "activity_desc": "BIL LOT TEMPAT KERETA (201-300)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "2000.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-04",
                            "activity_desc": "BIL LOT TEMPAT KERETA (301-400)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "2500.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712085",
                            "object_desc": "LESEN TEMPAT LETAK KERETA",
                            "activity_code": "07-001-05",
                            "activity_desc": "BIL LOT TEMPAT KERETA (401-500)",
                            "transaction_code": "11047",
                            "transaction_desc": "TEMPAT LETAK KERETA",
                            "amount": "3000.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712086",
                            "object_desc": "LESEN PEJABAT URUSAN",
                            "activity_code": "00-001-10",
                            "activity_desc": "LESEN PEJABAT URUSAN (KTK)",
                            "transaction_code": "11109",
                            "transaction_desc": "LESEN PEJABAT URUSAN (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "00-001-19",
                            "activity_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN(KTK)",
                            "transaction_code": "11118",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN(KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-001-01",
                            "activity_desc": "RAWATAN MUKA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-001-02",
                            "activity_desc": "RAWATAN MUKA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-001-03",
                            "activity_desc": "RAWATAN MUKA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-001-04",
                            "activity_desc": "RAWATAN MUKA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-002-01",
                            "activity_desc": "MERIAS KUKU TANGAN DAN KAKI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-002-02",
                            "activity_desc": "MERIAS KUKU TANGAN DAN KAKI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61- 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-002-03",
                            "activity_desc": "MERIAS KUKU TANGAN DAN KAKI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101-200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-002-04",
                            "activity_desc": "MERIAS KUKU TANGAN DAN KAKI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-003-01",
                            "activity_desc": "MENANGGALKAN BULU BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-003-02",
                            "activity_desc": "MENANGGALKAN BULU BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-003-03",
                            "activity_desc": "MENANGGALKAN BULU BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-003-04",
                            "activity_desc": "MENANGGALKAN BULU BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-004-01",
                            "activity_desc": "DANDAN RAMBUT",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-004-02",
                            "activity_desc": "DANDAN RAMBUT",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-004-03",
                            "activity_desc": "DANDAN RAMBUT",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-004-04",
                            "activity_desc": "DANDAN RAMBUT",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-005-01",
                            "activity_desc": "MENCACAH",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-005-02",
                            "activity_desc": "MENCACAH",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-005-03",
                            "activity_desc": "MENCACAH",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-005-04",
                            "activity_desc": "MENCACAH",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-006-01",
                            "activity_desc": "SOLEKAN DAN DANDANAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-006-02",
                            "activity_desc": "SOLEKAN DAN DANDANAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-006-03",
                            "activity_desc": "SOLEKAN DAN DANDANAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-006-04",
                            "activity_desc": "SOLEKAN DAN DANDANAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-007-01",
                            "activity_desc": "MELANGSINGKAN BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-007-02",
                            "activity_desc": "MELANGSINGKAN BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-007-03",
                            "activity_desc": "MELANGSINGKAN BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-007-04",
                            "activity_desc": "MELANGSINGKAN BADAN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-008-01",
                            "activity_desc": "MANDI HERBA, SUSU DAN BUNGA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-008-02",
                            "activity_desc": "MANDI HERBA, SUSU DAN BUNGA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-008-03",
                            "activity_desc": "MANDI HERBA, SUSU DAN BUNGA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-008-04",
                            "activity_desc": "MANDI HERBA, SUSU DAN BUNGA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 200 MP",
                            "min_size": "201",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-009-01",
                            "activity_desc": "LULUR",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-009-02",
                            "activity_desc": "LULUR",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 - 100MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-009-03",
                            "activity_desc": "LULUR",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-009-04",
                            "activity_desc": "LULUR",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-010-01",
                            "activity_desc": "LAIN-LAIN RAWATAN KECANTIKAN YANG DIBENARKAN OLEH PIHAK BERKUASA TEMPATAN MELESEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "< 60 MP",
                            "min_size": "0",
                            "max_size": "60"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-010-02",
                            "activity_desc": "LAIN-LAIN RAWATAN KECANTIKAN YANG DIBENARKAN OLEH PIHAK BERKUASA TEMPATAN MELESEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "61 -100 MP",
                            "min_size": "61",
                            "max_size": "100"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-010-03",
                            "activity_desc": "LAIN RAWATAN KECANTIKAN YANG DIBENARKAN OLEH PIHAK BERKUASA TEMPATAN MELESEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "101 - 200 MP",
                            "min_size": "101",
                            "max_size": "200"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-010-04",
                            "activity_desc": "LAIN-LAIN RAWATAN KECANTIKAN YANG DIBENARKAN OLEH PIHAK BERKUASA TEMPATAN MELESEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "500.00",
                            "activity": "",
                            "size": "> 201 MP",
                            "min_size": "202",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-012-01",
                            "activity_desc": "URUTAN TRADISIONAL",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-013-01",
                            "activity_desc": "URUTAN ORANG KURANG UPAYA",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-014-01",
                            "activity_desc": "REFLEKSOLOGI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-015-01",
                            "activity_desc": "AROMATERAPI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-016-01",
                            "activity_desc": "URUTAN MODEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-017-01",
                            "activity_desc": "FISIOTERAPI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-018-01",
                            "activity_desc": "AKUPUNTUR",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-019-01",
                            "activity_desc": "BEKAM",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-020-01",
                            "activity_desc": "SAUNA/SPA DAN JAKUZI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-021-01",
                            "activity_desc": "AEROBIK/FITNESS CENTRE/GIMNASIUM",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-022-01",
                            "activity_desc": "PUSAT MEDITASI",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712090",
                            "object_desc": "LESEN PENJAGAAN KESIHATAN & KECANTIKAN",
                            "activity_code": "09-023-01",
                            "activity_desc": "LAIN-LAIN RAWATAN KESIHATAN YANG DIBENARKAN OLEH PIHAK BERKUASA MELESEN",
                            "transaction_code": "11032",
                            "transaction_desc": "PUSAT PENJAGAAN KESIHATAN DAN KECANTIKAN",
                            "amount": "100.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "00-001-11",
                            "activity_desc": "LESEN PERNIAGAAN (KTK)",
                            "transaction_code": "11110",
                            "transaction_desc": "LESEN PERNIAGAAN (KTK)",
                            "amount": "0.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "01-208-00",
                            "activity_desc": "PEJABAT URUSAN - SEHINGGA 90MP",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "01-209-00",
                            "activity_desc": "PEJABAT URUSAN - 90MP HINGGA 120MP",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "01-210-00",
                            "activity_desc": "PEJABAT URUSAN - MELEBIHI 120MP",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "600.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "01-211-00",
                            "activity_desc": "AKTIVITI YANG DIJALANKAN DI ATAS TEMPAT LETAK KERETA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "360.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-001-01",
                            "activity_desc": "AKUARIUM",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-001-04",
                            "activity_desc": "AKUARIUM",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-002-01",
                            "activity_desc": "BINATANG BELAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-002-04",
                            "activity_desc": "BINATANG BELAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-003-01",
                            "activity_desc": "APA2 PERNIAGAAN DR HASIL BINATANG TIDAK TERMASUK BURUNG LAYANG-LAYANG",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-003-04",
                            "activity_desc": "APA2 PERNIAGAAN DR HASIL BINATANG TIDAK TERMASUK BURUNG LAYANG-LAYANG",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-004-01",
                            "activity_desc": "BATERI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-004-04",
                            "activity_desc": "BATERI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-005-01",
                            "activity_desc": "MEMOTONG ATAU MENCANAI KACA ATAU MEMBUAT BINGKAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-005-04",
                            "activity_desc": "MEMOTONG ATAU MENCANAI KACA ATAU MEMBUAT BINGKAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "180.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-006-01",
                            "activity_desc": "COLOK, KERTAS SEMBAHYANG & BHN LAIN YG BERKAITAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-006-04",
                            "activity_desc": "COLOK, KERTAS SEMBAHYANG & BHN LAIN YG BERKAITAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-007-01",
                            "activity_desc": "PENYAMAN UDARA DAN AKSESORI KERETA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-007-04",
                            "activity_desc": "PENYAMAN UDARA DAN AKSESORI KERETA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-008-01",
                            "activity_desc": "DOBI DAN CUCIAN KERING",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-008-04",
                            "activity_desc": "DOBI DAN CUCIAN KERING",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-009-01",
                            "activity_desc": "STESEN MENGISI MINYAK PETROL, DIESEL,LPG, LNG & GAS LAIN HINGGA 100,000 LITER",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "600.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-009-02",
                            "activity_desc": "STESEN MENGISI MINYAK PETROL, DIESEL,LPG, LNG & GAS LAIN HINGGA 100,000 LITER",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "600.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-009-11",
                            "activity_desc": "STESEN MENGISI MINYAK PETROL, DIESEL,LPG, LNG & GAS LAIN DRPD 100,000 LITER BAGI TIAP-TIAP 50,000 LITER ATAU SEBAHAGIANNYA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-009-12",
                            "activity_desc": "STESEN MENGISI MINYAK PETROL, DIESEL,LPG, LNG & GAS LAIN DRPD 100,000 LITER BAGI TIAP-TIAP 50,000 LITER ATAU SEBAHAGIANNYA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-010-01",
                            "activity_desc": "MEMBAIKI, MEMBUAT SEMULA & MENJUAL BARANGAN ELEKTRIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-010-04",
                            "activity_desc": "MEMBAIKI, MEMBUAT SEMULA & MENJUAL BARANGAN ELEKTRIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-011-01",
                            "activity_desc": "MEMBAIKI, MENGECAT ATAU SERVIS KENDERAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-011-04",
                            "activity_desc": "MEMBAIKI, MENGECAT ATAU SERVIS KENDERAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-012-01",
                            "activity_desc": "MENGETUK, PEMATERIAN ATAU MENGECAT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-012-04",
                            "activity_desc": "MENGETUK, PEMATERIAN ATAU MENGECAT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-013-01",
                            "activity_desc": "KEDAI BARANG BINAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-013-04",
                            "activity_desc": "KEDAI BARANG BINAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-014-01",
                            "activity_desc": "IKLAN, PAPAN TANDA,PAPAN SENI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-014-04",
                            "activity_desc": "IKLAN, PAPAN TANDA,PAPAN SENI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-015-01",
                            "activity_desc": "MEMPROSES GAMBAR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-015-04",
                            "activity_desc": "MEMPROSES GAMBAR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-016-01",
                            "activity_desc": "TADIKA/TASKA/NURSERI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-017-01",
                            "activity_desc": "SEKOLAH PERSENDIRIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-018-01",
                            "activity_desc": "IPTS/KOLEJ SWASTA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-019-01",
                            "activity_desc": "INSTITUSI PENDIDIKAN LAIN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-020-01",
                            "activity_desc": "AKADEMI LAIN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-021-01",
                            "activity_desc": "PUSAT TUSYEN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "240.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-022-01",
                            "activity_desc": "BENGKEL PERABOT,PERTUKANGAN @ KUSYEN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-022-02",
                            "activity_desc": "BENGKEL PERABOT,PERTUKANGAN @ KUSYEN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-022-04",
                            "activity_desc": "BENGKEL PERABOT,PERTUKANGAN @ KUSYEN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-023-01",
                            "activity_desc": "BARANG TERPAKAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-023-04",
                            "activity_desc": "BARANG TERPAKAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-024-01",
                            "activity_desc": "MENCUCI @ MENGILATKAN KENDERAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-024-02",
                            "activity_desc": "MENCUCI @ MENGILATKAN KENDERAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-024-04",
                            "activity_desc": "MENCUCI @ MENGILATKAN KENDERAAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-025-01",
                            "activity_desc": "PERKHIDMATAN VALET",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-026-01",
                            "activity_desc": "PUSAT PENJAGAAN PERSENDIRIAN @ SWASTA: ORANG TUA ATAU KANAK-KANAK CACAT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-027-01",
                            "activity_desc": "PUSAT KEBAJIKAN PERSENDIRIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-028-01",
                            "activity_desc": "PUSAT KEBAJIKAN BUKAN PERSENDIRIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "50.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-029-01",
                            "activity_desc": "KELAB PERSENDIRIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-030-01",
                            "activity_desc": "PUSAT REKREASI PERSENDIRIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-031-01",
                            "activity_desc": "KENDERAAN TERPAKAI ATAU LELONG",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-031-04",
                            "activity_desc": "KENDERAAN TERPAKAI ATAU LELONGN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-032-01",
                            "activity_desc": "KENDERAAN BARU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-032-04",
                            "activity_desc": "KENDERAAN BARU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-033-01",
                            "activity_desc": "STUDIO LATIHAN MUZIK/TARIAN/NYANYIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-034-01",
                            "activity_desc": "KIOSK (DLM BGN @ PUSAT MEMBELI-BELAH)",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "180.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 6M2",
                            "min_size": "0",
                            "max_size": "6"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-034-04",
                            "activity_desc": "KIOSK (DLM BGN @ PUSAT MEMBELI-BELAH)",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 6M2",
                            "min_size": "7",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-035-01",
                            "activity_desc": "PAJAK GADAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-035-04",
                            "activity_desc": "PAJAK GADAI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-036-01",
                            "activity_desc": "KEDAI CERMIN MATA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-036-04",
                            "activity_desc": "KEDAI CERMIN MATA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-037-01",
                            "activity_desc": "PASARAYA, EMPORIUM @ PASARAYA BESAR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "< 500M2",
                            "min_size": "0",
                            "max_size": "500"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-037-02",
                            "activity_desc": "PASARAYA, EMPORIUM @ PASARAYA BESAR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 501M2",
                            "min_size": "502",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-037-03",
                            "activity_desc": "PASARAYA, EMPORIUM @ PASARAYA BESAR 1001M2 HINGGA 2000M2",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "2000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-037-04",
                            "activity_desc": "PASARAYA, EMPORIUM @ PASARAYA BESAR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "4000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "> 2000M2",
                            "min_size": "2001",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-038-01",
                            "activity_desc": "PERNIAGAAN PERCETAKAN ATAU MENJILID BUKU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-038-02",
                            "activity_desc": "PERNIAGAAN PERCETAKAN ATAU MENJILID BUKU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-038-04",
                            "activity_desc": "PERNIAGAAN PERCETAKAN ATAU MENJILID BUK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-039-01",
                            "activity_desc": "KASET,PITA, REKOD,CAKERA PADAT ATAU CAKERA DIGITAL VIDEO (JUAL DAN SEWA)",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-039-02",
                            "activity_desc": "KASET,PITA, REKOD,CAKERA PADAT ATAU CAKERA DIGITAL VIDEO (JUAL DAN SEWA)",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-039-04",
                            "activity_desc": "KASET,PITA, REKOD,CAKERA PADAT ATAU CAKERA DIGITAL VIDEO (JUAL DAN SEWA)",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-040-01",
                            "activity_desc": "KEDAI JAM",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-041-01",
                            "activity_desc": "KEDAI ALAT TULIS",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-041-04",
                            "activity_desc": "KEDAI ALAT TULIS",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-042-01",
                            "activity_desc": "KEDAI BUKU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-042-04",
                            "activity_desc": "KEDAI BUKU",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-043-01",
                            "activity_desc": "KEDAI ELEKTRIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-043-04",
                            "activity_desc": "KEDAI ELEKTRIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-044-01",
                            "activity_desc": "KEDAI PERABOT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-044-02",
                            "activity_desc": "KEDAI PERABOT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-044-04",
                            "activity_desc": "KEDAI PERABOT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-045-01",
                            "activity_desc": "PERKHIDMATAN KAWALAN KESELAMATAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-046-01",
                            "activity_desc": "PUSAT ATAU STUDIO RAKAMAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-047-01",
                            "activity_desc": "KERANDA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-047-02",
                            "activity_desc": "KERANDA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-047-04",
                            "activity_desc": "KERANDA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-048-01",
                            "activity_desc": "ALAT ATAU KELENGKAPAN MUZIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-048-02",
                            "activity_desc": "ALAT ATAU KELENGKAPAN MUZIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBUAT/MEMPROSES",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-048-04",
                            "activity_desc": "ALAT ATAU KELENGKAPAN MUZIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "500.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-049-01",
                            "activity_desc": "KEDAI PERJUDIAN ATAU RAMALAN NOMBOR",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "1000.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-050-01",
                            "activity_desc": "KEDAI TELEKOMUNIKASI ATAU WARTEL",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-051-01",
                            "activity_desc": "KEDAI BUNGA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-051-04",
                            "activity_desc": "KEDAI BUNGA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-052-01",
                            "activity_desc": "KEDAI KASUT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-052-04",
                            "activity_desc": "KEDAI KASUT",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-053-01",
                            "activity_desc": "FARMASI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-053-04",
                            "activity_desc": "FARMASI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-054-01",
                            "activity_desc": "KEDAI UBAT TRADISIONAL & HERBA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-054-04",
                            "activity_desc": "KEDAI UBAT TRADISIONAL & HERBA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-055-01",
                            "activity_desc": "TUKANG BESI",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-056-01",
                            "activity_desc": "KEDAI JAHIT DAN SULAM",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-057-01",
                            "activity_desc": "PERTUKANGAN BATU TERMASUK BATU NESAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "200.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-058-01",
                            "activity_desc": "PASAR MINI, KEDAI RUNCIT ATAU SERBANEKA",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "250.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-059-01",
                            "activity_desc": "MENJUAL PAKAIAN",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-059-02",
                            "activity_desc": "MENJUAL PAKAIAN/BUTIK",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-060-01",
                            "activity_desc": "KIRIMAN WANG",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-061-01",
                            "activity_desc": "PERTUKARAN WANG ASING",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "300.00",
                            "activity": "",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-062-01",
                            "activity_desc": "KEDAI EMAS",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "450.00",
                            "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                            "activity_code": "23-062-02",
                            "activity_desc": "KEDAI EMAS",
                            "transaction_code": "11014",
                            "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                            "amount": "400.00",
                            "activity": "MEMBORONG/MENYIMPAN",
                            "size": "",
                            "min_size": "0",
                            "max_size": "999999"
                        },
                        {
                            "object_code": "712990",
                            "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-063-01",
                                "activity_desc": "PERHIASAN RUMAH @ CENDERAMATA",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "250.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-063-02",
                                "activity_desc": "PERHIASAN RUMAH @ CENDERAMATA",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-064-01",
                                "activity_desc": "AKSESORI WANITA (",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "250.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-064-02",
                                "activity_desc": "AKSESORI WANITA",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-065-01",
                                "activity_desc": "PERALATAN SUKAN (",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "250.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-065-02",
                                "activity_desc": "PERALATAN SUKAN",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-066-01",
                                "activity_desc": "LAIN-LAIN PERNIAGAAN",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712990",
                                "object_desc": "LESEN PERNIAGAAN",
                                "activity_code": "23-066-02",
                                "activity_desc": "PELESENAN KAKI LIMA",
                                "transaction_code": "11014",
                                "transaction_desc": "LAIN-LAIN TRADE PERNIAGAAN",
                                "amount": "420.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-001-00",
                                "activity_desc": "20 BILIK KE BAWAH",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-002-00",
                                "activity_desc": "21 HINGGA 40 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-003-00",
                                "activity_desc": "41 HINGGA 60 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "1500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-004-00",
                                "activity_desc": "61 HINGGA 80 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "2000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-005-00",
                                "activity_desc": "81 HINGGA 100 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "2500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-006-00",
                                "activity_desc": "101 HINGGA 150 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "3000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-007-00",
                                "activity_desc": "151 HINGGA 200 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "3500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-008-00",
                                "activity_desc": "201 HINGGA 250 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "4000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-009-00",
                                "activity_desc": "251 HINGGA 300 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "4500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-010-00",
                                "activity_desc": "301 HINGGA 350 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "5000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-011-00",
                                "activity_desc": "351 HINGGA 400 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "5500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-012-00",
                                "activity_desc": "401 HINGGA 500 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "6000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712992",
                                "object_desc": "LESEN HOTEL",
                                "activity_code": "10-013-00",
                                "activity_desc": "MELEBIHI 501 BILIK",
                                "transaction_code": "11051",
                                "transaction_desc": "HOTEL",
                                "amount": "6500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712993",
                                "object_desc": "LESEN PUSAT SIBER & SIBER KAFE",
                                "activity_code": "11-001-00",
                                "activity_desc": "PUSAR SIBER - KELUASAN",
                                "transaction_code": "11052",
                                "transaction_desc": "PUSAT SIBER DAN SIBER KAFE",
                                "amount": "200.00",
                                "activity": "",
                                "size": "< 100 M PERSEGI",
                                "min_size": "0",
                                "max_size": "100"
                            },
                            {
                                "object_code": "712993",
                                "object_desc": "LESEN PUSAT SIBER & SIBER KAFE",
                                "activity_code": "11-002-00",
                                "activity_desc": "PUSAT SIBER - KELUASAN",
                                "transaction_code": "11052",
                                "transaction_desc": "PUSAT SIBER DAN SIBER KAFE",
                                "amount": "300.00",
                                "activity": "",
                                "size": "101-200 M PERSEGI",
                                "min_size": "101",
                                "max_size": "200"
                            },
                            {
                                "object_code": "712993",
                                "object_desc": "LESEN PUSAT SIBER & SIBER KAFE",
                                "activity_code": "11-003-00",
                                "activity_desc": "PUSAT SIBER - KELUASAN",
                                "transaction_code": "11052",
                                "transaction_desc": "PUSAT SIBER DAN SIBER KAFE",
                                "amount": "500.00",
                                "activity": "",
                                "size": "> 201 M PERSEGI",
                                "min_size": "202",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712994",
                                "object_desc": "LESEN KOLAM RENANG PERSENDIRIAN",
                                "activity_code": "13-001-00",
                                "activity_desc": "SAIZ KOLAM < 100 METER PERSEGI",
                                "transaction_code": "11053",
                                "transaction_desc": "KOLAM RENANG PERSENDIRIAN",
                                "amount": "400.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712994",
                                "object_desc": "LESEN KOLAM RENANG PERSENDIRIAN",
                                "activity_code": "13-002-00",
                                "activity_desc": "SAIZ KOLAM 100 - 500 METER PERSEGI",
                                "transaction_code": "11053",
                                "transaction_desc": "KOLAM RENANG PERSENDIRIAN",
                                "amount": "800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712994",
                                "object_desc": "LESEN KOLAM RENANG PERSENDIRIAN",
                                "activity_code": "13-003-00",
                                "activity_desc": "SAIZ KOLAM",
                                "transaction_code": "11053",
                                "transaction_desc": "KOLAM RENANG PERSENDIRIAN",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712995",
                                "object_desc": "LESEN PUSAT SUKAN PERSENDIRIAN",
                                "activity_code": "12-001-00",
                                "activity_desc": "PUSAT SUKAN PERSENDIRIAN KELUASAN < 500 METER PERSEGI",
                                "transaction_code": "11054",
                                "transaction_desc": "PUSAT SUKAN PERSENDIRIAN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712995",
                                "object_desc": "LESEN PUSAT SUKAN PERSENDIRIAN",
                                "activity_code": "12-002-00",
                                "activity_desc": "PUSAT SUKAN PERSENDIRIAN KELUASAN 501 - 1000 METER PERSEGI",
                                "transaction_code": "11054",
                                "transaction_desc": "PUSAT SUKAN PERSENDIRIAN",
                                "amount": "750.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712995",
                                "object_desc": "LESEN PUSAT SUKAN PERSENDIRIAN",
                                "activity_code": "12-003-00",
                                "activity_desc": "PUSAT SUKAN PERSENDIRIAN KELUASAN 1001 - 2000 METER PERSEGI",
                                "transaction_code": "11054",
                                "transaction_desc": "PUSAT SUKAN PERSENDIRIAN",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712995",
                                "object_desc": "LESEN PUSAT SUKAN PERSENDIRIAN",
                                "activity_code": "12-004-00",
                                "activity_desc": "PUSAT SUKAN PERSENDIRIAN KELUASAN > 2000 METER PERSEGI",
                                "transaction_code": "11054",
                                "transaction_desc": "PUSAT SUKAN PERSENDIRIAN",
                                "amount": "2000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "00-001-12",
                                "activity_desc": "LESEN LAIN-LAIN AKTIVITI (TIDAK HALAL) (KTK)",
                                "transaction_code": "11111",
                                "transaction_desc": "LESEN LAIN-LAIN AKTIVITI (TIDAK HALAL) (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "00-001-13",
                                "activity_desc": "LESEN PERINDUSTRIAN LAIN (KTK)",
                                "transaction_code": "11112",
                                "transaction_desc": "LESEN PERINDUSTRIAN LAIN (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "00-001-17",
                                "activity_desc": "LESEN KAKI LIMA (PERINDUSTRIAN) (KTK)",
                                "transaction_code": "11116",
                                "transaction_desc": "LESEN KAKI LIMA (PERINDUSTRIAN)  (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "00-001-18",
                                "activity_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN (KTK)",
                                "transaction_code": "11117",
                                "transaction_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN  (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-001-01",
                                "activity_desc": "BATERI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-001-02",
                                "activity_desc": "BATERI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-001-03",
                                "activity_desc": "BATERI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-001-04",
                                "activity_desc": "BATERI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-001-05",
                                "activity_desc": "BATERI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-002-01",
                                "activity_desc": "KONTENA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-002-02",
                                "activity_desc": "KONTENA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-002-03",
                                "activity_desc": "KONTENA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-002-04",
                                "activity_desc": "KONTENA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-002-05",
                                "activity_desc": "KONTENA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-003-01",
                                "activity_desc": "GUDANG/BILIK SEJUK BEKU.",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-003-02",
                                "activity_desc": "GUDANG/BILIK SEJUK BEKU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-003-03",
                                "activity_desc": "GUDANG/BILIK SEJUK BEKU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-003-04",
                                "activity_desc": "GUDANG/BILIK SEJUK BEKU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-003-05",
                                "activity_desc": "GUDANG/BILIK SEJUK BEKU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-004-01",
                                "activity_desc": "PERCETAKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-004-02",
                                "activity_desc": "PERCETAKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-004-03",
                                "activity_desc": "PERCETAKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-004-04",
                                "activity_desc": "PERCETAKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-004-05",
                                "activity_desc": "PERCETAKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-005-01",
                                "activity_desc": "TEMBAKAU DAN ROKOK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-005-02",
                                "activity_desc": "TEMBAKAU DAN ROKOK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-005-03",
                                "activity_desc": "TEMBAKAU DAN ROKOK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-005-04",
                                "activity_desc": "TEMBAKAU DAN ROKOK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-005-05",
                                "activity_desc": "TEMBAKAU DAN ROKOK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-006-01",
                                "activity_desc": "MAKANAN HAIWAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-006-02",
                                "activity_desc": "MAKANAN HAIWAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-006-03",
                                "activity_desc": "MAKANAN HAIWAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-006-04",
                                "activity_desc": "MAKANAN HAIWAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-006-05",
                                "activity_desc": "MAKANAN HAIWAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-007-01",
                                "activity_desc": "PENAPIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-007-02",
                                "activity_desc": "PENAPIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-007-03",
                                "activity_desc": "PENAPIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-007-04",
                                "activity_desc": "PENAPIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-007-05",
                                "activity_desc": "PENAPIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-008-01",
                                "activity_desc": "MAKMAL MEMPROSES GAMBAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-008-02",
                                "activity_desc": "MAKMAL MEMPROSES GAMBAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-008-03",
                                "activity_desc": "MAKMAL MEMPROSES GAMBAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-008-04",
                                "activity_desc": "MAKMAL MEMPROSES GAMBAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-008-05",
                                "activity_desc": "MAKMAL MEMPROSES GAMBAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-009-01",
                                "activity_desc": "PENAHAN/MENGAWAL/KALIS KARAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-009-02",
                                "activity_desc": "PENAHAN/MENGAWAL/KALIS KARAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-009-03",
                                "activity_desc": "PENAHAN/MENGAWAL/KALIS KARAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-009-04",
                                "activity_desc": "PENAHAN/MENGAWAL/KALIS KARAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-009-05",
                                "activity_desc": "PENAHAN/MENGAWAL/KALIS KARAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-010-01",
                                "activity_desc": "BHN BANGUNAN,KOTAK, TONG DRUM,BOTOL, KARUNG GUNI,BULU BURUNG,KERTAS SURATKHABAR & BESI BURUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-010-02",
                                "activity_desc": "BHN BGN,KOTAK, TONG DRUM,BOTOL, KARUNG GUNI,BULU BURUNG,KERTAS SURAT KHABAR DAN BESI BURUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-010-03",
                                "activity_desc": "BHN BGN,KOTAK,TONG DRUM,BOTOL, KARUNG GUNI,BULU BURUNG,KERTAS SURAT KHABAR DAN BESI BURUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-010-04",
                                "activity_desc": "BHN BGN,KOTAK,TONG DRUM,BOTOL, KARUNG GUNI,BULU BURUNG,KERTAS SURAT KHABAR DAN BESI BURUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-010-05",
                                "activity_desc": "BHN BGN,KOTAK,TONG DRUM,BOTOL, KARUNG GUNI,BULU BURUNG,KERTAS SURAT KHABAR DAN BESI BURUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-011-01",
                                "activity_desc": "BARANG PERMAINAN KANAK-KANAK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-011-02",
                                "activity_desc": "BARANG PERMAINAN KANAK-KANAK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-011-03",
                                "activity_desc": "BARANG PERMAINAN KANAK-KANAK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-011-04",
                                "activity_desc": "BARANG PERMAINAN KANAK-KANAK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-011-05",
                                "activity_desc": "BARANG PERMAINAN KANAK-KANAK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-012-01",
                                "activity_desc": "MEMPROSES BARANG BULU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-012-02",
                                "activity_desc": "MEMPROSES BARANG BULU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-012-03",
                                "activity_desc": "MEMPROSES BARANG BULU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-012-04",
                                "activity_desc": "MEMPROSES BARANG BULU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-012-05",
                                "activity_desc": "MEMPROSES BARANG BULU",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-013-01",
                                "activity_desc": "REKOD, PITA, CAKERA PADAT DAN SEUMPAMA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-013-02",
                                "activity_desc": "REKOD, PITA, CAKERA PADAT DAN SEUMPAMA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-013-03",
                                "activity_desc": "REKOD, PITA, CAKERA PADAT DAN SEUMPAMA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-013-04",
                                "activity_desc": "REKOD, PITA, CAKERA PADAT DAN SEUMPAMA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-013-05",
                                "activity_desc": "REKOD, PITA, CAKERA PADAT DAN SEUMPAMA",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-014-01",
                                "activity_desc": "TELEKOMUNIKASI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-014-02",
                                "activity_desc": "TELEKOMUNIKASI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-014-03",
                                "activity_desc": "TELEKOMUNIKASI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-014-04",
                                "activity_desc": "TELEKOMUNIKASI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-014-05",
                                "activity_desc": "TELEKOMUNIKASI",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-015-01",
                                "activity_desc": "MAKMAL KAJISELIDIK DAN INDUSTRI PENYELIDIKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-015-02",
                                "activity_desc": "MAKMAL KAJISELIDIK DAN INDUSTRI PENYELIDIKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-015-03",
                                "activity_desc": "MAKMAL KAJISELIDIK DAN INDUSTRI PENYELIDIKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-015-04",
                                "activity_desc": "MAKMAL KAJISELIDIK DAN INDUSTRI PENYELIDIKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-015-05",
                                "activity_desc": "MAKMAL KAJISELIDIK DAN INDUSTRI PENYELIDIKAN",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-016-01",
                                "activity_desc": "PERKHIDMATAN KIRIMAN CEPAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-016-02",
                                "activity_desc": "PERKHIDMATAN KIRIMAN CEPAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-016-03",
                                "activity_desc": "PERKHIDMATAN KIRIMAN CEPAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-016-04",
                                "activity_desc": "PERKHIDMATAN KIRIMAN CEPAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-016-05",
                                "activity_desc": "PERKHIDMATAN KIRIMAN CEPAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-017-01",
                                "activity_desc": "KABEL DAN WAYAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-017-02",
                                "activity_desc": "KABEL DAN WAYAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-017-03",
                                "activity_desc": "KABEL DAN WAYAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-017-04",
                                "activity_desc": "KABEL DAN WAYAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-017-05",
                                "activity_desc": "KABEL DAN WAYAR",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-018-01",
                                "activity_desc": "BAHAN PENGILAP",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-018-02",
                                "activity_desc": "BAHAN PENGILAP",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-018-03",
                                "activity_desc": "BAHAN PENGILAP",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-018-04",
                                "activity_desc": "BAHAN PENGILAP",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-018-05",
                                "activity_desc": "BAHAN PENGILAP",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-019-01",
                                "activity_desc": "GABUS PUNCAK DAN LAIN-LAIN PENUTUP BOTOL",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-019-02",
                                "activity_desc": "GABUS PUNCAK DAN LAIN-LAIN PENUTUP BOTOL",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-019-03",
                                "activity_desc": "GABUS PUNCAK DAN LAIN-LAIN PENUTUP BOTOL",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-019-04",
                                "activity_desc": "GABUS PUNCAK DAN LAIN-LAIN PENUTUP BOTOL",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-019-05",
                                "activity_desc": "GABUS PUNCAK DAN LAIN-LAIN PENUTUP BOTOL",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-020-01",
                                "activity_desc": "DAKWAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-020-02",
                                "activity_desc": "DAKWAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-020-03",
                                "activity_desc": "DAKWAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-020-04",
                                "activity_desc": "DAKWAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-020-05",
                                "activity_desc": "DAKWAT",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-021-01",
                                "activity_desc": "ALAT TULIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-021-02",
                                "activity_desc": "ALAT TULIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-021-03",
                                "activity_desc": "ALAT TULIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-021-04",
                                "activity_desc": "ALAT TULIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-021-05",
                                "activity_desc": "ALAT TULIS",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-022-01",
                                "activity_desc": "AKTIVITI YG GANGGU & BERBAU BUSUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-022-02",
                                "activity_desc": "AKTIVITI YG GANGGU & BERBAU BUSUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-022-03",
                                "activity_desc": "AKTIVITI YG GANGGU & BERBAU BUSUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-022-04",
                                "activity_desc": "AKTIVITI YG GANGGU & BERBAU BUSUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-022-05",
                                "activity_desc": "AKTIVITI YG GANGGU & BERBAU BUSUK",
                                "transaction_code": "11060",
                                "transaction_desc": "PERINDUSTRIAN LAIN",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712997",
                                "object_desc": "LESEN PERINDUSTRIAN LAIN",
                                "activity_code": "22-025-01",
                                "activity_desc": "PELESENAN KAKI LIMA",
                                "transaction_code": "11067",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "amount": "600.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712998",
                                "object_desc": "LESEN PERNIAGAAN ATAS TALIAN",
                                "activity_code": "00-000-21",
                                "activity_desc": "CAJ PENDAFTARAN PERNIAGAAN ATAS TALIAN",
                                "transaction_code": "11119",
                                "transaction_desc": "PERNIAGAAN ATAS TALIAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712998",
                                "object_desc": "LESEN PERNIAGAAN ATAS TALIAN",
                                "activity_code": "28-001-01",
                                "activity_desc": "LESEN PERNIAGAAN ATAS TALIAN",
                                "transaction_code": "11119",
                                "transaction_desc": "PERNIAGAAN ATAS TALIAN",
                                "amount": "200.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "712999",
                                "object_desc": "LESEN SUKAN ELEKTRONIK (ESPORTS)",
                                "activity_code": "23-065-03",
                                "activity_desc": "LESEN SUKAN ELEKTRONIK (ESPORTS)",
                                "transaction_code": "11120",
                                "transaction_desc": "LESEN SUKAN ELEKTRONIK",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713010",
                                "object_desc": "LESEN INDUSTRI BERAT",
                                "activity_code": "00-001-14",
                                "activity_desc": "LESEN INDUSTRI BERAT (KTK)",
                                "transaction_code": "11113",
                                "transaction_desc": "LESEN INDUSTRI BERAT  (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713020",
                                "object_desc": "LESEN INDUSTRI RINGAN",
                                "activity_code": "00-001-15",
                                "activity_desc": "LESEN INDUSTRI RINGAN (KTK)",
                                "transaction_code": "11114",
                                "transaction_desc": "LESEN INDUSTRI RINGAN  (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "00-001-16",
                                "activity_desc": "LESEN PERINDUSTRIAN BAHAN GETAH, PLASTIK, KAYU, KACA, KULIT DAN KERTAS (KTK)",
                                "transaction_code": "11115",
                                "transaction_desc": "BAHAN GETAH, PLASTIK, KAYU, KACA, KULIT DAN KERTAS (KTK)",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-001-01",
                                "activity_desc": "TAYAR & TIUB",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-001-02",
                                "activity_desc": "TAYAR & TIUB",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-001-03",
                                "activity_desc": "TAYAR & TIUB",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-001-04",
                                "activity_desc": "TAYAR & TIUB",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-001-05",
                                "activity_desc": "TAYAR & TIUB",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-002-01",
                                "activity_desc": "MENCELUP TAYAR & KERJA PEMVULKANAN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-002-02",
                                "activity_desc": "MENCELUP TAYAR & KERJA PEMVULKANAN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-002-03",
                                "activity_desc": "MENCELUP TAYAR & KERJA PEMVULKANAN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-002-04",
                                "activity_desc": "MENCELUP TAYAR & KERJA PEMVULKANAN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-002-05",
                                "activity_desc": "MENCELUP TAYAR & KERJA PEMVULKANAN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-003-01",
                                "activity_desc": "BAHAN DRPD GETAH @ GETAH HITAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-003-02",
                                "activity_desc": "BAHAN DRPD GETAH @ GETAH HITAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-003-03",
                                "activity_desc": "BAHAN DRPD GETAH @ GETAH HITAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-003-04",
                                "activity_desc": "BAHAN DRPD GETAH @ GETAH HITAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-003-05",
                                "activity_desc": "BAHAN DRPD GETAH @ GETAH HITAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-004-01",
                                "activity_desc": "BARANG DARIPADA PLASTIK & BARANGAN PVC",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-004-02",
                                "activity_desc": "BARANG DARIPADA PLASTIK & BARANGAN PVC",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-004-03",
                                "activity_desc": "BARANG DARIPADA PLASTIK & BARANGAN PVC",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-004-04",
                                "activity_desc": "BARANG DARIPADA PLASTIK & BARANGAN PVC",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-004-05",
                                "activity_desc": "BARANG DARIPADA PLASTIK & BARANGAN PVC",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-005-01",
                                "activity_desc": "BARANG DARIPADA KAYU (TEMASUK PAPAN LAPIS) ROTAN, BULUH & SEJENIS DENGANNYA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-005-02",
                                "activity_desc": "BARANG DARIPADA KAYU (TEMASUK PAPAN LAPIS) ROTAN, BULUH & SEJENIS DENGANNYA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-005-03",
                                "activity_desc": "BARANG DARIPADA KAYU (TEMASUK PAPAN LAPIS) ROTAN, BULUH & SEJENIS DENGANNYA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-005-04",
                                "activity_desc": "BARANG DARIPADA KAYU (TEMASUK PAPAN LAPIS) ROTAN, BULUH & SEJENIS DENGANNYA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-005-05",
                                "activity_desc": "BARANG DARIPADA KAYU (TEMASUK PAPAN LAPIS) ROTAN, BULUH & SEJENIS DENGANNYA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-006-01",
                                "activity_desc": "KULIT DAN BARANGAN DARIPADA KULIT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-006-02",
                                "activity_desc": "KULIT DAN BARANGAN DARIPADA KULIT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-006-03",
                                "activity_desc": "KULIT DAN BARANGAN DARIPADA KULIT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-006-04",
                                "activity_desc": "KULIT DAN BARANGAN DRPD KULIT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-006-05",
                                "activity_desc": "KULIT DAN BARANGAN DRPD KULIT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-007-01",
                                "activity_desc": "BAHAN PELEKAT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-007-02",
                                "activity_desc": "BAHAN PELEKAT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-007-03",
                                "activity_desc": "BAHAN PELEKAT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-007-04",
                                "activity_desc": "BAHAN PELEKAT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-007-05",
                                "activity_desc": "BAHAN PELEKAT",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-008-01",
                                "activity_desc": "BAHAN KACA @ GENTIAN KACA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-008-02",
                                "activity_desc": "BAHAN KACA @ GENTIAN KACA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-008-03",
                                "activity_desc": "BAHAN KACA @ GENTIAN KACA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-008-04",
                                "activity_desc": "BAHAN KACA @ GENTIAN KACA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-008-05",
                                "activity_desc": "BAHAN KACA @ GENTIAN KACA",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-009-01",
                                "activity_desc": "BEKAS DRPD KACA, PLASTIK & LOGAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-009-02",
                                "activity_desc": "BEKAS DRPD KACA, PLASTIK & LOGAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-009-03",
                                "activity_desc": "BEKAS DRPD KACA, PLASTIK & LOGAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-009-04",
                                "activity_desc": "BEKAS DRPD KACA, PLASTIK & LOGAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-009-05",
                                "activity_desc": "BEKAS DRPD KACA, PLASTIK & LOGAM",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-010-01",
                                "activity_desc": "KASUT DAN SELIPAR & KASUT LAIN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-010-02",
                                "activity_desc": "KASUT DAN SELIPAR & KASUT LAIN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-010-03",
                                "activity_desc": "KASUT DAN SELIPAR & KASUT LAIN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-010-04",
                                "activity_desc": "KASUT DAN SELIPAR & KASUT LAIN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-010-05",
                                "activity_desc": "KASUT DAN SELIPAR & KASUT LAIN",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-011-01",
                                "activity_desc": "MEMBUAT @ MENYIMPAN HASIL KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-011-02",
                                "activity_desc": "MEMBUAT @ MENYIMPAN HASIL KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-011-03",
                                "activity_desc": "MEMBUAT @ MENYIMPAN HASIL KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-011-04",
                                "activity_desc": "MEMBUAT @ MENYIMPAN HASIL KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-011-05",
                                "activity_desc": "MEMBUAT @ MENYIMPAN HASIL KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": ">501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-012-01",
                                "activity_desc": "ARANG BATU @ KAYU ARANG",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-012-02",
                                "activity_desc": "ARANG BATU @ KAYU ARANG",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-012-03",
                                "activity_desc": "ARANG BATU @ KAYU ARANG",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-012-04",
                                "activity_desc": "ARANG BATU @ KAYU ARANG",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-012-05",
                                "activity_desc": "ARANG BATU @ KAYU ARANG",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-013-01",
                                "activity_desc": "BAHAN LAIN DRPD GETAH,PLASTIK,KAYU,KACA & KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-013-02",
                                "activity_desc": "BAHAN LAIN DRPD GETAH,PLASTIK,KAYU,KACA & KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-013-03",
                                "activity_desc": "BAHAN LAIN DRPD GETAH,PLASTIK,KAYU,KACA & KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-013-04",
                                "activity_desc": "BAHAN LAIN DRPD GETAH,PLASTIK,KAYU,KACA & KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "17-013-05",
                                "activity_desc": "BAHAN LAIN DRPD GETAH,PLASTIK,KAYU,KACA & KERTAS",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "18-003-01",
                                "activity_desc": "FORMIKA & BAHAN DRPD KAYU",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "18-003-02",
                                "activity_desc": "FORMIKA & BAHAN DRPD KAYU",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "400.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "18-003-03",
                                "activity_desc": "FORMIKA & BAHAN DRPD KAYU",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "18-003-04",
                                "activity_desc": "FORMIKA & BAHAN DRPD KAYU",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "300.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713030",
                                "object_desc": "LESEN PERINDUSTRIAN BAHAN GETAH,PLASTIK,KAYU,KACA,KULIT DAN KERTAS",
                                "activity_code": "18-003-05",
                                "activity_desc": "FORMIKA & BAHAN DRPD KAYU",
                                "transaction_code": "11068",
                                "transaction_desc": "BHN GETAH,PLASTIK,KAYU,KACA,PLASTIK,KULIT",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-023-01",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-023-02",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "600.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-023-03",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "1000.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-023-04",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "400.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "< 500M2",
                                "min_size": "0",
                                "max_size": "500"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-023-05",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "500.00",
                                "activity": "MEMBORONG/MENYIMPAN",
                                "size": "> 501M2",
                                "min_size": "502",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-024-01",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "300.00",
                                "activity": "MENJUAL/MEMBERI PERKHIDMATAN",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-024-06",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL ()MEMBORONG/MENYIMPAN) HINGGA 10,000 LITER",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-024-08",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL DARI 10,001 TP KURANG 250,000 BG SETIAP 50,000",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "640.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "713990",
                                "object_desc": "LESEN LAIN-LAIN AKTIVITI PERINDUSTRIAN",
                                "activity_code": "22-024-10",
                                "activity_desc": "AKTIVITI TIADA DLM JADUAL MELEBIHI 250,000 BG SETIAP 50,000",
                                "transaction_code": "11015",
                                "transaction_desc": "LAIN-LAIN LESEN KILANG DAN INDUSTRI",
                                "amount": "200.00",
                                "activity": "MEMBUAT/MEMPROSES",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714010",
                                "object_desc": "LESEN PANGGUNG WAYANG",
                                "activity_code": "05-003-09",
                                "activity_desc": "PANGGUNG WAYANG (TEMPAT TERBUKA)",
                                "transaction_code": "11035",
                                "transaction_desc": "PANGGUNG WAYANG",
                                "amount": "20.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714040",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN AWAM",
                                "activity_code": "05-014-01",
                                "activity_desc": "AKTIVITI DISKO",
                                "transaction_code": "11069",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PUSAT HIBURAN AWAM",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714040",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN AWAM",
                                "activity_code": "05-014-02",
                                "activity_desc": "AKTIVITI DEWAN TARIAN",
                                "transaction_code": "11069",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PUSAT HIBURAN AWAM",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714040",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN AWAM",
                                "activity_code": "05-014-03",
                                "activity_desc": "AKTIVITI KABARET",
                                "transaction_code": "11069",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PUSAT HIBURAN AWAM",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714040",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN AWAM",
                                "activity_code": "05-014-04",
                                "activity_desc": "AKTIVITI PUB",
                                "transaction_code": "11069",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PUSAT HIBURAN AWAM",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714040",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN AWAM",
                                "activity_code": "05-014-05",
                                "activity_desc": "AKTIVITI DANGDUT",
                                "transaction_code": "11069",
                                "transaction_desc": "LAIN-LAIN AKTIVITI PUSAT HIBURAN AWAM",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714050",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "activity_code": "05-015-01",
                                "activity_desc": "AKTIVITI KAFE",
                                "transaction_code": "11070",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714050",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "activity_code": "05-015-02",
                                "activity_desc": "AKTIVITI LOUNGE",
                                "transaction_code": "11070",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714050",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "activity_code": "05-015-03",
                                "activity_desc": "AKTIVITI KARAOKE",
                                "transaction_code": "11070",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "amount": "1800.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714050",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "activity_code": "05-015-04",
                                "activity_desc": "AKTIVITI DART",
                                "transaction_code": "11070",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN ISTIREHAT",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714060",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN KELUARGA",
                                "activity_code": "05-010-01",
                                "activity_desc": "AKTIVITI PUSAT HIBURAN KELUARGA",
                                "transaction_code": "11071",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN KELUARGA",
                                "amount": "20.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714060",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN KELUARGA",
                                "activity_code": "05-016-01",
                                "activity_desc": "MESIN HIBURAN (DALAM PREMIS)",
                                "transaction_code": "11071",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN KELUARGA",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714060",
                                "object_desc": "LESEN AKTIVITI PUSAT HIBURAN KELUARGA",
                                "activity_code": "05-016-02",
                                "activity_desc": "MESIN HIBURAN (LUAR PREMIS)",
                                "transaction_code": "11071",
                                "transaction_desc": "AKTIVITI PUSAT HIBURAN KELUARGA",
                                "amount": "20.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "01-190-00",
                                "activity_desc": "KEDAI BILLARD/ SNOOKER",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "400.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-001-01",
                                "activity_desc": "TEMPAT PERMAINAN VIDEO",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "300.00",
                                "activity": "",
                                "size": "<30 M PER",
                                "min_size": "0",
                                "max_size": "30"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-001-02",
                                "activity_desc": "TEMPAT PERMAINAN VIDEO",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "30 - 60 M PER",
                                "min_size": "30",
                                "max_size": "60"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-001-03",
                                "activity_desc": "TEMPAT PERMAINAN VIDEO",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "800.00",
                                "activity": "",
                                "size": "60 - 90 M PER",
                                "min_size": "60",
                                "max_size": "90"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-001-04",
                                "activity_desc": "TEMPAT PERMAINAN VIDEO",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "1100.00",
                                "activity": "",
                                "size": ">90 M PER",
                                "min_size": "91",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-004-01",
                                "activity_desc": "SARKAS (BUKAN WARGANEGARA MALAYSIA)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-004-02",
                                "activity_desc": "SARKAS (WARGANEGARA MALAYSIA)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-005-05",
                                "activity_desc": "PENTAS (LUAR BANGUNAN)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-005-06",
                                "activity_desc": "PENTAS (DI RUANG LEGAR)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-005-07",
                                "activity_desc": "PENTAS (DLM STADIUM)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-01",
                                "activity_desc": "PUSAT HIBURAN DLM BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "300.00",
                                "activity": "",
                                "size": "<30 M PER",
                                "min_size": "0",
                                "max_size": "30"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-02",
                                "activity_desc": "PUSAT HIBURAN DLM BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "30-60 M PER",
                                "min_size": "30",
                                "max_size": "60"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-03",
                                "activity_desc": "PUSAT HIBURAN DLM BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "800.00",
                                "activity": "",
                                "size": "60-90 M PER",
                                "min_size": "60",
                                "max_size": "90"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-04",
                                "activity_desc": "PUSAT HIBURAN DLM BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "1100.00",
                                "activity": "",
                                "size": "> 90 M PER",
                                "min_size": "91",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-05",
                                "activity_desc": "PUSAT HIBURAN LUAR BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-006-06",
                                "activity_desc": "PUSAT HIBURAN DLM STADIUM",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-007-01",
                                "activity_desc": "THEME PARK/TAMAN TEMA",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "2500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-008-01",
                                "activity_desc": "PUSAT BOWLING",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-009-01",
                                "activity_desc": "GELANGGANG LUNCUR",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-012-01",
                                "activity_desc": "PERTUNJUKKAN FESYEN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "30.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "05-013-01",
                                "activity_desc": "PESTA RIA",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-001-01",
                                "activity_desc": "PAMERAN SINEMATOGRAF(DLM PANGGUNG)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-001-02",
                                "activity_desc": "PAMERAN FILEM SINEMATOGRAF(TEMPAT TERBUKA)",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-004-05",
                                "activity_desc": "PERTUNJUKAN PENTAS LUAR BANGUNAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-004-06",
                                "activity_desc": "PERTUNJUKAN PENTAS RUANG LEGAR",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-004-07",
                                "activity_desc": "PERTUNJUKAN PENTAS DALAM STADIUM",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-005-01",
                                "activity_desc": "TAMAN TEMA",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "1.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-006-01",
                                "activity_desc": "BOLING",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "5.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-007-01",
                                "activity_desc": "GELANGGANG LUNCUR",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "20.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-010-01",
                                "activity_desc": "PAMERAN BERBENTUK HIBURAN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "5.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-011-01",
                                "activity_desc": "PERTUNJUKAN FESYEN",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "714990",
                                "object_desc": "LESEN LESEN HIBURAN (LAIN-LAIN)",
                                "activity_code": "06-013-01",
                                "activity_desc": "PERTUNJUKAN PATUNG",
                                "transaction_code": "11016",
                                "transaction_desc": "LAIN-LAIN LESEN HIBURAN",
                                "amount": "5.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "715010",
                                "object_desc": "LESEN VISUAL IKLAN",
                                "activity_code": "27-008-01",
                                "activity_desc": "SEPANDUK SAIZ TIDAK MELEBIHI 8M2",
                                "transaction_code": "11017",
                                "transaction_desc": "VISUAL IKLAN",
                                "amount": "20.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "715010",
                                "object_desc": "LESEN VISUAL IKLAN",
                                "activity_code": "27-008-02",
                                "activity_desc": "SEPANDUK SAIZ MELEBIHI 8M2",
                                "transaction_code": "11017",
                                "transaction_desc": "VISUAL IKLAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "715040",
                                "object_desc": "YURAN PAPAN IKLAN",
                                "activity_code": "03-019-00",
                                "activity_desc": "YURAN PAPAN IKLAN",
                                "transaction_code": "11040",
                                "transaction_desc": "YURAN PAPAN IKLAN",
                                "amount": "1000.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "716050",
                                "object_desc": "PERMIT STRUKTUR BILLBOARD",
                                "activity_code": "03-018-00",
                                "activity_desc": "PERMIT STRUKTUR",
                                "transaction_code": "11048",
                                "transaction_desc": "PERMIT BILLBOARD/PAPANTANDA/UNIPOLE",
                                "amount": "300.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "716990",
                                "object_desc": "PERMIT PELESENAN",
                                "activity_code": "04-001-00",
                                "activity_desc": "PERMIT KAKI LIMA KEDAI",
                                "transaction_code": "11018",
                                "transaction_desc": "PERMIT LAIN-LAIN",
                                "amount": "35.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "716990",
                                "object_desc": "PERMIT PELESENAN",
                                "activity_code": "04-002-00",
                                "activity_desc": "JUALAN MUSIM PERAYAAN",
                                "transaction_code": "11018",
                                "transaction_desc": "PERMIT LAIN-LAIN",
                                "amount": "360.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "716990",
                                "object_desc": "PERMIT PELESENAN",
                                "activity_code": "04-003-00",
                                "activity_desc": "PENGGUNAAN TEMPAT AWAM (KILANG)",
                                "transaction_code": "11018",
                                "transaction_desc": "PERMIT LAIN-LAIN",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "716990",
                                "object_desc": "PERMIT PELESENAN",
                                "activity_code": "04-008-00",
                                "activity_desc": "PERMIT JUALAN GUDANG",
                                "transaction_code": "11018",
                                "transaction_desc": "PERMIT LAIN-LAIN",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721080",
                                "object_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN DITOLAK",
                                "activity_code": "00-000-02",
                                "activity_desc": "YURAN PROSES LESEN",
                                "transaction_code": "11050",
                                "transaction_desc": "YURAN PROSES LESEN PERNIAGAAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721080",
                                "object_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN DITOLAK",
                                "activity_code": "00-000-13",
                                "activity_desc": "YURAN PROSES LESEN",
                                "transaction_code": "11050",
                                "transaction_desc": "YURAN PROSES LESEN PERNIAGAAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721080",
                                "object_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN DITOLAK",
                                "activity_code": "00-000-19",
                                "activity_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN PERMOHONAN DITOLAK",
                                "transaction_code": "11078",
                                "transaction_desc": "YURAN PROSES LESEN MENTARA",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721080",
                                "object_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN DITOLAK",
                                "activity_code": "00-000-20",
                                "activity_desc": "CAJ KTK",
                                "transaction_code": "11078",
                                "transaction_desc": "YURAN PROSES LESEN MENTARA",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721080",
                                "object_desc": "YURAN PROSES LESEN SEMENTARA/PERUBAHAN MAKLUMAT/RAYUAN DITOLAK",
                                "activity_code": "02-000-01",
                                "activity_desc": "YURAN PROSES LESEN PENJAJA",
                                "transaction_code": "11050",
                                "transaction_desc": "YURAN PROSES LESEN PERNIAGAAN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721160",
                                "object_desc": "FI SALINAN LESEN DIPERAKUI",
                                "activity_code": "00-000-15",
                                "activity_desc": "FI SALINAN LESEN DIPERAKUI",
                                "transaction_code": "11072",
                                "transaction_desc": "FI SALINAN LESEN DIPERAKUI",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721170",
                                "object_desc": "FI PEMPROSESAN PINDAH MILIK LESEN",
                                "activity_code": "00-000-03",
                                "activity_desc": "FI PEMPROSESAN PINDAH MILIK LESEN",
                                "transaction_code": "11073",
                                "transaction_desc": "FI PROSES PINDAH MILIK LESEN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721180",
                                "object_desc": "FI PEMPROSESAN PENGGANTIAN LESEN",
                                "activity_code": "00-000-04",
                                "activity_desc": "FI PEMPROSESAN PENGGANTIAN LESEN",
                                "transaction_code": "11074",
                                "transaction_desc": "FI PROSES PENGGANTIAN LESEN",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721190",
                                "object_desc": "FI PEMPROSESAN PELANTIKAN NOMINI",
                                "activity_code": "00-000-16",
                                "activity_desc": "FI PEMPROSESAN PELANTIKAN NOMINI",
                                "transaction_code": "11075",
                                "transaction_desc": "FI PROSES LANTIKAN NOMINI",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721200",
                                "object_desc": "FI PEMPROSESAN PENGAMBILAN PEMBANTU",
                                "activity_code": "00-000-17",
                                "activity_desc": "FI PEMPROSESAN PENGAMBILAN PEMBANTU",
                                "transaction_code": "11076",
                                "transaction_desc": "FI PROSES PENGAMBILAN PEMBANTU",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "721210",
                                "object_desc": "FI PEMPROSESAN PEMINDAHAN GERAI",
                                "activity_code": "00-000-18",
                                "activity_desc": "FI PEMPROSESAN PEMINDAHAN GERAI",
                                "transaction_code": "11077",
                                "transaction_desc": "FI PROSES PINDAH GERAI",
                                "amount": "50.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "725270",
                                "object_desc": "CAJ PERTUKARAN VISUAL BILLBOARD",
                                "activity_code": "00-000-12",
                                "activity_desc": "CAJ TUKAR VISUAL BILLBOARD",
                                "transaction_code": "11066",
                                "transaction_desc": "CAJ TUKAR VISUAL BILLBOARD",
                                "amount": "500.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "731050",
                                "object_desc": "JUALAN PELEKAT LESEN",
                                "activity_code": "00-000-11",
                                "activity_desc": "CAJ GANTIAN PELEKAT",
                                "transaction_code": "11042",
                                "transaction_desc": "JUALAN PELEKAT LESEN",
                                "amount": "2.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "731050",
                                "object_desc": "JUALAN PELEKAT LESEN",
                                "activity_code": "01-199-00",
                                "activity_desc": "PELEKAT LESEN",
                                "transaction_code": "11042",
                                "transaction_desc": "JUALAN PELEKAT LESEN",
                                "amount": "2.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "731050",
                                "object_desc": "JUALAN PELEKAT LESEN",
                                "activity_code": "08-007-00",
                                "activity_desc": "PELEKAT LESEN",
                                "transaction_code": "11042",
                                "transaction_desc": "JUALAN PELEKAT LESEN",
                                "amount": "2.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "732010",
                                "object_desc": "JUALAN PETIL LESEN",
                                "activity_code": "00-000-01",
                                "activity_desc": "JUALAN PATIL LESEN",
                                "transaction_code": "11020",
                                "transaction_desc": "JUALAN PATIL LESEN",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "732010",
                                "object_desc": "JUALAN PETIL LESEN",
                                "activity_code": "08-004-00",
                                "activity_desc": "PLET LESEN TAHUNAN",
                                "transaction_code": "11020",
                                "transaction_desc": "JUALAN PATIL LESEN",
                                "amount": "5.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "734020",
                                "object_desc": "JUALAN PAYUNG/KHEMAH",
                                "activity_code": "00-000-07",
                                "activity_desc": "JUALAN PAYUNG",
                                "transaction_code": "11044",
                                "transaction_desc": "JUALAN PAYUNG",
                                "amount": "125.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "734030",
                                "object_desc": "JUALAN APRON",
                                "activity_code": "00-000-05",
                                "activity_desc": "BAYARAN APRON",
                                "transaction_code": "11041",
                                "transaction_desc": "JUALAN APRON",
                                "amount": "16.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "734040",
                                "object_desc": "JUALAN ALAS MEJA",
                                "activity_code": "00-000-08",
                                "activity_desc": "JUALAN ALAS MEJA",
                                "transaction_code": "11045",
                                "transaction_desc": "JUALAN ALAS MEJA",
                                "amount": "10.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "747050",
                                "object_desc": "SEWAAN PAPAN TANDA TUNJUK ARAH",
                                "activity_code": "03-020-00",
                                "activity_desc": "PAPAN TANDA TUNJUK ARAH",
                                "transaction_code": "11056",
                                "transaction_desc": "SEWAAN PAPAN TUNJUK ARAH",
                                "amount": "100.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            },
                            {
                                "object_code": "765010",
                                "object_desc": "FI PROSES LEWAT",
                                "activity_code": "00-000-14",
                                "activity_desc": "CAJ LEWAT FI LESEN",
                                "transaction_code": "11091",
                                "transaction_desc": "CAJ FI LESEN",
                                "amount": "0.00",
                                "activity": "",
                                "size": "",
                                "min_size": "0",
                                "max_size": "999999"
                            }
        ]';

        $data_licenses = json_decode($data_licenses, true);

        foreach ($data_licenses as $data_license) {
            $find_license = License::where('activity_code', $data_license['activity_code'])->first();
            if (empty($find_license)) {
                $license                   = new License;
                $license->object_code      = $data_license['object_code'];
                $license->object_desc      = $data_license['object_desc'];
                $license->activity_code    = $data_license['activity_code'];
                $license->activity_desc    = $data_license['activity_desc'];
                $license->transaction_code = $data_license['transaction_code'];
                $license->transaction_desc = $data_license['transaction_desc'];
                $license->amount           = $data_license['amount'];
                $license->activity         = $data_license['activity'];
                $license->size             = $data_license['size'];
                $license->min_size         = (empty($data_license['min_size'])) ? '0' : $data_license['min_size'];
                $license->max_size         = (empty($data_license['max_size'])) ? '999999' : $data_license['max_size'];
                $license->is_active        = 0;
                $license->save();
            }
        }
    }

    public function activateLicense()
    {
        $data_codes = '[
            {
                "code_activity": "25-001-01"
            },
            {
                "code_activity": "25-001-05"
            },
            {
                "code_activity": "25-001-06"
            },
            {
                "code_activity": "25-001-07"
            },
            {
                "code_activity": "25-002-01"
            },
            {
                "code_activity": "25-002-05"
            },
            {
                "code_activity": "25-002-06"
            },
            {
                "code_activity": "25-002-07"
            },
            {
                "code_activity": "25-003-01"
            },
            {
                "code_activity": "25-003-06"
            },
            {
                "code_activity": "25-003-07"
            },
            {
                "code_activity": "25-003-08"
            },
            {
                "code_activity": "25-003-09"
            },
            {
                "code_activity": "25-004-01"
            },
            {
                "code_activity": "25-004-05"
            },
            {
                "code_activity": "25-004-06"
            },
            {
                "code_activity": "25-004-07"
            },
            {
                "code_activity": "25-005-01"
            },
            {
                "code_activity": "25-005-05"
            },
            {
                "code_activity": "25-005-06"
            },
            {
                "code_activity": "25-005-07"
            },
            {
                "code_activity": "25-006-01"
            },
            {
                "code_activity": "25-006-05"
            },
            {
                "code_activity": "25-006-06"
            },
            {
                "code_activity": "25-006-07"
            },
            {
                "code_activity": "25-007-01"
            },
            {
                "code_activity": "25-008-01"
            },
            {
                "code_activity": "25-010-01"
            },
            {
                "code_activity": "25-010-02"
            },
            {
                "code_activity": "25-010-03"
            },
            {
                "code_activity": "25-010-04"
            },
            {
                "code_activity": "25-010-05"
            },
            {
                "code_activity": "25-010-06"
            },
            {
                "code_activity": "25-010-07"
            },
            {
                "code_activity": "25-010-08"
            },
            {
                "code_activity": "25-010-09"
            },
            {
                "code_activity": "25-012-01"
            },
            {
                "code_activity": "25-012-02"
            },
            {
                "code_activity": "25-012-03"
            },
            {
                "code_activity": "25-012-04"
            },
            {
                "code_activity": "25-012-05"
            },
            {
                "code_activity": "25-012-06"
            },
            {
                "code_activity": "25-012-07"
            },
            {
                "code_activity": "25-013-01"
            },
            {
                "code_activity": "25-013-02"
            },
            {
                "code_activity": "25-013-03"
            },
            {
                "code_activity": "25-013-04"
            },
            {
                "code_activity": "25-013-05"
            },
            {
                "code_activity": "25-013-06"
            },
            {
                "code_activity": "25-013-07"
            },
            {
                "code_activity": "25-014-01"
            },
            {
                "code_activity": "25-014-02"
            },
            {
                "code_activity": "25-014-03"
            },
            {
                "code_activity": "25-014-04"
            },
            {
                "code_activity": "25-014-05"
            },
            {
                "code_activity": "25-014-06"
            },
            {
                "code_activity": "25-014-07"
            },
            {
                "code_activity": "25-015-01"
            },
            {
                "code_activity": "25-015-06"
            },
            {
                "code_activity": "25-015-07"
            },
            {
                "code_activity": "25-015-08"
            },
            {
                "code_activity": "25-015-09"
            },
            {
                "code_activity": "25-016-01"
            },
            {
                "code_activity": "25-016-02"
            },
            {
                "code_activity": "25-016-03"
            },
            {
                "code_activity": "25-016-04"
            },
            {
                "code_activity": "25-016-05"
            },
            {
                "code_activity": "25-016-06"
            },
            {
                "code_activity": "25-016-07"
            },
            {
                "code_activity": "25-016-08"
            },
            {
                "code_activity": "25-016-09"
            },
            {
                "code_activity": "25-017-01"
            },
            {
                "code_activity": "25-017-02"
            },
            {
                "code_activity": "25-017-03"
            },
            {
                "code_activity": "25-017-04"
            },
            {
                "code_activity": "25-017-05"
            },
            {
                "code_activity": "25-017-06"
            },
            {
                "code_activity": "25-017-07"
            },
            {
                "code_activity": "25-017-08"
            },
            {
                "code_activity": "25-017-09"
            },
            {
                "code_activity": "25-018-01"
            },
            {
                "code_activity": "25-019-01"
            },
            {
                "code_activity": "25-020-01"
            },
            {
                "code_activity": "25-020-06"
            },
            {
                "code_activity": "25-020-07"
            },
            {
                "code_activity": "25-020-08"
            },
            {
                "code_activity": "25-020-09"
            },
            {
                "code_activity": "25-021-01"
            },
            {
                "code_activity": "25-021-06"
            },
            {
                "code_activity": "25-021-07"
            },
            {
                "code_activity": "25-021-08"
            },
            {
                "code_activity": "25-021-09"
            },
            {
                "code_activity": "25-022-01"
            },
            {
                "code_activity": "25-022-06"
            },
            {
                "code_activity": "25-022-07"
            },
            {
                "code_activity": "25-022-08"
            },
            {
                "code_activity": "25-022-09"
            },
            {
                "code_activity": "25-023-01"
            },
            {
                "code_activity": "25-023-06"
            },
            {
                "code_activity": "25-023-07"
            },
            {
                "code_activity": "25-023-08"
            },
            {
                "code_activity": "25-023-09"
            },
            {
                "code_activity": "25-024-01"
            },
            {
                "code_activity": "25-024-06"
            },
            {
                "code_activity": "25-024-07"
            },
            {
                "code_activity": "25-024-08"
            },
            {
                "code_activity": "25-024-09"
            },
            {
                "code_activity": "25-025-01"
            },
            {
                "code_activity": "25-025-06"
            },
            {
                "code_activity": "25-025-07"
            },
            {
                "code_activity": "25-025-08"
            },
            {
                "code_activity": "25-025-09"
            },
            {
                "code_activity": "25-027-01"
            },
            {
                "code_activity": "25-029-01"
            },
            {
                "code_activity": "25-030-01"
            },
            {
                "code_activity": "25-031-01"
            },
            {
                "code_activity": "25-031-02"
            },
            {
                "code_activity": "25-031-03"
            },
            {
                "code_activity": "25-031-04"
            },
            {
                "code_activity": "25-031-05"
            },
            {
                "code_activity": "25-031-06"
            },
            {
                "code_activity": "25-031-07"
            },
            {
                "code_activity": "25-031-08"
            },
            {
                "code_activity": "25-031-09"
            },
            {
                "code_activity": "26-007-01"
            },
            {
                "code_activity": "26-007-02"
            },
            {
                "code_activity": "26-007-03"
            },
            {
                "code_activity": "26-009-01"
            },
            {
                "code_activity": "26-010-01"
            },
            {
                "code_activity": "18-001-01"
            },
            {
                "code_activity": "18-001-02"
            },
            {
                "code_activity": "18-001-03"
            },
            {
                "code_activity": "18-001-04"
            },
            {
                "code_activity": "18-001-05"
            },
            {
                "code_activity": "18-002-01"
            },
            {
                "code_activity": "18-002-02"
            },
            {
                "code_activity": "18-002-03"
            },
            {
                "code_activity": "18-002-04"
            },
            {
                "code_activity": "18-002-05"
            },
            {
                "code_activity": "18-004-01"
            },
            {
                "code_activity": "18-004-02"
            },
            {
                "code_activity": "18-004-03"
            },
            {
                "code_activity": "18-004-04"
            },
            {
                "code_activity": "18-004-05"
            },
            {
                "code_activity": "18-008-01"
            },
            {
                "code_activity": "18-008-02"
            },
            {
                "code_activity": "18-008-03"
            },
            {
                "code_activity": "18-008-04"
            },
            {
                "code_activity": "18-008-05"
            },
            {
                "code_activity": "20-001-01"
            },
            {
                "code_activity": "20-001-02"
            },
            {
                "code_activity": "20-001-03"
            },
            {
                "code_activity": "20-001-04"
            },
            {
                "code_activity": "20-001-05"
            },
            {
                "code_activity": "20-002-01"
            },
            {
                "code_activity": "20-002-02"
            },
            {
                "code_activity": "20-002-03"
            },
            {
                "code_activity": "20-002-04"
            },
            {
                "code_activity": "20-002-05"
            },
            {
                "code_activity": "20-003-01"
            },
            {
                "code_activity": "20-003-02"
            },
            {
                "code_activity": "20-003-03"
            },
            {
                "code_activity": "20-003-04"
            },
            {
                "code_activity": "20-003-05"
            },
            {
                "code_activity": "20-004-01"
            },
            {
                "code_activity": "20-004-02"
            },
            {
                "code_activity": "20-004-03"
            },
            {
                "code_activity": "20-004-04"
            },
            {
                "code_activity": "20-004-05"
            },
            {
                "code_activity": "19-001-01"
            },
            {
                "code_activity": "19-001-02"
            },
            {
                "code_activity": "19-001-03"
            },
            {
                "code_activity": "19-001-04"
            },
            {
                "code_activity": "19-001-05"
            },
            {
                "code_activity": "19-002-01"
            },
            {
                "code_activity": "19-002-02"
            },
            {
                "code_activity": "19-002-03"
            },
            {
                "code_activity": "19-002-04"
            },
            {
                "code_activity": "19-002-05"
            },
            {
                "code_activity": "19-003-01"
            },
            {
                "code_activity": "19-003-02"
            },
            {
                "code_activity": "19-003-03"
            },
            {
                "code_activity": "19-003-04"
            },
            {
                "code_activity": "19-003-05"
            },
            {
                "code_activity": "19-004-01"
            },
            {
                "code_activity": "19-004-02"
            },
            {
                "code_activity": "19-004-03"
            },
            {
                "code_activity": "19-004-04"
            },
            {
                "code_activity": "19-004-05"
            },
            {
                "code_activity": "19-005-01"
            },
            {
                "code_activity": "19-005-02"
            },
            {
                "code_activity": "19-005-03"
            },
            {
                "code_activity": "19-005-04"
            },
            {
                "code_activity": "19-005-05"
            },
            {
                "code_activity": "19-006-01"
            },
            {
                "code_activity": "19-006-02"
            },
            {
                "code_activity": "19-006-03"
            },
            {
                "code_activity": "19-006-04"
            },
            {
                "code_activity": "19-006-05"
            },
            {
                "code_activity": "15-001-01"
            },
            {
                "code_activity": "15-001-02"
            },
            {
                "code_activity": "15-001-03"
            },
            {
                "code_activity": "15-001-04"
            },
            {
                "code_activity": "15-001-05"
            },
            {
                "code_activity": "15-002-01"
            },
            {
                "code_activity": "15-002-02"
            },
            {
                "code_activity": "15-002-03"
            },
            {
                "code_activity": "15-002-04"
            },
            {
                "code_activity": "15-002-05"
            },
            {
                "code_activity": "15-003-01"
            },
            {
                "code_activity": "15-003-02"
            },
            {
                "code_activity": "15-003-03"
            },
            {
                "code_activity": "15-003-04"
            },
            {
                "code_activity": "15-003-05"
            },
            {
                "code_activity": "15-005-01"
            },
            {
                "code_activity": "15-006-04"
            },
            {
                "code_activity": "15-006-05"
            },
            {
                "code_activity": "15-007-01"
            },
            {
                "code_activity": "15-007-02"
            },
            {
                "code_activity": "15-007-03"
            },
            {
                "code_activity": "15-007-04"
            },
            {
                "code_activity": "15-007-05"
            },
            {
                "code_activity": "15-010-01"
            },
            {
                "code_activity": "15-010-02"
            },
            {
                "code_activity": "15-010-03"
            },
            {
                "code_activity": "15-010-04"
            },
            {
                "code_activity": "15-010-05"
            },
            {
                "code_activity": "15-011-01"
            },
            {
                "code_activity": "15-011-02"
            },
            {
                "code_activity": "15-011-03"
            },
            {
                "code_activity": "15-011-04"
            },
            {
                "code_activity": "15-011-05"
            },
            {
                "code_activity": "15-013-01"
            },
            {
                "code_activity": "15-013-02"
            },
            {
                "code_activity": "15-013-03"
            },
            {
                "code_activity": "15-013-04"
            },
            {
                "code_activity": "15-013-05"
            },
            {
                "code_activity": "15-014-01"
            },
            {
                "code_activity": "15-014-02"
            },
            {
                "code_activity": "15-014-03"
            },
            {
                "code_activity": "15-014-04"
            },
            {
                "code_activity": "15-014-05"
            },
            {
                "code_activity": "21-001-01"
            },
            {
                "code_activity": "21-001-02"
            },
            {
                "code_activity": "21-001-03"
            },
            {
                "code_activity": "21-001-04"
            },
            {
                "code_activity": "21-001-05"
            },
            {
                "code_activity": "21-002-01"
            },
            {
                "code_activity": "21-002-02"
            },
            {
                "code_activity": "21-002-03"
            },
            {
                "code_activity": "21-002-04"
            },
            {
                "code_activity": "21-002-05"
            },
            {
                "code_activity": "21-003-01"
            },
            {
                "code_activity": "21-003-04"
            },
            {
                "code_activity": "21-003-05"
            },
            {
                "code_activity": "21-004-01"
            },
            {
                "code_activity": "21-004-02"
            },
            {
                "code_activity": "21-004-03"
            },
            {
                "code_activity": "21-004-04"
            },
            {
                "code_activity": "21-004-05"
            },
            {
                "code_activity": "21-005-01"
            },
            {
                "code_activity": "21-005-02"
            },
            {
                "code_activity": "21-005-03"
            },
            {
                "code_activity": "21-005-04"
            },
            {
                "code_activity": "21-005-05"
            },
            {
                "code_activity": "21-007-01"
            },
            {
                "code_activity": "21-007-02"
            },
            {
                "code_activity": "21-007-03"
            },
            {
                "code_activity": "21-007-04"
            },
            {
                "code_activity": "21-007-05"
            },
            {
                "code_activity": "21-008-01"
            },
            {
                "code_activity": "21-008-02"
            },
            {
                "code_activity": "21-008-03"
            },
            {
                "code_activity": "21-008-04"
            },
            {
                "code_activity": "21-008-05"
            },
            {
                "code_activity": "21-009-01"
            },
            {
                "code_activity": "21-009-02"
            },
            {
                "code_activity": "21-009-03"
            },
            {
                "code_activity": "21-009-04"
            },
            {
                "code_activity": "21-009-05"
            },
            {
                "code_activity": "21-010-01"
            },
            {
                "code_activity": "21-010-02"
            },
            {
                "code_activity": "21-010-03"
            },
            {
                "code_activity": "21-010-04"
            },
            {
                "code_activity": "21-010-05"
            },
            {
                "code_activity": "16-001-01"
            },
            {
                "code_activity": "16-001-02"
            },
            {
                "code_activity": "16-001-03"
            },
            {
                "code_activity": "16-002-01"
            },
            {
                "code_activity": "16-002-02"
            },
            {
                "code_activity": "16-002-03"
            },
            {
                "code_activity": "16-002-04"
            },
            {
                "code_activity": "16-002-05"
            },
            {
                "code_activity": "16-003-01"
            },
            {
                "code_activity": "16-003-02"
            },
            {
                "code_activity": "16-003-03"
            },
            {
                "code_activity": "16-003-04"
            },
            {
                "code_activity": "16-003-05"
            },
            {
                "code_activity": "16-004-01"
            },
            {
                "code_activity": "16-004-02"
            },
            {
                "code_activity": "16-004-03"
            },
            {
                "code_activity": "16-004-04"
            },
            {
                "code_activity": "16-004-05"
            },
            {
                "code_activity": "16-006-01"
            },
            {
                "code_activity": "16-006-02"
            },
            {
                "code_activity": "16-006-03"
            },
            {
                "code_activity": "16-006-04"
            },
            {
                "code_activity": "16-006-05"
            },
            {
                "code_activity": "16-007-01"
            },
            {
                "code_activity": "16-007-02"
            },
            {
                "code_activity": "16-007-03"
            },
            {
                "code_activity": "16-007-04"
            },
            {
                "code_activity": "16-007-05"
            },
            {
                "code_activity": "16-008-01"
            },
            {
                "code_activity": "16-008-02"
            },
            {
                "code_activity": "16-008-03"
            },
            {
                "code_activity": "16-008-04"
            },
            {
                "code_activity": "16-008-05"
            },
            {
                "code_activity": "16-009-01"
            },
            {
                "code_activity": "16-009-02"
            },
            {
                "code_activity": "16-009-03"
            },
            {
                "code_activity": "16-009-04"
            },
            {
                "code_activity": "16-009-05"
            },
            {
                "code_activity": "17-001-01"
            },
            {
                "code_activity": "17-001-02"
            },
            {
                "code_activity": "17-001-03"
            },
            {
                "code_activity": "17-001-04"
            },
            {
                "code_activity": "17-001-05"
            },
            {
                "code_activity": "17-002-01"
            },
            {
                "code_activity": "17-002-02"
            },
            {
                "code_activity": "17-002-03"
            },
            {
                "code_activity": "17-002-04"
            },
            {
                "code_activity": "17-002-05"
            },
            {
                "code_activity": "17-003-01"
            },
            {
                "code_activity": "17-003-02"
            },
            {
                "code_activity": "17-003-03"
            },
            {
                "code_activity": "17-003-04"
            },
            {
                "code_activity": "17-003-05"
            },
            {
                "code_activity": "17-004-01"
            },
            {
                "code_activity": "17-004-02"
            },
            {
                "code_activity": "17-004-03"
            },
            {
                "code_activity": "17-004-04"
            },
            {
                "code_activity": "17-004-05"
            },
            {
                "code_activity": "17-005-01"
            },
            {
                "code_activity": "17-005-02"
            },
            {
                "code_activity": "17-005-03"
            },
            {
                "code_activity": "17-005-04"
            },
            {
                "code_activity": "17-005-05"
            },
            {
                "code_activity": "17-006-01"
            },
            {
                "code_activity": "17-006-02"
            },
            {
                "code_activity": "17-006-03"
            },
            {
                "code_activity": "17-006-04"
            },
            {
                "code_activity": "17-006-05"
            },
            {
                "code_activity": "17-007-01"
            },
            {
                "code_activity": "17-007-02"
            },
            {
                "code_activity": "17-007-03"
            },
            {
                "code_activity": "17-007-04"
            },
            {
                "code_activity": "17-007-05"
            },
            {
                "code_activity": "17-008-01"
            },
            {
                "code_activity": "17-008-02"
            },
            {
                "code_activity": "17-008-03"
            },
            {
                "code_activity": "17-008-04"
            },
            {
                "code_activity": "17-008-05"
            },
            {
                "code_activity": "17-009-01"
            },
            {
                "code_activity": "17-009-02"
            },
            {
                "code_activity": "17-009-03"
            },
            {
                "code_activity": "17-009-04"
            },
            {
                "code_activity": "17-009-05"
            },
            {
                "code_activity": "17-010-01"
            },
            {
                "code_activity": "17-010-02"
            },
            {
                "code_activity": "17-010-03"
            },
            {
                "code_activity": "17-010-04"
            },
            {
                "code_activity": "17-010-05"
            },
            {
                "code_activity": "17-011-01"
            },
            {
                "code_activity": "17-011-02"
            },
            {
                "code_activity": "17-011-03"
            },
            {
                "code_activity": "17-011-04"
            },
            {
                "code_activity": "17-011-05"
            },
            {
                "code_activity": "17-012-01"
            },
            {
                "code_activity": "17-012-02"
            },
            {
                "code_activity": "17-012-03"
            },
            {
                "code_activity": "17-012-04"
            },
            {
                "code_activity": "17-012-05"
            },
            {
                "code_activity": "17-013-01"
            },
            {
                "code_activity": "17-013-02"
            },
            {
                "code_activity": "17-013-03"
            },
            {
                "code_activity": "17-013-04"
            },
            {
                "code_activity": "17-013-05"
            },
            {
                "code_activity": "18-003-01"
            },
            {
                "code_activity": "18-003-02"
            },
            {
                "code_activity": "18-003-03"
            },
            {
                "code_activity": "18-003-04"
            },
            {
                "code_activity": "18-003-05"
            },
            {
                "code_activity": "01-208-00"
            },
            {
                "code_activity": "01-209-00"
            },
            {
                "code_activity": "01-210-00"
            },
            {
                "code_activity": "23-001-01"
            },
            {
                "code_activity": "23-001-04"
            },
            {
                "code_activity": "23-002-04"
            },
            {
                "code_activity": "23-004-01"
            },
            {
                "code_activity": "23-004-04"
            },
            {
                "code_activity": "23-005-01"
            },
            {
                "code_activity": "23-005-04"
            },
            {
                "code_activity": "23-006-01"
            },
            {
                "code_activity": "23-006-04"
            },
            {
                "code_activity": "23-007-01"
            },
            {
                "code_activity": "23-007-04"
            },
            {
                "code_activity": "23-008-01"
            },
            {
                "code_activity": "23-008-04"
            },
            {
                "code_activity": "23-009-01"
            },
            {
                "code_activity": "23-010-04"
            },
            {
                "code_activity": "23-011-01"
            },
            {
                "code_activity": "23-012-01"
            },
            {
                "code_activity": "23-012-04"
            },
            {
                "code_activity": "23-013-01"
            },
            {
                "code_activity": "23-013-04"
            },
            {
                "code_activity": "23-014-01"
            },
            {
                "code_activity": "23-014-04"
            },
            {
                "code_activity": "23-015-01"
            },
            {
                "code_activity": "23-015-04"
            },
            {
                "code_activity": "23-016-01"
            },
            {
                "code_activity": "23-021-01"
            },
            {
                "code_activity": "23-022-02"
            },
            {
                "code_activity": "23-022-04"
            },
            {
                "code_activity": "23-023-01"
            },
            {
                "code_activity": "23-023-04"
            },
            {
                "code_activity": "23-024-01"
            },
            {
                "code_activity": "23-026-01"
            },
            {
                "code_activity": "23-031-04"
            },
            {
                "code_activity": "23-032-01"
            },
            {
                "code_activity": "23-032-04"
            },
            {
                "code_activity": "23-033-01"
            },
            {
                "code_activity": "23-034-01"
            },
            {
                "code_activity": "23-034-04"
            },
            {
                "code_activity": "23-035-01"
            },
            {
                "code_activity": "23-036-04"
            },
            {
                "code_activity": "23-037-01"
            },
            {
                "code_activity": "23-037-02"
            },
            {
                "code_activity": "23-037-03"
            },
            {
                "code_activity": "23-037-04"
            },
            {
                "code_activity": "23-038-01"
            },
            {
                "code_activity": "23-038-02"
            },
            {
                "code_activity": "23-038-04"
            },
            {
                "code_activity": "23-039-01"
            },
            {
                "code_activity": "23-039-02"
            },
            {
                "code_activity": "23-039-04"
            },
            {
                "code_activity": "23-040-01"
            },
            {
                "code_activity": "23-041-01"
            },
            {
                "code_activity": "23-041-04"
            },
            {
                "code_activity": "23-042-01"
            },
            {
                "code_activity": "23-042-04"
            },
            {
                "code_activity": "23-043-01"
            },
            {
                "code_activity": "23-043-04"
            },
            {
                "code_activity": "23-044-01"
            },
            {
                "code_activity": "23-044-02"
            },
            {
                "code_activity": "23-044-04"
            },
            {
                "code_activity": "23-045-01"
            },
            {
                "code_activity": "23-046-01"
            },
            {
                "code_activity": "23-047-01"
            },
            {
                "code_activity": "23-047-02"
            },
            {
                "code_activity": "23-047-04"
            },
            {
                "code_activity": "23-048-01"
            },
            {
                "code_activity": "23-048-02"
            },
            {
                "code_activity": "23-048-04"
            },
            {
                "code_activity": "23-049-01"
            },
            {
                "code_activity": "23-050-01"
            },
            {
                "code_activity": "23-051-01"
            },
            {
                "code_activity": "23-051-04"
            },
            {
                "code_activity": "23-052-01"
            },
            {
                "code_activity": "23-052-04"
            },
            {
                "code_activity": "23-053-01"
            },
            {
                "code_activity": "23-054-04"
            },
            {
                "code_activity": "23-055-01"
            },
            {
                "code_activity": "23-056-01"
            },
            {
                "code_activity": "23-057-01"
            },
            {
                "code_activity": "23-058-01"
            },
            {
                "code_activity": "23-059-01"
            },
            {
                "code_activity": "23-059-02"
            },
            {
                "code_activity": "23-060-01"
            },
            {
                "code_activity": "23-062-02"
            },
            {
                "code_activity": "23-063-01"
            },
            {
                "code_activity": "23-063-02"
            },
            {
                "code_activity": "23-064-01"
            },
            {
                "code_activity": "23-064-02"
            },
            {
                "code_activity": "23-065-01"
            },
            {
                "code_activity": "23-065-02"
            },
            {
                "code_activity": "22-001-01"
            },
            {
                "code_activity": "22-001-02"
            },
            {
                "code_activity": "22-001-03"
            },
            {
                "code_activity": "22-001-04"
            },
            {
                "code_activity": "22-001-05"
            },
            {
                "code_activity": "22-002-01"
            },
            {
                "code_activity": "22-002-02"
            },
            {
                "code_activity": "22-002-03"
            },
            {
                "code_activity": "22-002-04"
            },
            {
                "code_activity": "22-002-05"
            },
            {
                "code_activity": "22-003-01"
            },
            {
                "code_activity": "22-003-02"
            },
            {
                "code_activity": "22-003-03"
            },
            {
                "code_activity": "22-003-04"
            },
            {
                "code_activity": "22-003-05"
            },
            {
                "code_activity": "22-004-01"
            },
            {
                "code_activity": "22-004-02"
            },
            {
                "code_activity": "22-004-03"
            },
            {
                "code_activity": "22-004-04"
            },
            {
                "code_activity": "22-004-05"
            },
            {
                "code_activity": "22-006-01"
            },
            {
                "code_activity": "22-006-02"
            },
            {
                "code_activity": "22-006-03"
            },
            {
                "code_activity": "22-006-04"
            },
            {
                "code_activity": "22-006-05"
            },
            {
                "code_activity": "22-007-01"
            },
            {
                "code_activity": "22-007-02"
            },
            {
                "code_activity": "22-007-03"
            },
            {
                "code_activity": "22-007-04"
            },
            {
                "code_activity": "22-007-05"
            },
            {
                "code_activity": "22-008-01"
            },
            {
                "code_activity": "22-008-02"
            },
            {
                "code_activity": "22-008-03"
            },
            {
                "code_activity": "22-008-04"
            },
            {
                "code_activity": "22-008-05"
            },
            {
                "code_activity": "22-009-01"
            },
            {
                "code_activity": "22-009-02"
            },
            {
                "code_activity": "22-009-03"
            },
            {
                "code_activity": "22-009-04"
            },
            {
                "code_activity": "22-009-05"
            },
            {
                "code_activity": "22-011-01"
            },
            {
                "code_activity": "22-011-02"
            },
            {
                "code_activity": "22-011-03"
            },
            {
                "code_activity": "22-011-04"
            },
            {
                "code_activity": "22-011-05"
            },
            {
                "code_activity": "22-012-01"
            },
            {
                "code_activity": "22-012-02"
            },
            {
                "code_activity": "22-012-03"
            },
            {
                "code_activity": "22-012-04"
            },
            {
                "code_activity": "22-012-05"
            },
            {
                "code_activity": "22-013-01"
            },
            {
                "code_activity": "22-013-02"
            },
            {
                "code_activity": "22-013-03"
            },
            {
                "code_activity": "22-013-04"
            },
            {
                "code_activity": "22-013-05"
            },
            {
                "code_activity": "22-014-01"
            },
            {
                "code_activity": "22-014-02"
            },
            {
                "code_activity": "22-014-03"
            },
            {
                "code_activity": "22-014-04"
            },
            {
                "code_activity": "22-014-05"
            },
            {
                "code_activity": "22-015-01"
            },
            {
                "code_activity": "22-015-02"
            },
            {
                "code_activity": "22-015-03"
            },
            {
                "code_activity": "22-015-04"
            },
            {
                "code_activity": "22-015-05"
            },
            {
                "code_activity": "22-016-01"
            },
            {
                "code_activity": "22-016-02"
            },
            {
                "code_activity": "22-016-03"
            },
            {
                "code_activity": "22-016-04"
            },
            {
                "code_activity": "22-016-05"
            },
            {
                "code_activity": "22-017-01"
            },
            {
                "code_activity": "22-017-02"
            },
            {
                "code_activity": "22-017-03"
            },
            {
                "code_activity": "22-017-04"
            },
            {
                "code_activity": "22-017-05"
            },
            {
                "code_activity": "22-018-01"
            },
            {
                "code_activity": "22-018-02"
            },
            {
                "code_activity": "22-018-03"
            },
            {
                "code_activity": "22-018-04"
            },
            {
                "code_activity": "22-018-05"
            },
            {
                "code_activity": "22-019-01"
            },
            {
                "code_activity": "22-019-02"
            },
            {
                "code_activity": "22-019-03"
            },
            {
                "code_activity": "22-019-04"
            },
            {
                "code_activity": "22-019-05"
            },
            {
                "code_activity": "22-020-01"
            },
            {
                "code_activity": "22-020-02"
            },
            {
                "code_activity": "22-020-03"
            },
            {
                "code_activity": "22-020-04"
            },
            {
                "code_activity": "22-020-05"
            },
            {
                "code_activity": "22-021-01"
            },
            {
                "code_activity": "22-021-02"
            },
            {
                "code_activity": "22-021-03"
            },
            {
                "code_activity": "22-021-04"
            },
            {
                "code_activity": "22-021-05"
            },
            {
                "code_activity": "28-001-01"
            }
        ]';

        $data_codes = json_decode($data_codes, true);
        foreach ($data_codes as $data_code) {
            $find_license = License::where('activity_code', $data_code)->first();
            if (!empty($find_license)) {
                $find_license->is_active = 1;
                $find_license->save();
            }
        }
    }
}
