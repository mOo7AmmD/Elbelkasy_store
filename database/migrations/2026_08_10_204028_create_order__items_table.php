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
        Schema::create('order__items', function (Blueprint $col) {
            $col->id();
            $col->foreignId("order_id")->constrained('orders')->cascadeOnDelete();
            $col->foreignId('product_id')->constrained('products')->softdeletes();
            $col->string('product_name');
            $col->decimal('price',10,2);
            $col->unsignedInteger('quantity');
            $col->decimal('subtotal',10,2);

            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order__items');
    }
};
