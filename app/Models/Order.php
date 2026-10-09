<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
   protected $fillable = [
    'user_id',
    'address',          // <-- مهم جداً عشان العنوان ما يبقيش NULL
    'delivery_zone_id', // <-- عشان منطقة التوصيل تظهر صح
    'vehicle_type',
    'delivery_fee',
    'subtotal',
    'total_price',
    'total',
    'status',
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
public function deliveryZone()
{
    return $this->belongsTo(\App\Models\DeliveryZone::class, 'delivery_zone_id');
}
   

}

