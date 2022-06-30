<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradeTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trade_types', function (Blueprint $table) {
            $table->id();
            $table->string('trade_name');
            $table->unsignedBigInteger('class_type_id');
            $table->foreign('class_type_id')->references('id')->on('class_types')->onDelete('cascade');
            $table->unsignedBigInteger('degree_type_id');
            $table->foreign('degree_type_id')->references('id')->on('degree_types')->onDelete('cascade');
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
        Schema::dropIfExists('trade_types');
    }
}
