<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentQuestionAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_question_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->nullable();
            $table->unsignedBigInteger('test_series_id')->nullable();
            $table->unsignedBigInteger('test_id')->nullable();
            $table->string('attempt_number')->nullable();
            $table->string('qustion_serial_number')->nullable();
            $table->unsignedBigInteger('question_id')->nullable();
            $table->string('question')->nullable();
            $table->string('option1')->nullable();
            $table->string('option2')->nullable();
            $table->string('option3')->nullable();
            $table->string('option4')->nullable();
            $table->string('correct_answer_id')->nullable();
            $table->string('correct_answer')->nullable();
            $table->string('student_answer')->nullable();
            $table->string('student_answer_id')->nullable();
            $table->string('check_answer_status')->nullable()->comment('1=>correct,2=>skip,3=>wrong,0=>no given answer');
            $table->string('exam_time')->nullable();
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
        Schema::dropIfExists('student_question_answers');
    }
}
