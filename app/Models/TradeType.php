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
    public function classType()
    {
        return $this->belongsTo('App\Models\ClassType');
    }
    public function degreeTypes()
    {
        return $this->belongsTo('App\Models\DegreeType');
    }
}
