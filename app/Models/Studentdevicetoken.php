<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Studentdevicetoken extends Model
{
    use HasFactory;
   
    protected $table = 'studentdevicetokens';
    protected $primaryKey = 'id';
    protected $fillable = [
        'student_id','device_type','device_token','login_status','is_active','deleted_at'
    ];
}
