@extends('layout.app')

@section('content')
<div class="container py-4">
    <!-- عنوان الصفحة -->
    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold text-dark m-0">
            <i class="fa-solid fa-chart-pie text-warning me-2"></i> لوحة الإحصائيات والتقارير المتقدمة
        </h2>
    </div>

    <!-- كروت الإحصائيات السريعة -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-center p-4 bg-white h-100">
                <i class="fa-solid fa-list fa-3x text-warning mb-3"></i>
                <h5 class="fw-bold text-muted">إجمالي الأقسام</h5>
                <h3 class="fw-bold text-dark">{{ $categoriesCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-center p-4 bg-white h-100">
                <i class="fa-solid fa-utensils fa-3x text-warning mb-3"></i>
                <h5 class="fw-bold text-muted">إجمالي الوجبات</h5>
                <h3 class="fw-bold text-dark">{{ $mealsCount ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 text-center p-4 bg-white h-100">
                <i class="fa-solid fa-bag-shopping fa-3x text-warning mb-3"></i>
                <h5 class="fw-bold text-muted">إجمالي الطلبات</h5>
                <h3 class="fw-bold text-dark">{{ $ordersCount ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- قسم الوجبات الأكثر طلباً والمبيعات -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-3 p-4 bg-white">
                <h4 class="fw-bold text-dark mb-3">
                    <i class="fa-solid fa-fire text-danger me-2"></i> الوجبات الأكثر طلباً هذا الأسبوع
                </h4>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>اسم الوجبة</th>
                                <th>القسم</th>
                                <th>عدد الطلبات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topMeals ?? [] as $meal)
                                <tr>
                                    <td>{{ $meal->name }}</td>
                                    <td>{{ $meal->category->name ?? 'عام' }}</td>
                                    <td><span class="badge bg-success">{{ $meal->orders_count ?? 0 }} طلب</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">لا توجد طلبات مسجلة حتى الآن</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 p-4 bg-white text-center h-100">
                <h4 class="fw-bold text-dark mb-3">
                    <i class="fa-solid fa-wallet text-success me-2"></i> إجمالي الإيرادات / الأرباح
                </h4>
                <div class="py-4">
                    <h2 class="fw-bold text-success">{{ number_format($totalRevenue ?? 0, 2) }} ج.م</h2>
                    <p class="text-muted small">حسب الطلبات المسجلة في النظام</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection