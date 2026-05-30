<?php
// FILE: 2024_01_01_000003_create_transactions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('type'); // earn, redeem, manual_add, manual_deduct
            $table->integer('points');
            $table->decimal('purchase_amount', 10, 2)->nullable();
            $table->string('note')->nullable();
            $table->string('reference')->nullable();
            $table->unsignedBigInteger('reward_id')->nullable(); // FK added after rewards table in migration 000004
            $table->timestamps();

            $table->index(['business_id', 'created_at']);
            $table->index(['customer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
