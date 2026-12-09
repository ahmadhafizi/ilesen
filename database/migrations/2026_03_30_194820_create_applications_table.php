<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('ref_no')->nullable();
            $table->integer('step')->nullable();
            $table->string('name')->nullable();
            $table->string('ssm_no')->nullable();
            $table->string('open_time')->nullable();
            $table->string('close_time')->nullable();
            $table->string('company_size')->nullable();
            $table->string('is_resident')->nullable();
            $table->string('license_name')->nullable();
            $table->decimal('subtotal_price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('status')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('notification')->nullable();
            $table->string('expiration_date')->nullable();
            $table->text('remark')->nullable();
            $table->string('account_no')->nullable();
            $table->string('series_no')->nullable();
            $table->string('file_no')->nullable();
            $table->string('mps_status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('applications');
    }
}
