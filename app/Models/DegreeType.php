<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DegreeType extends Model
{
    use HasFactory;       
    protected $table = 'degree_types';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'degree_name', 'class_type_id'
    ];
    /**
     * Get the class type associated with the degree type.
     */
    public function classType()
    {
        return $this->belongsTo('App\Models\ClassType', 'class_type_id', 'id');
    }
    /**
     * Get the class type associated with the degree type api.
     */
    public function classTypeApi()
    {
        return $this->belongsTo('App\Models\ClassType', 'class_type_id', 'id')->where('is_active',1);
    }
    /**
     * Get the trade type associated with the degree type.
     */
    public function tradeType()
    {
        return $this->hasMany('App\Models\TradeType', 'degree_type_id', 'id');
    }
    /**
     * Get the student associated with the degree type.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'degree_type_id', 'id');
    }
}
