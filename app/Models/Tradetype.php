<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tradetype extends Model
{
    use HasFactory;
    protected $table = 'trade_types';
    protected $primaryKey = 'id';
    protected $fillable = [
        'trade_name','class_type_id','degree_type_id','created_at','updated_at'
    ];
}
