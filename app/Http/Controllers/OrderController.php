<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. دالة عرض صفحة البروفايل والطلبات السابقة
    public function profile()
{
    $user = Auth::user();

    // لو اليوزر مش مسجل دخول، نوديه لصفحة تسجيل الدخول بدل ما يضرب خطأ
    if (!$user) {
        return redirect()->route('login');
    }

    $currentOrder = Order::with('items')->where('user_id', $user->id)
                        ->where('status', 'Pending')
                        ->latest()
                        ->first();

    $pastOrders = Order::with('items')->where('user_id', $user->id)
                      ->latest()
                      ->get();

    return view('profile.AllInfo', compact('user', 'currentOrder', 'pastOrders'));
}

    // 2. دالة إتمام الطلب (Checkout) - الكود بتاعك الأصلي
    // دالة إتمام الطلب (مع دمج حسابات التوصيل والمنطقة والإجمالي بدقة)
    public function checkout(Request $request)
    {
        // 1. التأكد إن السلة مش فاضية
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'السلة فارغة!');
        }

        // 2. التحقق من اختيار منطقة التوصيل ووسيلة النقل من الـ Form
        $request->validate([
            'delivery_zone_id' => 'required|exists:delivery_zones,id',
            'vehicle_type'     => 'required|in:motorcycle,taxi',
            'address_type'     => 'required|in:default,new',
            'custom_address'   => 'nullable|required_if:address_type,new|string',
        ]);

        // 3. حساب السعر الإجمالي للوجبات في السلة (Subtotal)
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // 4. جلب منطقة التوصيل المختارة وحساب سعر التوصيل بناءً على وسيلة النقل
        $zone = \App\Models\DeliveryZone::findOrFail($request->delivery_zone_id);

        if ($request->vehicle_type === 'taxi') {
            $deliveryFee = $zone->taxi_price ?? $zone->motorcycle_price;
        } else {
            $deliveryFee = $zone->motorcycle_price;
        }

        // 5. حساب الإجمالي الكلي (مجموع الوجبات + سعر التوصيل)
        $totalPrice = $subtotal + $deliveryFee;

        // 6. تحديد العنوان بناءً على اختيار العميل (الجديد أو الأساسي)
        $finalAddress = "";
        if ($request->address_type === 'new' && !empty($request->custom_address)) {
            $finalAddress = $request->custom_address;
        } else {
            $finalAddress = Auth::user()->address; 
        }

        // 7. حفظ الطلب في جدول orders بالبيانات الكاملة للتوصيل والإجمالي
        $order = Order::create([
    'user_id'          => Auth::id(),
    'address'          => $finalAddress, // تأكدي إن المتغير ده بيتبعت هنا
    'delivery_zone_id' => $zone->id,          
    'vehicle_type'     => $request->vehicle_type, 
    'delivery_fee'     => $deliveryFee,      
    'subtotal'         => $subtotal,       
    'total_price'      => $totalPrice,      
    'total'            => $totalPrice,      
    'status'           => 'Pending',
]);
        // 8. حفظ تفاصيل الوجبات المرتبطة بهذا الطلب
        foreach ($cart as $mealId => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id'  => $mealId,
                'quantity' => $details['quantity'],
                'price'    => $details['price'],
            
            ]);
        }

        // 9. تفريغ السلة بعد إتمام الطلب بنجاح
        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)->with('success', 'تم تسجيل الطلب بنجاح!');
    }


    public function cancel($id)
{
    // 1. البحث عن الطلب المراد إلغاؤه والتأكد من وجوده
    $order = \App\Models\Order::findOrFail($id);

    // 2. التحقق مما إذا كان الطلب في حالة تسمح بالإلغاء (مثلاً Pending فقط)
    if ($order->status == 'Pending') {
        // حذف الطلب نهائياً من قاعدة البيانات (ليختفي من القائمة تماماً)
        $order->delete();

        // أو إذا كنتِ تفضلين تحديث حالته فقط بدلاً من الحذف الفعلي، يمكنك استخدام السطر التالي بدلاً من delete:
        // $order->update(['status' => 'Cancelled']);

        return redirect()->back()->with('success', 'تم إلغاء الطلب بنجاح.');
    }

    return redirect()->back()->with('error', 'عفواً، لا يمكن إلغاء هذا الطلب في حالته الحالية.');
}

public function show($id)
{
    $order = Order::with('items')->findOrFail($id);
    return view('orders.show', compact('order'));
}
}