<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpCenter extends Model
{
    use HasFactory;
    const CREATED_AT='created_at';
    const UPDATED_AT='updated_at';
    protected $fillable=[
        'name','email','mobile','subject','message','to_email','from_email','mail_send_status'
    ];
}
