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
        Schema::create('support_posts', function (Blueprint $col) {
            $col->id();
            $col->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $col->string('title');               // الاسم / عنوان المشكلة
            $col->text('details');
            $col->enum('status', ['open', 'solved'])->default('open');
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_posts');
    }
};
