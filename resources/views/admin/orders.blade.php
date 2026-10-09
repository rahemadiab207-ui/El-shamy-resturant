@extends('layout.app')

@section('content')

<!-- شريط البحث -->
<form action="{{ route('admin.orders') }}" method="GET" class="mb-4">
    <div class="input-group" dir="rtl">
        <input type="text" name="search" class="form-control" placeholder="ابحث برقم الطلب (ID) أو اسم العميل..." value="{{ request('search') }}">
        <button class="btn btn-primary" type="submit">بحث</button>
        @if(request('search'))
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary">إلغاء</a>
        @endif
    </div>
</form>

<h2 class="fw-bold mb-4">إدارة طلبات العملاء (Admin Panel) 🌯</h2>

<div class="table-responsive">
  <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark text-custom-yellow">
      <tr>
        <th># الطلب</th>
        <th>اسم العميل</th>
        <th>هاتف 1</th>
        <th>هاتف 2</th>
        <th>العنوان</th>
        <th>الوجبات المطلوبة</th>
        <th>الإجمالي</th>
        <th>تاريخ الطلب</th>
        <th>الحالة والتحكم</th>
      </tr>
    </thead>
    <tbody>
      @foreach($orders as $order)
      <tr>
        <td class="fw-bold">#{{ $order->id }}</td>
        <td>{{ $order->user->name ?? '---' }}</td>
        <td><a href="tel:{{ $order->user->phone1 }}">{{ $order->user->phone1 ?? '---' }}</a></td>
        <td>{{ $order->user->phone2 ?? '---' }}</td>
        
        <!-- خانة العنوان: بتعرض العنوان المخصص للطلب لو وجد، وإلا بتعرض عنوان المستخدم الأساسي -->
        <td class="fw-semibold" style="color: #8B4513;">
            {{ $order->address ?? $order->user->address ?? '---' }}
        </td>

        <!-- الوجبات المطلوبة -->
        <td class="text-start">
          <ul class="mb-0 ps-3">
            @foreach($order->items as $item)
              <li><strong>{{ $item->meal->name ?? 'وجبة' }}</strong> (العدد: {{ $item->quantity }})</li>
            @endforeach
          </ul>
        </td>

        <td class="fw-bold text-success">{{ $order->total_price }} ج.م</td>
        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
        
        <td>
          <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="mb-2">
            @csrf
            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
              <option value="pending" {{ ($order->status ?? '') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
              <option value="processing" {{ ($order->status ?? '') == 'processing' ? 'selected' : '' }}>جاري التحضير</option>
              <option value="completed" {{ ($order->status ?? '') == 'completed' ? 'selected' : '' }}>مكتمل</option>
              <option value="cancelled" {{ ($order->status ?? '') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
          </form>

          <!-- زر طباعة الفاتورة الجديد -->
          <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-info text-white w-100">
              🖨️ طباعة الفاتورة
          </a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>


<!-- عنصر HTML يحمل الرابط والعدد الابتدائي بطريقة آمنة ونظيفة -->
<div id="order-data" 
     data-check-url="{{ route('admin.check.orders') }}" 
     data-initial-count="{{ \App\Models\Order::count() }}" 
     style="display: none;">
</div>

<!-- صوت التنبيه -->
<audio id="alert-sound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

<!-- صندوق الإشعارات المرئي -->
<div id="new-order-alert" style="display: none; position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; background: #28a745; color: #fff; padding: 12px 25px; border-radius: 8px; font-weight: bold; box-shadow: 0px 4px 10px rgba(0,0,0,0.3);">
    🔔 تنبيه! تم إضافة طلب جديد للمطعم، قم بتحديث الصفحة!
</div>

<script>
    // بنقرا البيانات من عنصر الـ HTML بعيداً عن تداخل لاراول وجافاسكريبت
    const dataContainer = document.getElementById('order-data');
    const checkUrl = dataContainer.getAttribute('data-check-url');
    let lastOrderCount = parseInt(dataContainer.getAttribute('data-initial-count'));

    // بنفحص كل 10 ثواني لو فيه طلبات جديدة اتضافت
    setInterval(function() {
        fetch(checkUrl)
            .then(response => response.json())
            .then(data => {
                if (data.count > lastOrderCount) {
                    // 1. تشغيل الصوت
                    let sound = document.getElementById('alert-sound');
                    sound.play().catch(error => console.log("تشغيل الصوت محظور تلقائياً"));

                    // 2. إظهار الإشعار المرئي
                    let alertBox = document.getElementById('new-order-alert');
                    alertBox.style.display = 'block';

                    lastOrderCount = data.count;

                    // 3. تحديث الصفحة بعد 3 ثواني
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                }
            })
            .catch(error => console.error('Error:', error));
    }, 10000);
</script>

@endsection
