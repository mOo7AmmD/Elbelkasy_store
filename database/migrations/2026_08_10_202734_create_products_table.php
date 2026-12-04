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
        Schema::create('products', function (Blueprint $col) {
            $col->id();
            $col->foreignId('category_id')->constrained()->cascadeOnDelete();
            $col->string("name");
            $col->string("slug")->unique();
            $col->text("description")->nullable();
            $col->decimal("price",10,2);
            $col->decimal("discount_price",10,2)->nullable();
            $col->unsignedInteger('stock')->default(0);
            $col->string("sku")->nullable()->unique();
            $col->boolean("status")->default(true);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
