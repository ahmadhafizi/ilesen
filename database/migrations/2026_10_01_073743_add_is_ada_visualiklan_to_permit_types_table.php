<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsAdaVisualiklanToPermitTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->integer('is_ada_visualiklan')->nullable()->default(0)->after('is_ada_gunting_rambut');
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
            $table->dropColumn('is_ada_visualiklan');
        });
    }
}
