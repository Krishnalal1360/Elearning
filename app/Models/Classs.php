<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classs extends Model
{
    use HasFactory; 
    protected $table = 'classes';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'batch_id', 'subject_id', 'chapter_id', 'class_name', 'class_date_time', 'class_link', 'is_active'
    ];
    /**
     * Get the batch associated with the class.
     */
    public function getBatch()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id');
    }
    /**
     * Get the batch associated with the class api.
     */
    public function getBatchApi()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id')->where('is_active',1)->where('validity_status',1);
    }
    /**
     * Get the subject associated with the class.
     */
    public function getSubject()
    {
        return $this->belongsTo('App\Models\Subject', 'subject_id', 'id');
    }
     /**
     * Get the subject associated with the class api.
     */
    public function getSubjectApi()
    {
        return $this->belongsTo('App\Models\Subject', 'subject_id', 'id')->where('is_active',1);
    }
    /**
     * Get the chapter associated with the class.
     */
    public function getChapter()
    {
        return $this->belongsTo('App\Models\Chapter', 'chapter_id', 'id');
    }
    /**
     * Get the study meterial associated with the class.
     */
    public function getStudyMeterial() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'class_id', 'id');
    }
     /**
     * Get the study meterial associated with the class api.
     */
    public function getStudyMeterialApi() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'class_id', 'id')->where('is_active',1);
    }
}
