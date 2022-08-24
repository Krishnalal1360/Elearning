<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use URL;


class Batch extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'batchs';
   // public $appends = ['batch_image'];
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'batch_name', 'batch_desc', 'cat_id', 'batch_image', 'start_date', 'end_date', 'batch_price', 'batch_discount_price', 'paid_type', 'is_active', 'validity_status'
    ];
    /**
     * Get the classes associated with the batch.
     */
    public function getClasses()
    {
        return $this->hasMany('App\Models\Classs', 'batch_id', 'id');
    }
    /**
     * Get the classes associated with the batch api.
     */
    public function getClassesApi()
    {
        return $this->hasMany('App\Models\Classs', 'batch_id', 'id')->where('is_active', 1);
    }
    /**
     * Get the category associated with the batch.
     */
    public function getCategory()
    {
        return $this->belongsTo('App\Models\Category', 'cat_id', 'id');
    }
    /**
     * Get the category associated with the batch api.
     */
    public function getCategoryApi()
    {
        return $this->belongsTo('App\Models\Category', 'cat_id', 'id')->where('is_active', 1);
    }
    /**
     * Get the student associated with the batch.
     */
    public function getStudent()
    {
        return $this->hasMany('App\Models\Student', 'batch_id', 'id');
    }
    /**
     * Get the student associated with the batch api.
     */
    public function getStudentApi()
    {
        return $this->hasMany('App\Models\Student', 'batch_id', 'id')->where('isactive', 1);
    }
    /**
     * Get the subject associated with the batch.
     */
    public function getSubject()
    {
        return $this->hasMany('App\Models\Subject', 'batch_id', 'id');
    }
    /**
     * Get the subject associated with the batch api.
     */
    public function getSubjectApi()
    {
        return $this->hasMany('App\Models\Subject', 'batch_id', 'id')->where('is_active', 1);
    }
     /**
     * Use Accessor for image with url .
     */
    public function getBatchPictureAttribute($value)
    {
        $attributes = $this->getAttributes();
       // dd($attributes);//batch_iamge
        if($attributes['batch_iamge']){
            $url = \URL::to('/');
            return $url . '/admin/images/batch/' . $attributes['batch_iamge'];
        }else{
            return '';
        }
       
    }
    /**
     * Get the transaction associated with the batch.
     */
    public function getTransaction()
    {
        return $this->hasMany('App\Models\Transaction', 'batch_id', 'id');
    }
    /**
     * Get the transaction paid associated with the batch list api.
     */
    public function getTransactionPaidApi()
    {
        return $this->hasMany('App\Models\Transaction', 'batch_id', 'id')->where('paid_type', 1)->where('is_validity', 1);
    }
}
