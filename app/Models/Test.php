<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Test extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'tests';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'test_series_id', 'test_series_subject_id', 'test_name', 'test_duration', 'no_of_questions'
    ];
    /**
     * Get the test series associated with the test.
     */
    public function getTestSeries()
    {
        return $this->belongsTo('App\Models\TestSeries', 'test_series_id', 'id');
    }
    /**
     * Get the test series subject associated with the test.
     */
    public function getTestSeriesSubject()
    {
        return $this->belongsTo('App\Models\TestSeriesSubject', 'test_series_subject_id', 'id');
    }
}
