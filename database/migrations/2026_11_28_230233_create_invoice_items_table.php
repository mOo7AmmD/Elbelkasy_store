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
        Schema::create('invoice_items', function (Blueprint $col) {
            $col->id();
            $col->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $col->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $col->string('name');                      // نسخة من اسم المنتج
            $col->unsignedInteger('quantity');
            $col->decimal('unit_price', 12, 2);
            $col->decimal('total', 12, 2);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_items');
    }
};
