<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsBilanganDiKakiLimaToPermitTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->integer('is_bilangan_di_kaki_lima')->nullable()->default(0)->after('is_bilangan_bulan');
            $table->integer('is_bilangan_di_parking')->nullable()->default(0)->after('is_bilangan_di_kaki_lima');
            $table->integer('is_bilangan_di_kawasan_lapang')->nullable()->default(0)->after('is_bilangan_di_parking');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->dropColumn('is_bilangan_di_kaki_lima');
            $table->dropColumn('is_bilangan_di_parking');
            $table->dropColumn('is_bilangan_di_kawasan_lapang');
        });
    }
}
