<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompliancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compliances', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->integer('user_officer_id')->nullable();
            $table->text('other_officer')->nullable();
            $table->text('license_remark')->nullable();
            $table->text('store_sign_remark')->nullable();
            $table->text('document_array')->nullable();
            $table->text('document_remark')->nullable();
            $table->text('risk1_array')->nullable();
            $table->text('risk2_array')->nullable();
            $table->text('risk3_array')->nullable();
            $table->text('risk4_array')->nullable();
            $table->text('risk5_array')->nullable();
            $table->text('risk1_remark')->nullable();
            $table->text('risk2_remark')->nullable();
            $table->text('risk3_remark')->nullable();
            $table->text('risk4_remark')->nullable();
            $table->text('risk5_remark')->nullable();
            $table->integer('risk1_score')->nullable();
            $table->integer('risk2_score')->nullable();
            $table->integer('risk3_score')->nullable();
            $table->integer('risk4_score')->nullable();
            $table->integer('risk5_score')->nullable();
            $table->decimal('total_score', 10, 2)->nullable();
            $table->string('override')->nullable();
            $table->string('status')->nullable();
            $table->string('progress')->nullable();
            $table->string('datetime_start')->nullable();
            $table->string('datetime_end')->nullable();
            $table->integer('is_notified')->nullable();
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
        Schema::dropIfExists('compliances');
    }
}
