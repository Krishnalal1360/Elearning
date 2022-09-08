<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class TestSeriesSubject extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'test_series_subjects';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'test_series_id', 'all_subject_id', 'all_subject_name'
    ];
    /**
     * Get the test series associated with the test series subject.
     */
    public function getTestSeries()
    {
        return $this->belongsTo('App\Models\TestSeries', 'category_id', 'id');
    }
    /**
     * Get the all subjects associated with the test series subject.
     */
    public function getAllSubject()
    {
        return $this->belongsTo('App\Models\AllSubject', 'all_subject_id', 'id');
    }
    /**
     * Get the test associated with the test series subject.
     */
    public function getTest()
    {
        return $this->hasMany('App\Models\Test', 'test_series_subject_id', 'id');
    }
}
