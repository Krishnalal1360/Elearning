<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBatchPaymentTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('batch_payment_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('batch_id');
            $table->foreign('batch_id')->references('id')->on('batchs')->onDelete('cascade');
            $table->unsignedBigInteger('site_payment_type_id');
            $table->foreign('site_payment_type_id')->references('id')->on('site_payment_types')->onDelete('cascade');
            $table->string('monthly');
            $table->string('half_yearly');
            $table->string('yearly');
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
        Schema::dropIfExists('batch_payment_types');
    }
}
