<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalEmployeesToApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->integer('total_employees')->nullable()->after('company_size');
            $table->integer('foreign_employees')->nullable()->after('total_employees');
            $table->integer('expected_new_employees')->nullable()->after('foreign_employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('total_employees');
            $table->dropColumn('foreign_employees');
            $table->dropColumn('expected_new_employees');
        });
    }
}
