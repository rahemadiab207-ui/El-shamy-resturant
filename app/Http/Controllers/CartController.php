<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $zones = \App\Models\DeliveryZone::all();
        return view('cart.index', compact('cart', 'zones'));
    }

   public function add(Request $request, $id)
{
    $meal = Meal::findOrFail($id);
    $cart = session()->get('cart', []);

    $price = $meal->price;
    $quantity = $request->input('quantity', 1);

    // إذا كانت الوجبة موجودة سابقاً في السلة نزيد الكمية
    if (isset($cart[$id])) {
        $cart[$id]['quantity'] += $quantity;
    } else {
        // إضافة وجبة جديدة للسلة بالسعر الأساسي فقط
        $cart[$id] = [
            "name" => $meal->name,
            "quantity" => $quantity,
            "price" => $price,          
            "image" => $meal->image
        ];
    }

    // حفظ السلة في الـ Session
    session()->put('cart', $cart);

    return redirect()->back()->with('success', 'تمت إضافة الوجبة إلى السلة بنجاح!');
}

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            session()->save();
        }

        return redirect()->back()->with('success', 'تم حذف الوجبة من السلة!');
    }

    public function addToCart(Request $request, $id)
{
    $meal = Meal::findOrFail($id);
    $price = $meal->price; // السعر الافتراضي لو مفيش أحجام
    $sizeName = '';
    $cartKey = $id;

    // لو اختار حجم معين من الجدول الجديد
    if ($request->has('meal_size_id')) {
        $mealSize = MealSize::findOrFail($request->meal_size_id);
        $price = $mealSize->price;
        $sizeName = $mealSize->size_name;
        $cartKey = $id . '_' . $mealSize->id; // مفتاح فريد عشان لو طلب نفس الوجبة بحجمين مختلفين
    }

    $cart = session()->get('cart', []);

    if(isset($cart[$cartKey])) {
        $cart[$cartKey]['quantity']++;
    } else {
        $cart[$cartKey] = [
            "name" => $meal->name . ($sizeName ? ' (' . $sizeName . ')' : ''),
            "quantity" => 1,
            "price" => $price,
            "size" => $sizeName,
            "image" => $meal->image ?? ''
        ];
    }

    session()->put('cart', $cart);
    return redirect()->back()->with('success', 'تم إضافة الوجبة للسلة بنجاح!');
}
}