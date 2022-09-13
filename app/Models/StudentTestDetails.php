<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTestDetails extends Model
{
    protected $table='student_test_details';
    const CREATED_AT='created_at';
    const UPDATED_AT='updated_at';
    protected $fillable=['student_id','test_series_id','test_id','total_attempt_number','total_exam_percentage'];
}
