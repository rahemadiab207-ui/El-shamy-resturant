<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    protected $fillable = [
        'category_id', 'name', 'description', 'price', 'discount_price', 'is_on_sale', 'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'meal_id'); // أو الـ relation المناسبة مع جدول الـ order_items
}

    public function getActivePriceAttribute()
    {
        return ($this->is_on_sale && $this->discount_price) ? $this->discount_price : $this->price;
    }

    public function sizes()
{
    return $this->hasMany(MealSize::class);
}
public function getDisplayPriceAttribute()
{
    if ($this->sizes()->exists()) {
        $min = $this->sizes()->min('price');
        $max = $this->sizes()->max('price');
        return $min == $max ? "$min ج.م" : "من $min إلى $max ج.م";
    }
    return $this->price . " ج.م";
}
}