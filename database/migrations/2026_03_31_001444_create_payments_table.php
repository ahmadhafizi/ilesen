<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id')->nullable();
            $table->string('ref_no')->nullable();
            $table->string('description')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->string('channel')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('transaction_order_no')->nullable();
            $table->string('transaction_time')->nullable();
            $table->string('transaction_amount')->nullable();
            $table->string('status')->nullable();
            $table->string('status_description')->nullable();
            $table->string('buyer_bank_name')->nullable();
            $table->string('buyer_bank_id')->nullable();
            $table->string('skey')->nullable();
            $table->string('shash')->nullable();
            $table->string('skey_status')->nullable();
            $table->string('mps_status')->nullable();
            $table->string('mps_message')->nullable();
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
        Schema::dropIfExists('payments');
    }
}
