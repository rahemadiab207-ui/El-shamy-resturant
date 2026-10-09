<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'motorcycle_price',
        'taxi_price',
    ];
    public function deliveryZone()
{
    return $this->belongsTo(DeliveryZone::class, 'delivery_zone_id');
}
}