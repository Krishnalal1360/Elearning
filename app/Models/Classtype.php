<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classtype extends Model
{
    use HasFactory;
    protected $table = 'class_types';
    protected $primaryKey = 'id';
    protected $fillable = [
        'class_name','created_at','updated_at'
    ];
}
