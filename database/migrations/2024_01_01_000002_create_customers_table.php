<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->date('birthday')->nullable();
            $table->integer('total_points')->default(0);
            $table->integer('lifetime_points')->default(0);
            $table->integer('total_visits')->default(0);
            $table->string('segment')->default('active'); // active, inactive, vip
            $table->timestamp('last_visit_at')->nullable();
            $table->string('qr_token')->unique();
            $table->timestamps();

            $table->index(['business_id', 'segment']);
            $table->index(['business_id', 'last_visit_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
