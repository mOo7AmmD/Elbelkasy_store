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
        Schema::create('projects', function (Blueprint $col) {
            $col->id();
            $col->string("project_name")->unique();
            $col->string('title');
            $col->string('location');            // نص عادي
            $col->year('executed_at');           // الوقت
            $col->text('details');
            $col->string('client_name')->nullable();
            $col->text('client_review')->nullable(); // رأي العميل
            $col->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
