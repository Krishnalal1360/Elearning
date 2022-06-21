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
        'batch_name', 'batch_desc', 'cat_id', 'batch_iamge', 'start_date', 'end_date', 'batch_price', 'is_active'
    ];
}
