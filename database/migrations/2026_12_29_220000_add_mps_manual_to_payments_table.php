<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMpsManualToPaymentsTable extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('mps_manual_status')->nullable()->after('mps_message');
            $table->unsignedBigInteger('mps_manual_by')->nullable()->after('mps_manual_status');
            $table->timestamp('mps_manual_at')->nullable()->after('mps_manual_by');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['mps_manual_status', 'mps_manual_by', 'mps_manual_at']);
        });
    }
}
