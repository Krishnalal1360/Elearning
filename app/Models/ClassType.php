<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassType extends Model
{
    use HasFactory; 
    protected $table = 'class_types';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'class_name'
    ];
    public function degreeType()
    {
    	return $this->hasMany('App\Models\DegreeType');
    }
    public function tradeType()
    {
    	return $this->hasMany('App\Models\TradeType');
    }
}
