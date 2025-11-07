<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderShippingAddress extends Model
{
    protected $fillable = [
        'order_id',
        'address',
        'floor_door',
        'city',
        'postal_code',
        'autonomous_community',
        'country',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
