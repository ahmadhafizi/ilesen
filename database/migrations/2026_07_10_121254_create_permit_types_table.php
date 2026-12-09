<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermitTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permit_types', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('activity_code')->nullable();
            $table->string('name')->nullable();
            $table->string('description')->nullable();
            $table->string('group')->nullable();
            $table->string('approval_type')->nullable();
            $table->integer('is_ssm')->default(0);
            $table->integer('tempoh_hari')->default(365);
            $table->decimal('fi_asas', 10, 2)->default(0);
            $table->decimal('fi_proses', 10, 2)->default(0);
            $table->decimal('fi_staff', 10, 2)->default(0);
            $table->decimal('fi_parking', 10, 2)->default(0);
            $table->string('cagaran')->default(0);
            $table->integer('max_staff')->default(0);
            $table->integer('allow_helper')->default(0);
            $table->integer('malaysian_helper')->default(0);
            $table->integer('is_tarikh_mula')->nullable()->default(0);
            $table->integer('is_tarikh_tamat')->nullable()->default(0);
            $table->integer('is_bilangan_hari')->nullable()->default(0);
            $table->integer('is_bilangan_bulan')->nullable()->default(0);
            $table->integer('is_bilangan_meja')->nullable()->default(0);
            $table->integer('is_bilangan_tapak')->nullable()->default(0);
            $table->integer('is_bilangan_petak')->nullable()->default(0);
            $table->integer('is_bilangan_unit_gegantung')->nullable()->default(0);
            $table->integer('is_bilangan_unit_pelekat')->nullable()->default(0);
            $table->integer('is_bilangan_tempoh')->nullable()->default(0);
            $table->integer('is_bilangan_penjaja_kelompok')->nullable()->default(0);
            $table->integer('is_waktu_operasi')->nullable()->default(0);
            $table->integer('is_ada_makanan_minuman')->nullable()->default(0);
            $table->integer('is_ada_gunting_rambut')->nullable()->default(0);
            $table->integer('is_dalam_bangunan')->nullable()->default(0);
            $table->integer('is_atas_parking')->nullable()->default(0);
            $table->integer('is_active')->nullable();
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
        Schema::dropIfExists('permit_types');
    }
}
