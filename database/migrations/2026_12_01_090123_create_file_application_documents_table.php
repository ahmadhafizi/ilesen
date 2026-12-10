<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFileApplicationDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('file_application_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->integer('application_document_id')->nullable();
            $table->longText('json_file_path')->nullable();
            $table->longText('json_info')->nullable();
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
        Schema::dropIfExists('file_application_documents');
    }
}
