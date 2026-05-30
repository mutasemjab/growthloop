<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('week_key'); // e.g. "2026-W22"
            $table->json('json_data');
            $table->timestamps();

            $table->index(['business_id', 'week_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_plans');
    }
};
