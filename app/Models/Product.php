<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'short_description',
        'description',
        'price',
        'cost_price',
        'stock_quantity',
        'min_stock',
        'track_stock',
        'allow_backorder',
        'status',
        'weight',
        'dimensions',
        'material',
        'color',
        'finish',
        'origin',
        'warranty_years',
        'care_instructions',
        'meta_title',
        'meta_description',
        'keywords',
        'featured',
        'visible',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'track_stock' => 'boolean',
        'allow_backorder' => 'boolean',
        'featured' => 'boolean',
        'visible' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
