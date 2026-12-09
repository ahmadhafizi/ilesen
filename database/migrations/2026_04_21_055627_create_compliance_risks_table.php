<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplianceRisksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compliance_risks', function (Blueprint $table) {
            $table->id();
            $table->integer('no')->nullable();
            $table->string('section')->nullable();
            $table->string('risk')->nullable();
            $table->integer('score')->nullable();
            $table->string('override')->nullable();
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
        Schema::dropIfExists('compliance_risks');
    }
}
