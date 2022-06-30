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
    /**
     * Get the degree type associated with the class type.
     */
    public function degreeType()
    {
    	return $this->hasMany('App\Models\DegreeType', 'id', 'class_type_id');
    }
    /**
     * Get the trade type associated with the class type.
     */
    public function tradeType()
    {
    	return $this->hasMany('App\Models\TradeType', 'id', 'class_type_id');
    }
    /**
     * Get the student associated with the class type.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'id', 'class_type_id');
    }
}
