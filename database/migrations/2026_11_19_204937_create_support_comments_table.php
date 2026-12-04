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
        Schema::create('support_comments', function (Blueprint $col) {
            $col->id();
            $col->foreignId('support_post_id')->constrained()->cascadeOnDelete();
            $col->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $col->text('body');
            $col->boolean('is_solution')->default(false);
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_comments');
    }
};
