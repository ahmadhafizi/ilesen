<?php

namespace Database\Seeders;

use App\Models\PermitDocument;
use Illuminate\Database\Seeder;

class PermitDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 1;
        $permit_document->document_code     = 'GLT';
        $permit_document->document_name     = 'Gambar Lokasi Tapak';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = '';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 1;
        $permit_document->document_code     = 'GTP';
        $permit_document->document_name     = 'Gambar Tapak Parking';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = 'atas_parking';
        $permit_document->trigger_value     = 1;
        $permit_document->file_count_type   = 'triple';
        $permit_document->notes             = 'Wajib jika aktiviti dijalankan atas parking';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 1;
        $permit_document->document_code     = 'SKPM';
        $permit_document->document_name     = 'Sijil Kursus Pengendali Makanan';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = 'ada_makanan_minuman';
        $permit_document->trigger_value     = 1;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = 'Wajib jika aktiviti melibatkan makanan/minuman';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 1;
        $permit_document->document_code     = 'SST';
        $permit_document->document_name     = 'Sijil Suntikan Tifoid';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = 'ada_makanan_minuman';
        $permit_document->trigger_value     = 1;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = 'Wajib jika aktiviti melibatkan makanan/minuman';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 7;
        $permit_document->document_code     = 'GLT';
        $permit_document->document_name     = 'Gambar Lokasi Tapak';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = null;
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 7;
        $permit_document->document_code     = 'GTP';
        $permit_document->document_name     = 'Gambar Tapak Parking';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = 'atas_parking';
        $permit_document->trigger_value     = 1;
        $permit_document->file_count_type   = 'triple';
        $permit_document->notes             = 'Wajib jika aktiviti dijalankan atas parking';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 7;
        $permit_document->document_code     = 'SPB';
        $permit_document->document_name     = 'Salinan Penyata Bank';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = 'Wajib memuat naik dokumen untuk tuntutan wang cagaran.';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 7;
        $permit_document->document_code     = 'PITA';
        $permit_document->document_name     = 'Polisi Insuran Tanggungan Awam';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = null;
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 8;
        $permit_document->document_code     = 'DBP';
        $permit_document->document_name     = 'Sijil Pengesahan DBP';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = null;
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 8;
        $permit_document->document_code     = 'SPB';
        $permit_document->document_name     = 'Salinan Penyata Bank';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = 'Wajib memuat naik dokumen untuk tuntutan wang cagaran.';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 8;
        $permit_document->document_code     = 'GVI';
        $permit_document->document_name     = 'Gambar Visual Iklan';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = null;
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();

        $permit_document                    = new PermitDocument;
        $permit_document->permit_type_id    = 8;
        $permit_document->document_code     = 'LPPDPIDJ';
        $permit_document->document_name     = 'Lesen Pemajuan Perumahan Dan Permit Iklan Dan Jualan';
        $permit_document->document_category = 'upload';
        $permit_document->is_required       = 1;
        $permit_document->trigger_field     = null;
        $permit_document->trigger_value     = null;
        $permit_document->file_count_type   = 'single';
        $permit_document->notes             = 'Wajib memuat naik dokumen untuk tuntutan wang cagaran.';
        $permit_document->sort_order        = 1;
        $permit_document->is_active         = 1;
        $permit_document->save();
    }
}
