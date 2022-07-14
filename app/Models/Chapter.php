<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory; 
    protected $table = 'chapters';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'subject_id', 'chapter_name'
    ];
    /**
     * Get the subject associated with the chapter.
     */
    public function getSubject()
    {
        return $this->belongsTo('App\Models\Subject', 'subject_id', 'id');
    }
     /**
     * Get the subject associated with the chapter api.
     */
    public function getSubjectApi()
    {
        return $this->belongsTo('App\Models\Subject', 'subject_id', 'id')->where('is_active',1);
    }
    /**
     * Get the class associated with the chapter.
     */
    public function getClass()
    {
        return $this->hasMany('App\Models\Classs', 'chapter_id', 'id');
    }
     /**
     * Get the class associated with the chapter api.
     */
    public function getClassApi()
    {
        return $this->hasMany('App\Models\Classs', 'chapter_id', 'id')->where('is_active',1);
    }
    /**
     * Get the study meterial associated with the chapter.
     */
    public function getStudyMeterial() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'chapter_id', 'id');
    }
     /**
     * Get the study meterial associated with the chapter api.
     */
    public function getStudyMeterialApi() 
    {
        return $this->hasMany('App\Models\StudyMetarial', 'chapter_id', 'id')->where('is_active',1);
    }
}
