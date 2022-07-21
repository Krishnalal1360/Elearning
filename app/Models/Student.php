<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

class Student extends Authenticatable 
{
    use HasFactory;
    use Notifiable;
    use HasApiTokens;
    protected $table = 'students';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'uname','profile_pic', 'first_name', 'last_name', 'full_name', 'email', 'email_verified_at', 'email_verified', 'mobile', 'mobile_verified', 'password', 'status', 'educational_board', 'college_name', 'category_id', 'batch_id', 'class_type_id', 'degree_type_id', 'trade_type_id', 'isactive', 'last_login'
    ];
    /**
     * Get the category associated with the student.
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
     * Get the class type associated with the student.
     */
    public function getStandard() 
    {
        return $this->belongsTo('App\Models\ClassType', 'class_type_id', 'id');
    }
    /**
     * Get the batch associated with the student.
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
     * Get the degree type associated with the student.
     */
    public function getDegree() 
    {
        return $this->belongsTo('App\Models\DegreeType', 'degree_type_id', 'id');
    }
    /**
     * Get the trade type associated with the student.
     */
    public function getTrade() 
    {
        return $this->belongsTo('App\Models\TradeType', 'trade_type_id', 'id');
    }
    /**
     * Get the auth access token associated with the student.
     */
    public function AauthAcessToken()
    {
        return $this->hasMany(OauthAccessToken::class, 'id', 'user_id');
    }
    /**
     * Get the student device token associated with the student.
     */
    public function getStudentDeviceToken()
    {
        return $this->hasMany('App\Models\StudentDeviceToken', 'id', 'student_id');
    }
     /**
     * Use Accessor for image with url .
     */
    public function getProfilePictureAttribute()
    {
       
        if($this->attributes['profile_pic']){
            $url = \URL::to('/');
            return $url . '/student_pic/' . $this->attributes['profile_pic'];
        }else{
            return '';
        }
       
    }
    
}
