@extends('layout.app')

@section('content')

<div class="container py-4">

    <div class="text-center mb-4">
        <h2 class="fw-bold text-warning"><i class="fa-solid fa-cart-shopping me-2"></i>سلة الشراء</h2>
        <p class="text-muted">مراجعة الوجبات المختارة قبل تأكيد الطلب</p>
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <!-- جدول الوجبات وزرار الحذف المستقل بذاته -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="table-dark">
                                    <tr>
                                        <th>الوجبة</th>
                                        <th>السعر</th>
                                        <th>الكمية</th>
                                        <th>الإجمالي</th>
                                        <th>إجراء</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach(session('cart') as $id => $details)
                                        @php
                                            $total += $details['price'] * $details['quantity'];
                                        @endphp
                                        <tr>
                                            <td class="fw-bold" style="color:black !important; font-size: 1.2rem;">{{ $details['name'] }}</td>
                                            <td>
                                                <span>{{ $details['price'] }} ج.م</span>
                                            </td>
                                            <td>{{ $details['quantity'] }}</td>
                                            <td class="fw-bold text-black">{{ $details['price'] * $details['quantity'] }} ج.م</td>
                                            <td>
                                                <!-- فورم الحذف مستقلة تماماً ومش داخلة في فورم التشيك أوت -->
                                                <form action="{{ route('cart.remove', $id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذه الوجبة؟')">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- بداية فورم إتمام الطلب (Checkout) الخاصة باختيار التوصيل والعنوان وزر التأكيد -->
        <form action="{{ route('checkout') }}" method="POST" class="mt-4">
            @csrf

            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- وسيلة ومنطقة التوصيل -->
                    <div class="card p-3 my-3 border-0 shadow-sm">
                        <h5 class="fw-bold mb-3" style="color: #8B4513 !important;">وسيلة ومنطقة التوصيل</h5>

                        <!-- اختيار وسيلة التوصيل -->
                        <div class="form-group mb-3">
                            <label class="font-weight-bold mb-2">اختر وسيلة التوصيل:</label>
                            <div>
                                <label class="me-4">
                                    <input type="radio" name="vehicle_type" value="motorcycle" checked> 🛵 موتوسيكل
                                </label>
                                <label>
                                    <input type="radio" name="vehicle_type" value="taxi"> 🚕 تاكسي
                                </label>
                            </div>
                        </div>

                        <!-- اختيار منطقة التوصيل -->
                        <div class="form-group mb-3">
                            <label for="delivery_zone_id" class="font-weight-bold mb-2">اختر منطقة التوصيل:</label>
                            <select name="delivery_zone_id" id="delivery_zone_id" class="form-control" required>
                                <option value="">-- اختر المنطقة --</option>

                                <!-- مناطق المدينة -->
                                <optgroup label="🏠 مناطق المدينة">
                                    @foreach($zones->where('type', 'city') as $zone)
                                        <option value="{{ $zone->id }}">
                                            {{ $zone->name }} — (موتوسيكل: {{ $zone->motorcycle_price }} ج.م)
                                        </option>
                                    @endforeach
                                </optgroup>

                                <!-- منطقة المصانع والجهات الخارجية -->
                                <optgroup label="🏭 منطقة المصانع والجهات الخارجية">
                                    @foreach($zones->where('type', 'factories') as $zone)
                                        <option value="{{ $zone->id }}">
                                            {{ $zone->name }} 
                                            @if($zone->taxi_price)
                                                (موتوسيكل: {{ $zone->motorcycle_price }} / تاكسي: {{ $zone->taxi_price }} ج.م)
                                            @else
                                                (موتوسيكل: {{ $zone->motorcycle_price }} ج.م)
                                            @endif
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <!-- عنوان التوصيل -->
                    <div class="card p-3 mb-3 border-0 shadow-sm">
                        <h5 class="fw-bold mb-3" style="color: #8B4513 !important;">عنوان التوصيل</h5>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="address_type" id="defaultAddress" value="default" checked onclick="toggleNewAddress(false)">
                            <label class="form-check-label" for="defaultAddress">
                                التوصيل على عنواني الأساسي: <strong>{{ auth()->user()->address ?? 'لم تقم بتسجيل عنوان أساسي' }}</strong>
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="address_type" id="newAddress" value="new" onclick="toggleNewAddress(true)">
                            <label class="form-check-label" for="newAddress">
                                التوصيل على عنوان آخر (جديد)
                            </label>
                        </div>

                        <div id="newAddressBox" style="display: none;" class="mt-2">
                            <label for="custom_address" class="form-label text-muted">اكتب العنوان الجديد بالتفصيل:</label>
                            <textarea name="custom_address" id="custom_address" class="form-control" placeholder="المدينة، الشارع، رقم الحائط..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- ملخص الفاتورة -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-warning text-dark fw-bold">ملخص الطلب</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>إجمالي الوجبات:</span>
                                <span class="fw-bold text-dark fs-5">{{ $total }} ج.م</span>
                            </div>
                            <hr>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2">
                                تأكيد الطلب والدفع <i class="fa-solid fa-arrow-left ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    @else
        <!-- في حال كانت السلة فارغة -->
        <div class="text-center py-5">
            <div class="alert alert-warning d-inline-block px-5 py-3 rounded-3 shadow-sm">
                <i class="fa-solid fa-basket-shopping fs-2 mb-2 d-block"></i>
                سلة الشراء فارغة حالياً!
            </div>
            <div class="mt-3">
                <a href="{{ url('/') }}" class="btn btn-dark"><i class="fa-solid fa-utensils me-1"></i> تصفح المنيو</a>
            </div>
        </div>
    @endif

</div>

<!-- JavaScript لإظهار وإخفاء حقل العنوان الجديد -->
<script>
function toggleNewAddress(show) {
    var box = document.getElementById('newAddressBox');
    box.style.display = show ? 'block' : 'none';
}
</script>

@endsection