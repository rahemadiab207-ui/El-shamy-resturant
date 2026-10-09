@extends('layout.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="fa-solid {{ isset($zone) ? 'fa-pen-to-square' : 'fa-plus' }} me-1"></i>
                    {{ isset($zone) ? 'تعديل منطقة التوصيل: ' . $zone->name : 'إضافة منطقة توصيل جديدة' }}
                </div>
                <div class="card-body">
                    <!-- لو فيه $zone يبقى بنعدل (Update)، لو مفيش يبقى بنضيف جديد (Store) -->
                    <form action="{{ isset($deliveryZone) ? route('admin.delivery_zones.update', $deliveryZone->id) : route('admin.delivery_zones.store') }}" method="POST">
                        @csrf
                        @if(isset($zone))
                            @method('PUT')
                        @endif

                        <!-- اسم المنطقة -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">اسم المنطقة</label>
                            <input type="text" name="name" class="form-control" value="{{ $zone->name ?? old('name') }}" placeholder="أدخل اسم المنطقة..." required>
                        </div>

                        <!-- تصنيف المنطقة -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">التصنيف</label>
                            <select name="type" class="form-select" required>
                                <option value="city" {{ (isset($zone) && $zone->type == 'city') ? 'selected' : '' }}>مناطق المدينة</option>
                                <option value="factories" {{ (isset($zone) && $zone->type == 'factories') ? 'selected' : '' }}>المصانع والمناطق الخارجية</option>
                            </select>
                        </div>

                        <!-- سعر الموتوسيكل -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">سعر التوصيل بالموتوسيكل (ج.م)</label>
                            <input type="number" name="motorcycle_price" class="form-control" step="0.5" value="{{ $zone->motorcycle_price ?? old('motorcycle_price') }}" placeholder="0.00" required>
                        </div>

                        <!-- سعر التاكسي -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">سعر التوصيل بالتاكسي (ج.م) - اختياري</label>
                            <input type="number" name="taxi_price" class="form-control" step="0.5" value="{{ $zone->taxi_price ?? old('taxi_price') }}" placeholder="0.00">
                        </div>

                        <!-- أزرار الحفظ والرجوع -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.delivery_zones.index') }}" class="btn btn-secondary px-4">إلغاء والرجوع</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                {{ isset($zone) ? 'تعديل وحفظ' : 'حفظ المنطقة' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection