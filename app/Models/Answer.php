<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Answer extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'answers';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'test_series_id', 'test_id', 'question_id', 'option1', 'option2', 'option3', 'option4', 'answer'
    ];
    /**
     * Get the question associated with the answer.
     */
    public function getQuestion()
    {
        return $this->belongsTo('App\Models\Question', 'question_id', 'id');
    }
    /**
     * Get the test associated with the answer.
     */
    public function getTest()
    {
        return $this->belongsTo('App\Models\Test', 'test_id', 'id');
    }
    /**
     * Get the test series associated with the answer.
     */
    public function getTestSeries()
    {
        return $this->belongsTo('App\Models\TestSeries', 'test_series_id', 'id');
    }
}
