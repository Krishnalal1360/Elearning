<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestSeriesSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('test_series_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('test_series_id')->unsigned();
            $table->foreign('test_series_id')->references('id')->on('test_series')->onDelete('cascade');
            $table->bigInteger('all_subject_id')->default(0);
            $table->string('all_subject_name')->nullable();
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
        Schema::dropIfExists('test_series_subjects');
    }
}
