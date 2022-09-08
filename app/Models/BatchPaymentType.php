<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchPaymentType extends Model
{
    use HasFactory;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'batch_id', 'site_payment_type_id', 'monthly', 'monthly_promotional_text', 'half_yearly', 'half_yearly_promotional_text', 'yearly', 'yearly_promotional_text'
    ];
    /**
     * Get the batch associated with the payment type.
     */
    public function getBatch()
    {
        return $this->belongsTo('App\Models\Batch', 'batch_id', 'id');
    }
    /**
     * Get the batch associated with the payment type.
     */
    public function getSitePaymentType()
    {
        return $this->belongsTo('App\Models\SitePaymentType', 'site_payment_type_id', 'id');
    }
}
