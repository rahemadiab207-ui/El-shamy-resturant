<?php

namespace App\Http\Controllers;
use App\Models\DeliveryZone;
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


    public function orders(\Illuminate\Http\Request $request)
{
    // التأكد من صلاحيات الأدمن (إذا كنتِ محتاجاها)
    if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'call_center') {
        abort(403, 'عذراً، غير مصرح لك دخول هذه الصفحة.');
    }

    $search = $request->input('search');

    $orders = \App\Models\Order::with(['user', 'items.meal'])
        ->when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('user', function ($subQuery) use ($search) {
                      $subQuery->where('name', 'LIKE', "%{$search}%");
                  });
            });
        })
        ->latest()
        ->paginate(10);

    $orderCount = Order::count();

    return view('admin.orders', compact('orders', 'orderCount', 'search'));
}

    public function checkNewOrders()
{
    $count = Order::count();
    return response()->json(['count' => $count]);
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

public function printInvoice($id)
{
    $order = \App\Models\Order::with(['user', 'items.meal'])->findOrFail($id);
    return view('admin.invoice', compact('order'));
}

public function deliveryZonesIndex()
    {
        $zones = \App\Models\DeliveryZone::all();
        return view('admin.delivery_zones.index', compact('zones'));
    }

    public function deliveryZonesCreate()
    {
        return view('admin.delivery_zones.create');
    }

    public function deliveryZonesStore(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:city,factories',
            'motorcycle_price' => 'required|numeric|min:0',
            'taxi_price' => 'nullable|numeric|min:0',
        ]);

        \App\Models\DeliveryZone::create($request->all());

        return redirect()->route('admin.delivery_zones.index')->with('success', 'تم إضافة منطقة التوصيل بنجاح!');
    }

    public function deliveryZonesEdit($id)
    {
        $zone = \App\Models\DeliveryZone::findOrFail($id);
        return view('admin.delivery_zones.edit', compact('zone'));
    }

    public function deliveryZonesUpdate(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:city,factories',
            'motorcycle_price' => 'required|numeric|min:0',
            'taxi_price' => 'nullable|numeric|min:0',
        ]);

        $zone = \App\Models\DeliveryZone::findOrFail($id);
        $zone->update($request->all());

        return redirect()->route('admin.delivery_zones.index')->with('success', 'تم تعديل منطقة التوصيل بنجاح!');
    }

    public function deliveryZonesDestroy($id)
    {
        $zone = \App\Models\DeliveryZone::findOrFail($id);
        $zone->delete();

        return redirect()->route('admin.delivery_zones.index')->with('success', 'تم حذف المنطقة بنجاح!');
    }
    public function manageZones()
{
    $zones = \App\Models\DeliveryZone::all();
    return view('admin.delivery_zones.index', compact('zones'));
}
}