<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('type'); // checkin, reward, campaign
            $table->string('token')->unique();
            $table->string('label')->nullable();
            $table->integer('scan_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('type'); // marketing_idea, offer_suggestion, reactivation_message
            $table->string('title');
            $table->text('body');
            $table->string('icon')->nullable(); // emoji or icon name
            $table->boolean('is_dismissed')->default(false);
            $table->boolean('is_implemented')->default(false);
            $table->json('meta')->nullable(); // extra context data
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->index(['business_id', 'type', 'is_dismissed']);
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type'); // offer, reactivation, vip
            $table->string('target_segment')->default('all'); // all, active, inactive, vip
            $table->string('offer_type')->nullable(); // discount, free_item, points_bonus
            $table->decimal('offer_value', 8, 2)->nullable();
            $table->string('status')->default('draft'); // draft, active, completed
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->integer('reach_count')->default(0);
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type'); // bundle, discount, free_item
            $table->string('emoji')->nullable();
            $table->decimal('original_price', 8, 2)->nullable();
            $table->decimal('offer_price', 8, 2)->nullable();
            $table->integer('times_claimed')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('ai_suggestions');
        Schema::dropIfExists('qr_codes');
    }
};
