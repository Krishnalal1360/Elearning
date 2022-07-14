<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory; 
    protected $table = 'subjects';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'batch_id', 'subject_name', 'subject_image', 'is_active'
    ];
    /**
     * Get the batch associated with the subject.
     */
    public function getBatch()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id');
    }
    /**
     * Get the batch associated with the subject api.
     */
    public function getBatchApi()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id')->where('is_active',1)->where('validity_status',1);
    }
    /**
     * Get the chapter associated with the subject.
     */
    public function getChapter()
    {
        return $this->hasMany('App\Models\Chapter', 'subject_id', 'id');
    }
    /**
     * Get the class associated with the subject.
     */
    public function getClass()
    {
        return $this->hasMany('App\Models\Classs', 'subject_id', 'id');
    }
     /**
     * Get the class associated with the subject api.
     */
    public function getClassApi()
    {
        return $this->hasMany('App\Models\Classs', 'subject_id', 'id')->where('is_active',1);
    }
    /**
     * Get the study meterial associated with the subject.
     */
    public function getStudyMeterial() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'subject_id', 'id');
    }
    /**
     * Get the study meterial associated with the subject api.
     */
    public function getStudyMeterialApi() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'subject_id', 'id')->where('is_active',1);
    }
}
