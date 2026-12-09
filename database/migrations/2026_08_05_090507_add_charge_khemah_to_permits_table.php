<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChargeKhemahToPermitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->decimal('charge_khemah', 10, 2)->nullable()->default(0)->after('charge_assistant');
            $table->string('ada_permit_khemah')->nullable()->after('atas_parking');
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
            $table->dropColumn('charge_khemah');
            $table->dropColumn('ada_permit_khemah');
        });
    }
}
