<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentExamDetails extends Model
{
 protected $table='student_exam_details';
 const CREATED_AT='created_at';
 const UPDATED_AT='updated_at';
 protected $fillable=['student_id','test_series_id','test_id','attempt_number','total_attempt_question','total_correct_answer','total_skip_answer','total_wrong_answer','total_exam_time','exam_percentage'];
}
