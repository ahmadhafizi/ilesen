<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileSsmsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_ssms', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->text('file_path_array')->nullable();
            $table->string('company_name')->nullable();
            $table->string('registration_number')->nullable();
            $table->text('business_address')->nullable();
            $table->text('nature_of_business')->nullable();
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('retained_earning')->nullable();
            $table->string('revenue')->nullable();
            $table->string('profit_loss_before_tax')->nullable();
            $table->string('profit_loss_after_tax')->nullable();
            $table->text('director_list')->nullable();
            $table->text('business_type')->nullable();
            $table->text('business_activity_type')->nullable();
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
        Schema::dropIfExists('file_ssms');
    }
}
