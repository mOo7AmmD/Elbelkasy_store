<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('invoices', function (Blueprint $col) {
    $col->id();
    $col->string('number')->unique();
    $col->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
    $col->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

    // لقطة من بيانات العميل
    $col->string('customer_name');
    $col->string('customer_phone')->nullable();
    $col->string('customer_email')->nullable();
    $col->text('customer_address')->nullable();

    $col->date('issued_at');
    $col->date('due_at')->nullable();

    $col->decimal('subtotal', 12, 2);
    $col->decimal('discount', 12, 2)->default(0);
    $col->decimal('tax_rate', 5, 2)->default(0);   // نسبة %
    $col->decimal('tax_amount', 12, 2)->default(0);
    $col->decimal('shipping', 12, 2)->default(0);
    $col->decimal('total', 12, 2);

    $col->enum('status', ['draft', 'issued', 'paid', 'cancelled'])->default('draft');
    $col->text('notes')->nullable();
    $col->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
