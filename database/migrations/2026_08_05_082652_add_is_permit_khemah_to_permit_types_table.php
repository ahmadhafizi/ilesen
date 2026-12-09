<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsPermitKhemahToPermitTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->integer('is_permit_khemah')->nullable()->default(0)->after('is_atas_parking');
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
            $table->dropColumn('is_permit_khemah');
        });
    }
}
