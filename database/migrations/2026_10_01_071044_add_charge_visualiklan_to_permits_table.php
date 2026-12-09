<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChargeVisualiklanToPermitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permits', function (Blueprint $table) {
            $table->decimal('charge_visualiklan', 10, 2)->nullable()->default(0)->after('charge_khemah');
            $table->string('bilangan_visualiklan')->nullable()->after('bilangan_petak');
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
            $table->dropColumn('charge_visualiklan');
            $table->dropColumn('bilangan_visualiklan');
        });
    }
}
