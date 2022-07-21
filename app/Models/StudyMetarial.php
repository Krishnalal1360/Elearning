<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMetarial extends Model
{
    use HasFactory; 
    protected $table = 'study_materials';
  //  public $appends = ['pdf_file'];
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'category_id','batch_id', 'subject_id', 'chapter_id', 'class_id', 'pdf_file', 'youtube_link', 'is_active'
    ];
    /**
     * Get the category associated with the study meterial.
     */
    public function getCategory()
    {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id');
    }
      /**
     * Get the category associated with the student api.
     */
    public function getCategoryApi() 
    {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id')->where('is_active',1);
    }
    /**
     * Get the batch associated with the study meterial.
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
     * Get the subject associated with the study meterial.
     */
    public function getSubject()
    {
        return $this->belongsTo('App\Models\Subject', 'subject_id', 'id');
    }
      /**
     * Get the subject associated with the batch api.
     */
    public function getSubjectApi()
    {
        return $this->hasMany('App\Models\Subject', 'batch_id', 'id')->where('is_active',1);
    }
    /**
     * Get the chapter associated with the study meterial.
     */
    public function getChapter()
    {
        return $this->belongsTo('App\Models\Chapter', 'chapter_id', 'id');
    }
    /**
     * Get the class associated with the study meterial.
     */
    public function getClass() 
    {
        return $this->belongsTo('App\Models\Classs', 'class_id', 'id');
    }
     /**
     * Get the class associated with the subject api.
     */
    public function getClassApi()
    {
        return $this->hasMany('App\Models\Classs', 'subject_id', 'id')->where('is_active',1);
    }   
      /**
     * Use Accessor for image with url .
     */
    public function getPdfLinkAttribute()
    {
       
        if($this->attributes['pdf_file']){
            $url = \URL::to('/');
            return $url . '/storage/studymaterials_pdf/' . $this->attributes['pdf_file'];
        }else{
            return '';
        }
       
    }
    
}
