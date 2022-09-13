<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentQuestionAnswer extends Model
{
    protected $table='student_question_answers';
    const CREATED_AT='created_at';
    const UPDATED_AT='updated_at';
    protected $fillable=['student_id','test_series_id','test_id','attempt_number','qustion_serial_number','exam_time','question_id','question','option1','option2','option3','option4','correct_answer_id','correct_answer','student_answer','student_answer_id','check_answer_status'];
}
