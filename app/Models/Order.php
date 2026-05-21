<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'subtotal',
        'delivery_fee',
        'total_amount',
        'payment_status',
        'order_status',
    ];

    public function items()
{
    return $this->hasMany(OrderItem::class);
}

public function payment()
{
    return $this->hasOne(Payment::class);
}
}
