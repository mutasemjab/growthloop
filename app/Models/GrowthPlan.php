<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthPlan extends Model
{
    protected $fillable = ['business_id', 'week_key', 'json_data'];

    protected $casts = ['json_data' => 'array'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function getMarketingIdeasAttribute(): array
    {
        return $this->json_data['marketing_ideas'] ?? [];
    }

    public function getPromotionalOffersAttribute(): array
    {
        return $this->json_data['promotional_offers'] ?? [];
    }

    public function getReactivationMessagesAttribute(): array
    {
        return $this->json_data['reactivation_messages'] ?? [];
    }

    public function getWeeklyStrategyAttribute(): array
    {
        return $this->json_data['weekly_strategy'] ?? [];
    }

    public function getWeekSummaryAttribute(): string
    {
        return $this->json_data['week_summary'] ?? '';
    }
}
