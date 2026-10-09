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
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'السلة فارغة!');
        }

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id'     => Auth::id(),
            'total_price' => $totalPrice,
            'status'      => 'Pending',
        ]);

        foreach ($cart as $mealId => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id'  => $mealId,
                'quantity' => $details['quantity'],
                'price'    => $details['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('profile')->with('success', 'تم إرسال طلبك بنجاح للتحضير!');
    }

    // 3. دالة إعادة الطلب (Reorder)
   // 3. دالة إتمام الطلب وحفظه (store / checkout)
    public function store(Request $request)
    {
        // 1. التأكد إن السلة مش فاضية
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'السلة فارغة!');
        }

        // 2. حساب السعر الإجمالي للوجبات في السلة
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        // 3. تحديد العنوان بناءً على اختيار العميل (الجديد أو الأساسي)
        $finalAddress = "";
        if ($request->address_type === 'new' && !empty($request->custom_address)) {
            // لو اختار عنوان جديد، ناخد العنوان اللي كتبه
            $finalAddress = $request->custom_address;
        } else {
            // لو اختار العنوان الأساسي، ناخد عنوانه المسجل في جدول الـ users
            $finalAddress = Auth::user()->address; 
        }

        // 4. حفظ الطلب في جدول orders مع العنوان المختار
        $order = Order::create([
            'user_id'     => Auth::id(),
            'address'     => $finalAddress, 
            'total_price' => $totalPrice,
            'status'      => 'Pending',
        ]);

        // 5. حفظ تفاصيل الوجبات المرتبطة بهذا الطلب
        foreach ($cart as $mealId => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id'  => $mealId,
                'quantity' => $details['quantity'],
                'price'    => $details['price'],
            ]);
        }

        // 6. تفريغ السلة بعد إتمام الطلب بنجاح
        session()->forget('cart');

        // 7. التوجيه لصفحة البروفايل أو الصفحة الرئيسية مع رسالة النجاح
        return redirect()->route('profile')->with('success', 'تم تقديم طلبك بنجاح للتحضير!');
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
}