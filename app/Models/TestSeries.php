<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class TestSeries extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'test_series';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'category_id', 'test_series_name', 'test_series_image', 'test_series_description', 'start_date' ,'validity', 'is_active', 'paid_type', 'test_series_price', 'test_series_discount_price', 'no_of_test', 'max_test_attempt', 'validity_status', 'is_publish'
    ];
    /**
     * Get the category associated with the test series.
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
     * Get the test series subject associated with the test series.
     */
    public function getTestSeriesSubject()
    {
        return $this->hasMany('App\Models\TestSeriesSubject', 'test_series_id', 'id');
    }
    /**
     * Get the test associated with the test series.
     */
    public function getTest()
    {
        return $this->hasMany('App\Models\Test', 'test_series_id', 'id');
    }
     /**
     * Use Accessor for image with url .
     */
    public function getTestSeriesImageUrlAttribute($value)
    {
        $attributes = $this->getAttributes();
        if($attributes['test_series_image']){
            $url = \URL::to('/');
            return $url . '/admin/images/test_series/' . $attributes['test_series_image'];
        }else{
            return '';
        }
    }
}