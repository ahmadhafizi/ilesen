<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileIcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_ics', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->string('role')->nullable();
            $table->string('file_path')->nullable();
            $table->string('name')->nullable();
            $table->string('ic_no')->nullable();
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
        Schema::dropIfExists('file_ics');
    }
}
