@extends('layout.app')

@section('content')
<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card p-3 shadow-sm border-0 bg-light">
      <h4 class="fw-bold text-custom-yellow bg-dark p-2 rounded text-center">بيانات الحساب</h4>
      <p><strong>الاسم:</strong> {{ $user->name }}</p>
      <p><strong>البريد:</strong> {{ $user->email }}</p>
      <p><strong>الهاتف الأول:</strong> {{ $user->phone1 }}</p>
      <p><strong>الهاتف الثاني:</strong> {{ $user->phone2 ?? 'غير مدخل' }}</p>
      <p><strong>العنوان:</strong> {{ $user->address }}</p>
      
    </div>
  </div>

  <div class="col-md-8">
    <h3 class="fw-bold mb-3">حالة الطلبات</h3>

    <h5 class="fw-bold text-warning bg-dark p-2 rounded">الطلب الحالي:</h5>
    @if($currentOrder)
      <div class="card p-3 mb-4 border-warning">
        <p><strong>رقم الطلب:</strong> #{{ $currentOrder->id }}</p>
        <p><strong>الحالة:</strong> <span class="badge bg-warning text-dark">{{ $currentOrder->status }}</span></p>
        <p><strong>المبلغ الإجمالي:</strong> {{ $currentOrder->total_price }} ج.م</p>
      </div>
    @else
      <p class="text-muted">لا يوجد طلب قيد التحضير حالياً.</p>
    @endif

<div class="col-md-8">
    <h3 class="fw-bold mb-3">سجل الطلبات السابقة</h3>

    @if(isset($pastOrders) && count($pastOrders) > 0)
        @foreach($pastOrders as $order)
            <div class="card p-3 mb-3 shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="fw-bold text-dark m-0">طلب #{{ $order->id }}</h5>
                    <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                </div>
                <p class="text-muted small mb-1">التاريخ: {{ $order->created_at->format('Y-m-d H:i') }}</p>
                <p class="fw-bold mb-2">الإجمالي: {{ $order->total_price }} ج.م</p>

                <!-- زرار إعادة الطلب -->
                <form action="{{ route('order.cancel', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء هذا الطلب؟');">
    @csrf
    @method('DELETE') <!-- أو POST حسب الراوت عندك -->
    <button type="submit" class="btn btn-danger w-100 fw-bold rounded-pill" style="background-color: #a93226; border: none;">
        إلغاء الطلب
    </button>
</form>
            </div>
        @endforeach
    @else
        <div class="alert alert-light border text-muted text-center py-4">
            لا يوجد سجل طلبات سابقة حتى الآن.
        </div>
    @endif
</div>

    @foreach($pastOrders as $order)
      <div class="card p-3 mb-2 shadow-sm border-0">
        <div class="d-flex justify-content-between">
          <span><strong>طلب #{{ $order->id }}</strong> - {{ $order->created_at->format('Y-m-d') }}</span>
          <span class="badge bg-success">{{ $order->status }}</span>
        </div>
        <small class="text-muted">المبلغ: {{ $order->total_price }} ج.م</small>
      </div>
    @endforeach
  </div>
</div>
@endsection