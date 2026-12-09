<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplianceFeedbacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compliance_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->integer('compliance_id')->nullable();
            $table->text('license_remark')->nullable();
            $table->text('store_sign_remark')->nullable();
            $table->text('document_remark')->nullable();
            $table->text('risk1_remark')->nullable();
            $table->text('risk2_remark')->nullable();
            $table->text('risk3_remark')->nullable();
            $table->text('risk4_remark')->nullable();
            $table->text('risk5_remark')->nullable();
            $table->string('status')->nullable();
            $table->string('datetime_submit')->nullable();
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
        Schema::dropIfExists('compliance_feedbacks');
    }
}
