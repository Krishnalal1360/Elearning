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
        'trade_name'
    ];
    /**
     * Get the student associated with the trade type.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'trade_type_id', 'id');
    }
}
