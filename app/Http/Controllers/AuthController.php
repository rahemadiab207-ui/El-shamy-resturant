<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'nullable|string|email|unique:users',
        'password' => 'required|string|min:6',
        'phone1'   => 'required|string|max:20',
        'phone2'   => 'nullable|string|max:20',
        'address'  => 'required|string',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'phone1'   => $request->phone1,
        'phone2'   => $request->phone2,
        'address'  => $request->address,
        'role'     => 'user',
    ]);

    Auth::login($user);

    if ($user->email === 'al-shami1@gmail.com') {
        return redirect()->route('admin.dashboard')->with('success', 'أهلاً بك في لوحة تحكم الأدمن');
    }

    return redirect()->route('home')->with('success', 'تم إنشاء الحساب بنجاح!');
}

   public function login(Request $request)
{
    $loginInput = $request->input('login'); // القيمة اللي المستخدم دخلها (إيميل أو رقم هاتف)
    
    // 1. لو المدخل عبارة عن رقم (يعني عميل)
    if (is_numeric($loginInput) || !str_contains($loginInput, '@')) {
        // ابحث عن العميل برقم التليفون (تأكدي من اسم العمود عندك إذا كان phone أو phone1)
        $user = \App\Models\User::where('phone1', $loginInput)
                 ->orWhere('phone2', $loginInput)
                 ->first();

        if ($user) {
            Auth::login($user); // تسجيل دخول العميل تلقائياً
            return redirect()->route('home'); // توجيه العميل للصفحة الرئيسية
        }

        return back()->withErrors(['login' => 'رقم الهاتف غير مسجل لدينا.']);
    }

    // 2. لو المدخل إيميل (للأدمن أو الكول سنتر)
    $credentials = [
        'email' => $loginInput,
        'password' => $request->password // كلمة المرور مطلوبة هنا
    ];

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        $user = Auth::user();

        // 3. التوجيه الذكي حسب نوع المستخدم (الأدمن، الكول سنتر، أو مستخدم عادي دخل بإيميله)
        
        // أ. لو المستخدم أدمن (بناءً على إيميله أو الـ Role بتاعه)
        if ($user->email === 'al-shami1@gmail.com' || (isset($user->role) && $user->role === 'admin')) {
            return redirect()->route('admin.statistics');
        }
        
        // ب. لو المستخدم كول سنتر (بناءً على إيميله أو الـ Role بتاعه) -> تم توجيهه لصفحة الطلبات مباشرة
        if (str_contains($user->email, 'orders@gmail.com') || (isset($user->role) && $user->role === 'call_center')) {
        return redirect()->route('admin.orders'); 
    }

        // ج. لو مستخدم عادي دخل بالإيميل
       return redirect()->route('home');
    }

    return back()->withErrors(['login' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.']);
}
        
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function profile()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
        $todayOrdersCount = Order::whereDate('created_at', Carbon::today())->count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        $todaySales = Order::whereDate('created_at', Carbon::today())
                            ->where('status', 'completed')
                            ->sum('total_price'); // أو total حسب اسم العمود عندك

        return view('profile.admin', compact('user', 'todayOrdersCount', 'pendingOrdersCount', 'todaySales'));
    }
             $currentOrder = Order::where('user_id', $user->id)
                            ->whereIn('status', ['pending', 'preparing', 'delivering'])
                            ->latest()
                            ->first();

    // جلب الطلبات السابقة (المكتملة أو الملقاة)
    $pastOrders = Order::where('user_id', $user->id)
                       ->whereIn('status', ['completed', 'cancelled'])
                       ->latest()
                       ->get();

    // إرسال جميع المتغيرات التي تحتاجها الصفحة
    return view('profile.AllInfo', compact('user', 'currentOrder', 'pastOrders'));
    // للمستخدم العادي
    
$currentOrder = Order::where('user_id', $user->id)->latest()->first();
return view('profile.AllInfo', compact('user', 'currentOrder'));
    }}