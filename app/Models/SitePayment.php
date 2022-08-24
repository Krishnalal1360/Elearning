<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class SitePayment extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'site_payments';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'pmid', 'key','value'
    ];
}
