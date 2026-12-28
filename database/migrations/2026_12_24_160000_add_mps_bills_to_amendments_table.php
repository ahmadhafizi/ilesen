<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMpsBillsToAmendmentsTable extends Migration
{
    public function up()
    {
        Schema::table('amendments', function (Blueprint $table) {
            $table->text('mps_bills')->nullable()->after('mps_status');
        });
    }

    public function down()
    {
        Schema::table('amendments', function (Blueprint $table) {
            $table->dropColumn('mps_bills');
        });
    }
}
