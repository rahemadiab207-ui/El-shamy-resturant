<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
    'order_id',
    'meal_id',
    'name',      // <-- مهم جداً عشان اسم الوجبة يظهر في الجدول
    'quantity',
    'price',
];

    public function meal()
{
    return $this->belongsTo(Meal::class, 'meal_id');
}

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}