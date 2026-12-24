<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCagaranMpsToPermitsTable extends Migration
{
    public function up()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->string('cagaran_account_no')->nullable()->after('mps_status');
            $table->string('cagaran_mps_status')->nullable()->after('cagaran_account_no');
        });
    }

    public function down()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->dropColumn(['cagaran_account_no', 'cagaran_mps_status']);
        });
    }
}
