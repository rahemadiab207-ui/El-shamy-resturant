<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة رقم #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            background: #fff;
            color: #000;
            padding: 10px;
            font-size: 14px;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .flex-between { display: flex; justify-content: space-between; }
        hr { border: dashed 1px #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        th, td { font-size: 13px; text-align: right; padding: 3px; }
        th { border-bottom: 1px solid #000; border-top: 1px solid #000; }
        .no-print { margin: 15px 0; text-align: center; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center">
        <h3 style="margin: 0;">رقم الانتظار: {{ $order->id }}</h3>
        <h2 style="margin: 5px 0;">المطعم الشامي</h2>
        <p style="margin: 0; font-size: 12px;">فرع مدينة السادات</p>
    </div>

    <hr>

    <div>
        <div class="flex-between"><span>رقم الفاتورة:</span> <span class="fw-bold">{{ $order->id }}</span></div>
        <div class="flex-between"><span>التاريخ:</span> <span>{{ $order->created_at->format('Y-m-d') }}</span></div>
        <div class="flex-between"><span>الوقت:</span> <span>{{ $order->created_at->format('H:i') }}</span></div>
        <div class="flex-between"><span>الكاشير:</span> <span>خالد ماجد</span></div>
        <div class="flex-between"><span>اسم العميل:</span> <span class="fw-bold">{{ $order->user->name ?? '---' }}</span></div>
        <div class="flex-between"><span>عنوان العميل:</span> <span>{{ $order->address ?? $order->user->address ?? '---' }}</span></div>
        <div class="flex-between"><span>هاتف العميل:</span> <span>{{ $order->user->phone1 ?? $order->user->phone2 ?? '---' }}</span></div>
        
    </div>

    <hr>

    <table>
        <thead>
            <tr>
                <th>الكمية</th>
                <th>الطلب</th>
                <th>السعر</th>
                <th>الاجمالي</th>
            </tr>
        </thead>
        <tbody>
            @php $subTotal = 0; @endphp
            @foreach($order->items as $item)
            @php 
                $itemTotal = $item->price * $item->quantity;
                $subTotal += $itemTotal;
            @endphp
            <tr>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->meal->name ?? 'وجبة' }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $itemTotal }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <!-- الإجمالي الصافي الشامل سعر التوصيل -->
<div class="d-flex justify-content-between fw-bold fs-5">
    <span>الإجمالي الصافي:</span>
    <span>{{ $order->total_price ?? $order->total }} ج.م</span>
</div>

    <hr>

    <div class="text-center" style="font-size: 11px; margin-top: 10px;">
        <p style="margin: 2px 0;">العنوان: مول الشهامة - مقابل مول السلام - مدينة السادات</p>
        <p style="margin: 2px 0;">تلفون : 01097692950 - 01100288030</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">إعادة الطباعة</button>
    </div>

</body>
</html>