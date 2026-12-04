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
        Schema::create('contacts', function (Blueprint $col) {
            $col->id();
            $col->foreignId("user_id")->constrained()->cascadeOnDelete()->nullable();
            $col->string('name');
            $col->string('email');
            $col->string('phone')->nullable();
            $col->text('message');
            $col->timestamp('read_at')->nullable();
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
