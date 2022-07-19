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
    	return $this->hasMany('App\Models\DegreeType', 'class_type_id', 'id');
    }
    /**
     * Get the trade type associated with the class type.
     */
    public function tradeType()
    {
    	return $this->hasMany('App\Models\TradeType', 'class_type_id', 'id');
    }
    /**
     * Get the student associated with the class type.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'class_type_id', 'id');
    }
     /**
     * Get the student associated with the batch api.
     */
    public function getStudentApi()
    {
        return $this->hasMany('App\Models\Student', 'batch_id', 'id')->where('isactive',1);
    }
}
