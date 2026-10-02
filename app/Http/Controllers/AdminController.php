<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Meal;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $monthlySales = Order::whereYear('created_at', Carbon::now()->year)
                             ->whereMonth('created_at', Carbon::now()->month)
                             ->sum('total_price');

        $yearlySales = Order::whereYear('created_at', Carbon::now()->year)
                            ->sum('total_price');

        $totalUsers = User::where('role', 'user')->count();

        $topMeals = OrderItem::select('meal_id', DB::raw('SUM(quantity) as total_qty'))
                             ->groupBy('meal_id')
                             ->orderByDesc('total_qty')
                             ->limit(5)
                             ->with('meal')
                             ->get();

                             
                            $meals = Meal::with('category')->latest()->get();
        return view('admin.dashboard', compact('monthlySales', 'yearlySales', 'totalUsers', 'topMeals' , 'meals'));
    }

    public function statistics()
{
    $categoriesCount = \App\Models\Category::count();
    $mealsCount = \App\Models\Meal::count();
    $ordersCount = \App\Models\Order::count();
    $totalRevenue = \App\Models\Order::sum('total_price'); 

    // جلب الوجبات الأكثر طلباً بناءً على التكرار في جدول order_items
    $topMeals = \App\Models\Meal::withCount(['orderItems as orders_count' => function($query) {
                    $query->select(\DB::raw('SUM(quantity)')); // لو فيه عمود للكمية، أو ممكن نعدها بـ count مباشرة
                }])
                ->orderBy('orders_count', 'desc')
                ->take(5)
                ->get();

    return view('admin.statistics', compact('categoriesCount', 'mealsCount', 'ordersCount', 'totalRevenue', 'topMeals'));
}


    public function orders()
    {
        $orders = Order::with(['user', 'items.meal'])->latest()->get();
        return view('admin.orders', compact('orders'));

        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'call_center' && auth()->user()->email !== 'al-shami1@gmail.com') {
        abort(403, 'عذراً، غير مصرح لك بالدخول لهذه الصفحة.');
    
    }
$search = $request->input('search');

    $orders = \App\Models\Order::with('user') // جلب بيانات المستخدم المرتبط بالطلب
        ->when($search, function ($query, $search) {
            return $query->where('id', 'LIKE', "%{$search}%")
                         ->orWhereHas('user', function ($q) use ($search) {
                             $q->where('name', 'LIKE', "%{$search}%"); // البحث في اسم العميل في جدول users
                         });
        })
        ->latest()
        ->paginate(10);

    return view('admin.orders', compact('orders', 'search'));
    }


    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'تم تحديث حالة الطلب بنجاح!');
    }

    public function updateDiscount(Request $request, $id)
    {
        $meal = Meal::findOrFail($id);
        $meal->update([
            'price'          => $request->price,
            'discount_price' => $request->discount_price,
            'is_on_sale'     => $request->has('is_on_sale'),
        ]);

        return redirect()->back()->with('success', 'تم تحديث الخصم بنجاح!');
    }

}