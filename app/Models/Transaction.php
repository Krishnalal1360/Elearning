<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;
class Transaction extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'transactions';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'student_id', 'category_id', 'paid_type', 'paid_amount', 'transaction_id', 'paid_date', 'expiry_date', 'product_type', 'batch_id', 'test_series_id', 'is_validity', 'subscription_type', 'subscription_mode'
    ];
    /**
     * Get the student associated with the transaction.
     */
    public function getStudent()
    {
        return $this->belongsTo('App\Models\Student', 'student_id', 'id');
    }
     /**
     * Get the student associated with the batch api.
     */
    public function getStudentApi()
    {
        return $this->belongsTo('App\Models\Student', 'batch_id', 'id')->where('isactive',1);
    }
    /**
     * Get the category subject associated with the transaction.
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
     * Get the batch associated with the transaction.
     */
    public function getBatch()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id');
    }
    /**
     * Get the batch associated with the student api.
     */
    public function getBatchApi() 
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id')->where('is_active',1)->where('validity_status',1);
    }
     /**
     * Get the test series associated with the transaction.
     */
    public function getTestSeries()
    {
        return $this->belongsTo('App\Models\TestSeries', 'test_series_id', 'id')->select('test_series.*', 'test_series.created_at as start_date', 'test_series.validity as end_date');
    }
     /**
     * Get the batch associated with the student api.
     */
    public function getTestSeriesApi() 
    {
        return $this->belongsTo('App\Models\TestSeries', 'test_series_id', 'id')->where('is_active',1)->where('validity_status',1);
    }
}
