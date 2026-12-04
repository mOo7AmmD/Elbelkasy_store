<?php
// app/Services/InvoiceService.php
namespace App\Services;

use App\Models\{Invoice, Order};
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    // فاتورة من أوردر موجود
public function createFromOrder(Order $order, array $extra = []): Invoice
{
    return DB::transaction(function () use ($order, $extra) {
        $order->load(['items', 'user', 'address']);   // شيلنا items.product

        $items = $order->items->map(fn ($i) => [
            'product_id' => $i->product_id,
            'name'       => $i->product_name,   // اللقطة المحفوظة وقت الطلب
            'quantity'   => $i->quantity,
            'unit_price' => $i->price,
        ])->all();

        // الأولوية: العنوان المحفوظ في الأوردر (لقطة وقت الطلب)، وبعده جدول address
        $addr = $order->shipping_address;
        if (!is_array($addr) || empty($addr)) {
            $addr = $order->address?->toArray() ?? [];
        } 

        $parts = array_filter([
            $addr['city'] ?? null,
            $addr['area'] ?? null,
            !empty($addr['street']) ? 'شارع ' . $addr['street'] : null,
            !empty($addr['building']) ? 'عمارة ' . $addr['building'] : null,
            !empty($addr['floor']) ? 'دور ' . $addr['floor'] : null,
            !empty($addr['apartment']) ? 'شقة ' . $addr['apartment'] : null,
        ]);

        return $this->build([
            'order_id'         => $order->id,
            'user_id'          => $order->user_id,
            'customer_name'    => $addr['name'] ?? $order->user->name,
            'customer_email'   => $order->user->email,
            'customer_phone'   => $addr['phone'] ?? null,
            'customer_address' => implode('، ', $parts) ?: null,
        ] + $extra, $items);
    });
}

    // فاتورة يدوية
    public function create(array $data, array $items): Invoice
    {
        return DB::transaction(fn () => $this->build($data, $items));
    }

    private function build(array $data, array $items): Invoice
    {
        $subtotal = collect($items)->sum(fn ($i) => $i['quantity'] * $i['unit_price']);
        $discount = $data['discount'] ?? 0;
        $taxRate  = $data['tax_rate'] ?? 0;
        $shipping = $data['shipping'] ?? 0;

        $taxable   = max($subtotal - $discount, 0);
        $taxAmount = round($taxable * $taxRate / 100, 2);
        $total     = $taxable + $taxAmount + $shipping;

        $invoice = Invoice::create($data + [
            'number'     => Invoice::nextNumber(),
            'issued_at'  => now(),
            'status'     => 'issued',
            'subtotal'   => $subtotal,
            'tax_amount' => $taxAmount,
            'total'      => $total,
        ]);

        foreach ($items as $i) {
            $invoice->items()->create([
                'product_id' => $i['product_id'] ?? null,
                'name'       => $i['name'],
                'quantity'   => $i['quantity'],
                'unit_price' => $i['unit_price'],
                'total'      => $i['quantity'] * $i['unit_price'],
            ]);
        }

        return $invoice;
    }
}
