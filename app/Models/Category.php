<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Category extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'categorys';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'name', 'is_active', 'show_status'
    ];
    /**
     * Get the batch associated with the category.
     */
    public function getBatch()
    {
        return $this->hasMany('App\Models\Batch', 'cat_id', 'id');
    }
     /**
     * Get the batch associated with the category api.
     */
    public function getBatchApi()
    {
        return $this->hasMany('App\Models\Batch', 'cat_id', 'id')->where('is_active',1)->where('validity_status',1);
    }
     /**
     * Get the batch associated with the category api paid batch.
     */
    public function getBatchApiPaid()
    {
        return $this->hasMany('App\Models\Batch', 'cat_id', 'id')->where('is_active',1)->where('validity_status',1)->where('paid_type',1);
    }
      /**
     * Get the batch associated with the category api free batch.
     */
    public function getBatchApiFree()
    {
        return $this->hasMany('App\Models\Batch', 'cat_id', 'id')->where('is_active',1)->where('validity_status',1)->where('paid_type',0);
    }
    /**
     * Get the student associated with the category.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'category_id', 'id');
    }
     /**
     * Get the student associated with the batch api.
     */
    public function getStudentApi()
    {
        return $this->hasMany('App\Models\Student', 'batch_id', 'id')->where('isactive',1);
    }
}
