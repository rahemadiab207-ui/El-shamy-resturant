<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Admin\DeliveryZoneController;

Route::get('/admin/orders/{id}/invoice', [AdminController::class, 'printInvoice'])->name('admin.orders.invoice');
Route::get('/admin/check-new-orders', [AdminController::class, 'checkNewOrders'])->name('admin.check.orders');
// الصفحات العامة المتاحة للجميع
Route::get('/', [MealController::class, 'index'])->name('home');
Route::get('/category/{slug}', [CategoryController::class, 'show'])->name('category.show');
Route::get('/live-search', [SearchController::class, 'liveSearch'])->name('live.search');

// مسارات السلة
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

// مسارات تسجيل الدخول والتسجيل
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// مسارات المستخدمين المسجلين
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout'); 
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout'); 
    Route::get('/category/{slug}', [MenuController::class, 'Category'])->name('category.show');
    Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
    Route::post('/order/reorder/{id}', [OrderController::class, 'reorder'])->name('order.reorder');
});

// مسارات الأدمن الصافية (خاصة بالأدمن وحده: إحصائيات وإضافة الوجبات)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    
    // إدارة الوجبات
    Route::get('/meals/create', [MealController::class, 'create'])->name('admin.meals.create');
    Route::post('/meals/store', [MealController::class, 'store'])->name('admin.meals.store');
    Route::get('/meals/{id}/delete', [MealController::class, 'delete'])->name('admin.meals.delete');
    Route::delete('/meals/{id}', [MealController::class, 'destroy'])->name('admin.meals.destroy');
    Route::post('/meals/discount/{id}', [AdminController::class, 'updateDiscount'])->name('admin.meals.discount');
    // 1. عرض الجدول
Route::get('/admin/delivery_zones', [AdminController::class, 'deliveryZonesIndex'])->name('admin.delivery_zones.index');

// 2. فتح صفحة الإضافة
Route::get('/admin/delivery_zones/create', [AdminController::class, 'DeliveryZonesCreate'])->name('admin.delivery_zones.create');

// 3. حفظ بيانات الإضافة
Route::post('/admin/delivery_zones', [AdminController::class, 'DeliveryZonesStore'])->name('admin.delivery_zones.store');

// 4. فتح صفحة التعديل
Route::get('/admin/delivery_zones/{id}/edit', [AdminController::class, 'DeliveryZonesEdit'])->name('admin.delivery_zones.edit');

// 5. حفظ التعديل
Route::put('/admin/delivery_zones/{id}', [AdminController::class, 'DeliveryZonesUpdate'])->name('admin.delivery_zones.update');

// 6. الحذف
Route::delete('/admin/delivery_zones/{id}', [AdminController::class, 'DeliveryZonesDestroy'])->name('admin.delivery_zones.destroy');

});

// مسارات الطلبات (متاحة للأدمن وموظف الكول سنتر معاً)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/update-status/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
});

// عناصر الطلبات
Route::post('/orders/{order}/items', [OrderItemController::class, 'store'])->name('order-items.store');
Route::put('/order-items/{orderItem}', [OrderItemController::class, 'update'])->name('order-items.update');
Route::delete('/order-items/{orderItem}', [OrderItemController::class, 'destroy'])->name('order-items.destroy');
Route::delete('/order/cancel/{id}', [OrderController::class, 'cancel'])->name('order.cancel');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/meal/{id}', [MenuController::class, 'show'])->name('meal.show');
Route::get('/profile', [OrderController::class, 'profile'])->name('profile');
Route::post('/order/reorder/{id}', [OrderController::class, 'reorder'])->name('order.reorder');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // إدارة وتعديل أسعار المناطق للأدمن
    Route::get('/delivery_zones', [AdminController::class, 'manageZones'])->name('zones.index');
    Route::put('/delivery_zones/{id}', [AdminController::class, 'updateZonePrice'])->name('zones.update');

    // إنشاء وحفظ الطلبات مع الدليفري
    Route::get('/orders/create', [AdminController::class, 'createOrderForm'])->name('orders.create');
    Route::post('/orders/store', [AdminController::class, 'storeOrder'])->name('orders.store');
});

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show'); // مسار عرض تفاصيل الطلب وحالته



