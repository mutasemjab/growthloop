<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReelScript extends Model
{
    protected $fillable = ['business_id', 'topic', 'json_data'];

    protected $casts = ['json_data' => 'array'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function getHookAttribute(): string
    {
        return $this->json_data['hook'] ?? '';
    }

    public function getScenesAttribute(): array
    {
        return $this->json_data['scenes'] ?? [];
    }

    public function getCaptionAttribute(): string
    {
        return $this->json_data['caption'] ?? '';
    }

    public function getHashtagsAttribute(): array
    {
        return $this->json_data['hashtags'] ?? [];
    }

    public function getCtaAttribute(): string
    {
        return $this->json_data['cta'] ?? '';
    }
}
