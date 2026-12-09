<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBilanganDiKakiLimaToPermitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->string('bilangan_pembantu')->nullable()->after('bilangan_penjaja_kelompok');
            $table->string('bilangan_di_kaki_lima')->nullable()->after('bilangan_bulan');
            $table->string('bilangan_di_parking')->nullable()->after('bilangan_di_kaki_lima');
            $table->string('bilangan_di_kawasan_lapang')->nullable()->after('bilangan_di_parking');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->dropColumn('bilangan_pembantu');
            $table->dropColumn('bilangan_di_kaki_lima');
            $table->dropColumn('bilangan_di_parking');
            $table->dropColumn('bilangan_di_kawasan_lapang');
        });
    }
}
