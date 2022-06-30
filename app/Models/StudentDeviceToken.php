<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class StudentDeviceToken extends Model
{
    use HasFactory;
    protected $table = 'studentdevicetokens';
    protected $primaryKey = 'id';
    protected $fillable = [
        'student_id','device_type','device_token','login_status','is_active','deleted_at'
    ];
    /**
     * Get the student associated with the student device token.
     */
    public function getStudentDeviceToken()
    {
        return $this->belongsTo('App\Models\Student', 'student_id', 'id');
    }
}
