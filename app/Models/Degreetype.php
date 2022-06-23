<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Degreetype extends Model
{
    use HasFactory;
    protected $table = 'degree_types';
    protected $primaryKey = 'id';
    protected $fillable = [
        'degree_name','class_type_id','created_at','updated_at'
    ];
}
