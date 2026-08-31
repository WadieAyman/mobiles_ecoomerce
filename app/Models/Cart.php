<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    //
    protected $fillable = ['user_id', 'session_id', 'status'];

    // العلاقات
    public function items()
    {
        return $table = $this->hasMany(CartItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // حساب إجمالي السلة
    public function getTotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    // حساب إجمالي عدد القطع
    public function getTotalQuantityAttribute()
    {
        return $this->items->sum('quantity');
    }
}
