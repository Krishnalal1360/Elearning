<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitePaymentType extends Model
{
    use HasFactory;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'name', 'slug'
    ];
    /**
     * Get the payment type associated with the site payment.
     */
    public function getPaymentType()
    {
        return $this->hasMany('App\Models\BatchPaymentType', 'site_payment_type_id', 'id');
    }
}
