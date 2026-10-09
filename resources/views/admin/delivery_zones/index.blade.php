@extends('layout.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">إدارة وتعديل أسعار مناطق التوصيل</h2>
        <!-- زر الانتقال لصفحة إضافة منطقة جديدة -->
        <a href="{{ route('admin.delivery_zones.create') }}" class="btn btn-warning fw-bold">
            <i class="fa-solid fa-plus me-1"></i> إضافة منطقة جديدة
        </a>
    </div>
      

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th>اسم المنطقة</th>
                        <th>التصنيف</th>
                        <th>سعر الموتوسيكل (ج.م)</th>
                        <th>سعر التاكسي (ج.م)</th>
                        <th>إجراء الحفظ</th>
                    </tr>
                </thead>
                <tbody>
    @forelse($zones as $zone)
        <tr>
            <!-- فورم التعديل لكل صف -->
            <form action="{{ route('admin.delivery_zones.update', $zone->id) }}" method="POST" id="update-form-{{ $zone->id }}">
                @csrf
                @method('PUT')
                
                <td>
                    <input type="text" name="name" value="{{ $zone->name }}" class="form-control form-control-sm" required>
                </td>
                <td>
                    <select name="type" class="form-select form-select-sm">
                        <option value="city" {{ $zone->type == 'city' ? 'selected' : '' }}>مناطق المدينة</option>
                        <option value="factories" {{ $zone->type == 'factories' ? 'selected' : '' }}>المصانع والمناطق الخارجية</option>
                    </select>
                </td>
                <td>
                    <input type="number" step="0.5" name="motorcycle_price" value="{{ $zone->motorcycle_price }}" class="form-control form-control-sm" required>
                </td>
                <td>
                    <input type="number" step="0.5" name="taxi_price" value="{{ $zone->taxi_price }}" class="form-control form-control-sm">
                </td>
            </form>

            <!-- عمود الإجراءات (حفظ + حذف في نفس السطر جنب بعض) -->
            <td>
                <div class="d-flex align-items-center gap-2">
                    <!-- زرار الحفظ (بيبعت الفورم اللي فوق بتاع التعديل) -->
                    <button type="submit" form="update-form-{{ $zone->id }}" class="btn btn-sm btn-primary">حفظ</button>

                    <!-- زرار الحذف (فورم مستقل صغير خالص جوه اللينك) -->
                    <form action="{{ route('admin.delivery_zones.destroy', $zone->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center py-4 text-muted">لا توجد مناطق توصيل مضافة حتى الآن.</td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</div>
@endsection