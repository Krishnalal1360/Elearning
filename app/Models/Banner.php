<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use URL;
class Banner extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'banners';
   // public $appends = ['banner_image'];
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'banner_image', 'banner_sequence','is_active'
    ];
    /**
     * Use Accessor for image with url .
     */
    public function getBannerPictureAttribute($value)
    {
        if($this->attributes['banner_image']){
            $url = \URL::to('/');
            //return $url . '/storage/banner_image/' . $this->attributes['banner_image'];
           return $url . '/admin/images/banner_image/' . $this->attributes['banner_image'];
        }else{
            return '';
        }
    
    }
}
