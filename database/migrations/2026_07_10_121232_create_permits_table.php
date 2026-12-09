<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->string('ref_no')->nullable();
            $table->integer('step')->nullable();
            $table->integer('permit_type_id')->nullable();
            $table->string('name')->nullable();
            $table->string('ssm_no')->nullable();
            $table->string('license_name')->nullable();
            $table->text('activity_type')->nullable();
            $table->text('activity_description')->nullable();
            $table->decimal('charge_permit', 10, 2)->nullable()->default(0);
            $table->decimal('charge_sticker', 10, 2)->nullable()->default(0);
            $table->decimal('charge_cagaran', 10, 2)->nullable()->default(0);
            $table->decimal('charge_parking', 10, 2)->nullable()->default(0);
            $table->decimal('charge_assistant', 10, 2)->nullable()->default(0);
            $table->decimal('charge_processing', 10, 2)->nullable()->default(0);
            $table->decimal('subtotal_price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('notification')->nullable();
            $table->string('expiration_date')->nullable();
            $table->text('remark')->nullable();
            $table->string('tarikh_mula')->nullable();
            $table->string('tarikh_tamat')->nullable();
            $table->string('bilangan_hari')->nullable();
            $table->string('bilangan_bulan')->nullable();
            $table->string('bilangan_meja')->nullable();
            $table->string('bilangan_tapak')->nullable();
            $table->string('bilangan_petak')->nullable();
            $table->string('bilangan_unit_gegantung')->nullable();
            $table->string('bilangan_unit_pelekat')->nullable();
            $table->string('bilangan_tempoh')->nullable();
            $table->string('bilangan_penjaja_kelompok')->nullable();
            $table->string('waktu_operasi')->nullable();
            $table->string('ada_makanan_minuman')->nullable();
            $table->string('ada_gunting_rambut')->nullable();
            $table->string('dalam_bangunan')->nullable();
            $table->string('atas_parking')->nullable();
            $table->string('account_no')->nullable();
            $table->string('series_no')->nullable();
            $table->string('file_no')->nullable();
            $table->string('mps_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permits');
    }
}
