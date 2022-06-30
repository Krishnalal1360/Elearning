<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeType extends Model
{
    use HasFactory;
     protected $table = 'trade_types';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'trade_name', 'class_type_id', 'degree_type_id'
    ];
    /**
     * Get the class type associated with the trade type.
     */
    public function classType()
    {
        return $this->belongsTo('App\Models\ClassType', 'class_type_id', 'id');
    }
    /**
     * Get the degree type associated with the trade type.
     */
    public function degreeTypes()
    {
        return $this->belongsTo('App\Models\DegreeType', 'degree_type_id', 'id');
    }
    /**
     * Get the student associated with the trade type.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'id', 'trade_type_id');
    }
}
