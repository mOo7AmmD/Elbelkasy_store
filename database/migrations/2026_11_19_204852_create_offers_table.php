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
        Schema::create('offers', function (Blueprint $col) {
            $col->id();
            $col->string("offer_name")->unique();
            $col->string('title');
            $col->text('description');
            $col->decimal('price', 10, 2)->nullable();
            $col->decimal('old_price', 10, 2)->nullable();
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
