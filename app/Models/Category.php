<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'code',
        'name',
        'slug',
        'description',
        'image_url',
        'display_order',
        'status',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
