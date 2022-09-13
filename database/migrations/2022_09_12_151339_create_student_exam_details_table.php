<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentExamDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_exam_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->unsignedBigInteger('test_series_id')->nullable();
            $table->unsignedBigInteger('test_id')->nullable();
            $table->string('attempt_number')->nullable();
            $table->string('total_attempt_question')->nullable();
            $table->unsignedBigInteger('total_correct_answer')->nullable();
            $table->string('total_skip_answer')->nullable();
            $table->string('total_wrong_answer')->nullable();
            $table->string('total_exam_time')->nullable();
            $table->string('exam_percentage')->nullable();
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
        Schema::dropIfExists('student_exam_details');
    }
}
