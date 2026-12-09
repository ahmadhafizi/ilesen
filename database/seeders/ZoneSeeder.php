<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = '[
            {
                "street": "TAMAN JASA PERWIRA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN JASA UTAMA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN JASA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG BENDAHARA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "BANDAR BARU SELAYANG FASA 2",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG SUNGAI TUA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG LAKSAMANA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG NAKHODA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG SUNGAI KERTAS",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG MAKHKOTA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "SELAYANG BARU",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG INDAH",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SRI SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "MEDAN BATU CAVES",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN RAINTREE",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN BATU CAVES",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KAMPUNG SELAYANG INDAH",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG SEGAR",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "BANDAR BARU SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG MUTIARA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "DATARAN TEMPLER",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN PINGGIRAN TEMPLER",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "PUNCAK TEMPLER",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "SELAYANG HEIGHTS",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "ONE SIEERA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "PRIMA SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "ONE SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN PRIMA SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN BUKIT IDAMAN",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN BIDARA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG UTAMA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN SELAYANG JAYA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "SELAYANG PANDANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": " HOSPITAL SELAYANG",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "PARAGON UTAMA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "KEPONG ULU",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "FRIM",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN DAYA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "DESA JAYA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN INDAH PERDANA",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "TAMAN EHSAN",
                "district": "SELAYANG",
                "zone_code": "2"
            },
            {
                "street": "PERINDUSTRIAN SRI EHSAN",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KAWASAN INDUSTRI TAMAN EHSAN",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN USAHA JAYA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN PERINDUSTRIAN EHSAN JAYA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN INDAH PERDANA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "DESA AMAN PURI",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN WANGSA PERMAI",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN PERINDUSTRIAN DESA AMAN (IDA)",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN PERINDUSTRIAN KIP",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KAWASAN PERINDUSTRIAN TAGO",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "INDUSTRI PRIMONT PERDANA, KG DESA AMAN",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KG DESA AMAN",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "SIERRAMAS / VALENCIA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "JALAN KUSTA, KAWASAN INDUSTRI KAMPUNG JAYA SUNGAI BULOH",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KG MELAYU SG BULOH",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN PERINDUSTRIAN BUKIT INDAH",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "JALAN BRP 8 & 9, BUKIT RAHMAN PUTRA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN MATANG PAGAR",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN MATANG JAYA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "SAUJANA AKASIA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN SRI PUTRA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "MAGILDS INDUSTRIAL PARK",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "TAMAN DESA BUKIT INDAH",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "PUTRA INDUSTRIAL PARK",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "JALAN KUANG",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KAMPUNG ORANG ASLI, KUANG",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KAWASAN PERINDUSTRIAN KUNDANG",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "KUNDANG JAYA",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "GAMUDA GARDENS",
                "district": "KEPONG",
                "zone_code": "3"
            },
            {
                "street": "DOLOMITE BATU CAVES",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SUNWAY BATU CAVES",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN INDUSTRI BOLTON",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "PRIMA SERI GOMBAK",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SRI GOMBAK",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "GOMBAK PERMAI",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN PINGGIRAN INDAH",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN PINGGIRAN",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG MELAYU WIRA DAMAI",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG BAHTERA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN BUKIT PERMATA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG SUNGAI CHINCHIN",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "GOMBAK UTARA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "UIA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "SUNGAI PUSU",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAWASAN INDUSTRIAL BATU CAVES",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN INDUSTRI DOLOMITE",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SELASEH",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SRI BATU CAVES",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SAMUDRA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN DESA MINANG",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "GREENWOOD",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN BERLIAN",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN SAHABAT",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG SIMPANG TIGA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "GOMBAK RIA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG CHANGKAT",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "KAMPUNG KERDAS",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "GOMBAK SETIA",
                "district": "GOMBAK",
                "zone_code": "1"
            },
            {
                "street": "TAMAN AMANSIARA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TEMPLER PARK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN RIMBA TEMPLER",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SETIA JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SETIA RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PUSAT PERNIAGAAN REEF 1",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN KANCING JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN MAWAR",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN TUN TEJA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN PKNS BATU 17",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN TUN PERAK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PUSAT PERNIAGAAN REEF 2",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN BERSATU",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN PERINDUSTRIAN TAMAN GREATYEAR",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN PERUSAHAAN BATU 17",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "B & G KOMERSIAL SENTRAL",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KG LEE KIM SAI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAMPUNG MELAYU BATU 16",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KG SG TERENTANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAMPUNG MELAYU BATU 17",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN INDUSTRI RAWANG PERDANA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "RAWANG PERDANA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAMPUNG KENANGA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN BUKIT RAWANG PUTRA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PUSAT BANDAR BARU RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "RAWANG ONE",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PEKAN RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "RAWANG WALK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SRI HIJAU",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "NEW GREEN PARK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN WATERFALL",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "RAWANG MUTIARA BUSINESS PARK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN PERINDUSTRIAN HIJAU",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN BUKIT RAWANG JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN PERUSAHAAN BATU 20",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "BUKIT RAWANG JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN INDUSTRI BUKIT RAWANG JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN INDUSTRI RAWANG HI-TECH",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAMPUNG TANJUNG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN RAWANG TIN",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SRI RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN GARING UTAMA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN GARING JAYA",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KAWASAN PERINDUSTRIAN KRI RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KG SG DUA TAMBAHAN",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN INDUSTRI INTEGRASI RAWANG (RAWANG INTEGRATED)",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN PELANGI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN INDUSTRI NAUTICAL",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN PERINDUSTRIAN PLATINUM",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN RAWANG IDAMAN",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN PERINDUSTRIAN BELMAS JOHAN",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PERINDUSTRIAN RAWANG INDAH",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KOTA EMERALD EAST",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN PERINDUSTRIAN UB",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SARI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KEMARIS",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN BAYU",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN ANGGUN",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KOTA EMERALD WEST",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN BAYU PERMAI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "RAWANG FOOD INDUSTRIAL PARK",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PUSAT PERDAGANGAN MAISONS",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "KG SG BAKAU",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN VELOX",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "BANDAR CONUTRY HOMES",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN SAUJANA RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "SAUJANA TEKNOLOGI RAWANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "TAMAN M RESIDENSI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "BANDAR TASIK PUTERI",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "BATU ARANG",
                "district": "RAWANG",
                "zone_code": "4"
            },
            {
                "street": "PERINDUSTRIAN KOTA PUTERI",
                "district": "RAWANG",
                "zone_code": "4"
            }
        ]';

        $datas = json_decode($datas);
        foreach ($datas as $data) {
            $zone           = new Zone;
            $zone->zone     = $data->zone_code;
            $zone->street   = $data->street;
            $zone->district = $data->district;
            $zone->save();
        }
    }
}
