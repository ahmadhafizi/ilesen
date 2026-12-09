<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLicensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('licenses', function (Blueprint $table) {
            $table->id();
            $table->string('object_code')->nullable();
            $table->text('object_desc')->nullable();
            $table->string('activity_code')->nullable();
            $table->text('activity_desc')->nullable();
            $table->string('transaction_code')->nullable();
            $table->text('transaction_desc')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('activity')->nullable();
            $table->string('size')->nullable();
            $table->string('min_size')->nullable();
            $table->string('max_size')->nullable();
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
        Schema::dropIfExists('licenses');
    }
}
