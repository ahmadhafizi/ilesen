<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmendmentItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('amendment_items', function (Blueprint $table) {
            $table->id();
            $table->integer('amendment_id')->nullable();
            $table->string('type')->nullable()->comment('ownership,company,activity,store_sign,address');
            $table->string('operation')->nullable()->comment('add,change,remove');
            $table->longText('old_data')->nullable();
            $table->longText('data')->nullable();
            $table->decimal('charge_price', 10, 2)->nullable();
            $table->decimal('subtotal_price', 10, 2)->nullable();
            $table->decimal('total_price', 10, 2)->nullable();
            $table->string('status')->nullable();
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
        Schema::dropIfExists('amendment_items');
    }
}
