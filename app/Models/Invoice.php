<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = [];
    protected $casts = ['issued_at' => 'date', 'due_at' => 'date'];

    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function order() { return $this->belongsTo(Order::class); }
    public function user()  { return $this->belongsTo(User::class); }

    public static function nextNumber(): string
    {
        $year = now()->year;
        $last = static::whereYear('created_at', $year)->lockForUpdate()->count() + 1;
        return sprintf('INV-%d-%05d', $year, $last);
    }
}
