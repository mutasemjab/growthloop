<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // discount, free_item, upgrade
            $table->integer('points_required');
            $table->decimal('discount_value', 8, 2)->nullable();
            $table->string('discount_type')->nullable(); // percentage, fixed
            $table->integer('times_redeemed')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        // rewards table now exists — safe to add the FK from transactions
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('reward_id')->references('id')->on('rewards')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['reward_id']);
        });

        Schema::dropIfExists('rewards');
    }
};
