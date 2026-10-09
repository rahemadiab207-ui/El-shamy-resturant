@extends('layout.app')

@section('content')
<div class="row">
  <!-- بيانات الحساب -->
  <div class="col-md-4 mb-4">
    <div class="card p-3 shadow-sm border-0 bg-light">
      <h4 class="fw-bold text-custom-yellow bg-dark p-2 rounded text-center text-warning">بيانات الحساب</h4>
      <p class="mt-2"><strong>الاسم:</strong> {{ $user->name }}</p>
      <p><strong>البريد:</strong> {{ $user->email }}</p>
      <p><strong>الهاتف الأول:</strong> {{ $user->phone1 }}</p>
      <p><strong>الهاتف الثاني:</strong> {{ $user->phone2 ?? 'غير مدخل' }}</p>
      <p><strong>العنوان:</strong> {{ $user->address }}</p>
    </div>
  </div>

  <!-- حالة الطلبات والطلبات السابقة -->
  <div class="col-md-8">
    <h3 class="fw-bold mb-3">حالة الطلبات</h3>

    <!-- الطلب الحالي -->
    <h5 class="fw-bold text-warning bg-dark p-2 rounded">الطلب الحالي:</h5>
    @if($currentOrder)
      <div class="card p-3 mb-4 border-warning shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold text-dark m-0">طلب #{{ $currentOrder->id }}</h5>
            <span class="badge bg-warning text-dark">{{ $currentOrder->status }}</span>
        </div>
        <p class="text-muted small mb-1">التاريخ: {{ $currentOrder->created_at->format('Y-m-d H:i') }}</p>
        <p class="fw-bold mb-2">المبلغ الإجمالي: {{ $currentOrder->total_price ?? $currentOrder->total }} ج.م</p>

        <!-- عرض الوجبات المطلوبة في الطلب الحالي -->
        <div class="mt-2 mb-3">
            <strong class="text-muted small d-block mb-1">الوجبات المطلوبة:</strong>
            <ul class="list-group list-group-flush small">
                @foreach($currentOrder->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0">
                        <span>{{ $item->name }} (الكمية: {{ $item->quantity }})</span>
                        <span class="fw-bold">{{ $item->price * $item->quantity }} ج.م</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- زر الانتقال لتفاصيل الطلب الحالي -->
        <a href="{{ route('orders.show', $currentOrder->id) }}" class="btn btn-warning w-100 fw-bold mb-2">
            <i class="fa-solid fa-eye me-1"></i> عرض تفاصيل الطلب الكاملة
        </a>

        <!-- زر إلغاء الطلب الحالي -->
        <form action="{{ route('order.cancel', $currentOrder->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger w-100 fw-bold rounded-pill" style="background-color: #a93226; border: none;">
                إلغاء الطلب
            </button>
        </form>
      </div>
    @else
      <div class="alert alert-light border text-muted text-center py-3 mb-4">
          لا يوجد طلب قيد التحضير حالياً.
      </div>
    @endif

    <!-- سجل الطلبات السابقة -->
    <h3 class="fw-bold mb-3">سجل الطلبات السابقة</h3>

    @if(isset($pastOrders) && count($pastOrders) > 0)
        @foreach($pastOrders as $order)
            <div class="card p-3 mb-3 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold text-dark m-0">طلب #{{ $order->id }}</h5>
                    <span class="badge bg-success text-white">{{ $order->status }}</span>
                </div>
                <p class="text-muted small mb-1">التاريخ: {{ $order->created_at->format('Y-m-d H:i') }}</p>
                <p class="fw-bold mb-2">الإجمالي: {{ $order->total_price ?? $order->total }} ج.م</p>

                <!-- عرض الوجبات المطلوبة في كل طلب سابق -->
                <div class="mt-2 mb-3">
                    <strong class="text-muted small d-block mb-1">الوجبات المطلوبة:</strong>
                    <ul class="list-group list-group-flush small">
                        @foreach($order->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent px-0">
                                <span>{{ $item->name }} (الكمية: {{ $item->quantity }})</span>
                                <span class="fw-bold">{{ $item->price * $item->quantity }} ج.م</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- زر عرض تفاصيل الطلب السابق لكي لا يختفي أبدًا -->
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-dark w-100 fw-bold">
                    <i class="fa-solid fa-file-lines me-1"></i> عرض تفاصيل الفاتورة والطلب
                </a>
            </div>
        @endforeach
    @else
        <div class="alert alert-light border text-muted text-center py-4">
            لا يوجد سجل طلبات سابقة حتى الآن.
        </div>
    @endif

  </div>
</div>
@endsection