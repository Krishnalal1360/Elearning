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
        'uname', 'first_name', 'last_name', 'full_name', 'email', 'email_verified_at', 'email_verified', 'mobile', 'mobile_verified', 'password', 'status', 'educational_board', 'college_name', 'category_id', 'batch_id', 'class_type_id', 'degree_type_id', 'trade_type_id', 'isactive', 'last_login'
    ];

    public function getCategory() {
        return $this->belongsTo('App\Models\Category','category_id','id');
    }

    public function getStandard() {
        return $this->belongsTo('App\Models\ClassType','class_type_id','id');
    }
    public function getBatch() {
        return $this->belongsTo('App\Models\Batch','batch_id','id');
    }
    public function getDegree() {
        return $this->belongsTo('App\Models\DegreeType','degree_type_id','id');
    }
    public function getTrade() {
        return $this->belongsTo('App\Models\TradeType','trade_type_id','id');
    }
   
    public function AauthAcessToken(){
        return $this->hasMany(OauthAccessToken::class,'user_id','id');
    }
}
