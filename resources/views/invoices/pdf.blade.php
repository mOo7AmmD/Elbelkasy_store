<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<style>
    body { font-family: dejavusans; font-size: 12px; color: #222; }
    h1 { font-size: 22px; margin: 0; }
    .head { width: 100%; margin-bottom: 20px; }
    table.items { width: 100%; border-collapse: collapse; margin-top: 15px; }
    table.items th { background: #f0f0f0; padding: 8px; border: 1px solid #ccc; }
    table.items td { padding: 8px; border: 1px solid #ccc; text-align: center; }
    .totals { width: 40%; margin-top: 15px; float: left; }
    .totals td { padding: 5px; }
    .grand td { font-weight: bold; font-size: 14px; border-top: 2px solid #222; }
</style>
</head>
<body>
    <table class="head">
        <tr>
            <td>
                <h1>فاتورة</h1>
                رقم: {{ $invoice->number }}<br>
                التاريخ: {{ $invoice->issued_at->format('Y-m-d') }}
            </td>
            <td style="text-align:left">
                <strong>اسم المتجر</strong><br>
                العنوان - الهاتف
            </td>
        </tr>
    </table>

    <strong>العميل:</strong> {{ $invoice->customer_name }}<br>
    @if($invoice->customer_phone) الهاتف: {{ $invoice->customer_phone }}<br> @endif
    @if($invoice->customer_address) العنوان: {{ $invoice->customer_address }} @endif

    <table class="items">
        <thead>
            <tr><th>#</th><th>المنتج</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th></tr>
        </thead>
        <tbody>
        @foreach($invoice->items as $i)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $i->name }}</td>
                <td>{{ $i->quantity }}</td>
                <td>{{ number_format($i->unit_price, 2) }}</td>
                <td>{{ number_format($i->total, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>المجموع</td><td>{{ number_format($invoice->subtotal, 2) }}</td></tr>
        @if($invoice->discount > 0)
            <tr><td>الخصم</td><td>- {{ number_format($invoice->discount, 2) }}</td></tr>
        @endif
        @if($invoice->tax_amount > 0)
            <tr><td>الضريبة ({{ $invoice->tax_rate }}%)</td><td>{{ number_format($invoice->tax_amount, 2) }}</td></tr>
        @endif
        @if($invoice->shipping > 0)
            <tr><td>الشحن</td><td>{{ number_format($invoice->shipping, 2) }}</td></tr>
        @endif
        <tr class="grand"><td>الإجمالي</td><td>{{ number_format($invoice->total, 2) }} ج.م</td></tr>
    </table>

    <div style="clear:both"></div>
    @if($invoice->notes)
        <p><strong>ملاحظات:</strong> {{ $invoice->notes }}</p>
    @endif
</body>
</html>
