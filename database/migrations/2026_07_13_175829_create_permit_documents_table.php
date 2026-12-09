<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePermitDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permit_documents', function (Blueprint $table) {
            $table->id();
            $table->integer('permit_type_id')->nullable();
            $table->string('document_code')->nullable();
            $table->string('document_name')->nullable();
            $table->string('document_category')->nullable();
            $table->string('is_required')->nullable();
            $table->string('trigger_field')->nullable();
            $table->string('trigger_value')->nullable();
            $table->string('file_count_type')->nullable();
            $table->string('notes')->nullable();
            $table->string('sort_order')->nullable();
            $table->string('is_active')->nullable();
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
        Schema::dropIfExists('permit_documents');
    }
}
