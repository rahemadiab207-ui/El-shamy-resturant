@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            @if(session('success'))
                <div class="alert alert-success text-center fw-bold mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-3 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h3 class="fw-bold text-warning mb-0">
                        <i class="fa-solid fa-receipt me-2"></i> تفاصيل الطلب #{{ $order->id }}
                    </h3>
                    <!-- عرض حالة الطلب -->
                    <div>
                        <span class="badge bg-info text-dark fs-6 px-3 py-2">
                            الحالة: 
                            @if($order->status == 'pending') قيد المعالجة 
                            @elseif($order->status == 'preparing') جاري التجهيز 
                            @elseif($order->status == 'delivering') في الطريق إليك 
                            @elseif($order->status == 'completed') تم التوصيل 
                            @else {{ $order->status }} 
                            @endif
                        </span>
                    </div>
                </div>

                <!-- معلومات التوصيل -->
                <div class="mb-4 bg-light p-3 rounded-3">
                    <h5 class="fw-bold text-dark mb-2">معلومات التوصيل:</h5>
                    <p class="mb-1"><strong>منطقة التوصيل:</strong> {{ $order->deliveryZone->name ?? 'غير محددة' }}</p>
                    <p class="mb-1"><strong>وسيلة التوصيل:</strong> {{ $order->vehicle_type == 'taxi' ? 'تاكسي 🚕' : 'موتوسيكل 🛵' }}</p>
                    <p class="mb-1"><strong>عنوان التوصيل:</strong> {{ $order->address }}</p>
                    <p class="mb-0"><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('Y-m-d h:i A') }}</p>
                </div>

                <!-- جدول الوجبات المطلوبة (مثل الرز، الكول سلو، إلخ) -->
                <h5 class="fw-bold text-dark mb-3">الوجبات المطلوبة:</h5>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>الوجبة</th>
                                <th>السعر</th>
                                <th>الكمية</th>
                                <th>الإجمالي الفرعي</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="fw-bold text-start ps-3">{{ $item->meal->name ?? 'وجبة غير متوفرة' }}</td>
                                    <td>{{ $item->price }} ج.م</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-bold">{{ $item->price * $item->quantity }} ج.م</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- حساب الأسعار الإجمالية والمبلغ النهائي -->
                <div class="card bg-white border p-3 rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>إجمالي الوجبات:</span>
                        <span class="fw-bold">{{ $order->subtotal }} ج.م</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>رسوم التوصيل:</span>
                        <span class="fw-bold">{{ $order->delivery_fee }} ج.م</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5">
                        <span class="fw-bold text-dark">المبلغ الإجمالي النهائي:</span>
                        <span class="fw-bold text-success">{{ $order->total_price }} ج.م</span>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ url('/') }}" class="btn btn-dark px-4 fw-bold">
                        <i class="fa-solid fa-house me-1"></i> العودة للمنيو الرئيسي
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection