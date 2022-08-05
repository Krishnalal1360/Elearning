<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
	use Notifiable;
    protected $table = 'notifications';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
       'user_id', 'message', 'product_type_id','product_type','type', 'read_status', 'read_time', 'read_on', 'notify_count_status'
    ];
    /**
     * Get the student associated with the notification.
     */
    public function getStudent()
    {
        return $this->belongsTo('App\Models\Student', 'user_id', 'id');
    }
}
