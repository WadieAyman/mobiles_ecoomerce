<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'subtotal',
        'tax_amount',
        'shipping_cost',
        'discount_amount',
        'total_amount',
        'payment_gateway',
        'payment_id',
        'payment_status',
        'status',
        'payment_response',
    ];

    protected $casts = [
        'payment_response' => 'array',
    ];

    // إنشـاء رقم طلب فريد تلقائياً
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . strtoupper(uniqid());
            }
        });
    }

    // العلاقات
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
