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
        Schema::create('product__images', function (Blueprint $col) {
            $col->id();
            $col->foreignId("product_id")->constrained()->cascadeOnDelete();
            $col->string("name");
            $col->string("hash");
            $col->boolean("is_main")->default(false);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product__images');
    }
};
