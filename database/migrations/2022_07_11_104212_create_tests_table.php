<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tests', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('test_series_id')->unsigned();
            $table->foreign('test_series_id')->references('id')->on('test_series')->onDelete('cascade');
            $table->bigInteger('test_series_subject_id')->unsigned();
            $table->foreign('test_series_subject_id')->references('id')->on('test_series_subjects')->onDelete('cascade');
            $table->string('test_name')->nullable();
            $table->bigInteger('test_duration')->default(0);
            $table->integer('no_of_questions')->default(0);
            $table->tinyInteger('is_active')->default(0)->comment('1->active, 0->inactive');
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
        Schema::dropIfExists('tests');
    }
}
