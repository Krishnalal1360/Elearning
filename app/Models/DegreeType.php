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
    public function classType()
    {
        return $this->belongsTo('App\Models\ClassType');
    }
    public function tradeType()
    {
        return $this->hasMany('App\Models\TradeType');
    }
}
