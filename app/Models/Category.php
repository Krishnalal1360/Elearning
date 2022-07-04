<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Category extends Model
{
    use HasFactory;
    use Notifiable;
    protected $table = 'categorys';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $fillable = [
        'name', 'is_active'
    ];
    /**
     * Get the batch associated with the category.
     */
    public function getBatch()
    {
        return $this->hasMany('App\Models\Batch', 'cat_id', 'id');
    }
    /**
     * Get the student associated with the category.
     */
    public function getStudent() 
    {
        return $this->hasMany('App\Models\Student', 'category_id', 'id');
    }
}
