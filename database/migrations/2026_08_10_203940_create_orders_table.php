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
        Schema::create('orders', function (Blueprint $col) {
            $col->id();
            $col->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $col->foreignId('address_id')->constrained("addresses")->cascadeOnDelete();
            $col->string('order_number')->unique();

            $col->enum('status',[
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'deliverd',
                'cancelled',
            ])->default('pending');

            $col->enum('payment_status',[
                'pending',
                'paid',
                'failed',
                'refunded',
            ])->default('pending');

            $col->decimal('total',10,2);
            $col->string("payment_method")->default('cash');
            $col->json('shipping_address');
            $col->text("notes")->nullable();
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
