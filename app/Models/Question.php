<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Question extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'questions';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'test_series_id', 'test_id', 'questions', 'ckeditor_image'
    ];
    /**
     * Get the answer associated with the question.
     */
    public function getAnswer()
    {
        return $this->hasOne('App\Models\Answer', 'question_id', 'id');
    }
    /**
     * Get the test associated with the question.
     */
    public function getTest()
    {
        return $this->belongsTo('App\Models\Test', 'test_id', 'id');
    }
    /**
     * Get the test series associated with the question.
     */
    public function getTestSeries()
    {
        return $this->hasOne('App\Models\TestSeries', 'test_series_id', 'id');
    }
}
