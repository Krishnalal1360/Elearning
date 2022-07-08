<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Batch extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'batchs';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'batch_name', 'batch_desc', 'cat_id', 'batch_image', 'start_date', 'end_date', 'batch_price', 'batch_discount_price', 'paid_type', 'is_active', 'validity_status'
    ];
    /**
     * Get the category associated with the batch.
     */
    public function getCategory()
    {
        return $this->belongsTo('App\Models\Category', 'cat_id', 'id');
    }
    /**
     * Get the student associated with the batch.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'batch_id', 'id');
    }
    /**
     * Get the subject associated with the batch.
     */
    public function getSubject() 
    {
        return $this->hasMany('App\Models\Subject', 'batch_id', 'id');
    }
}
