<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'type', 'title', 'body',
        'icon', 'is_dismissed', 'is_implemented', 'meta', 'generated_at',
    ];

    protected $casts = [
        'is_dismissed'   => 'boolean',
        'is_implemented' => 'boolean',
        'meta'           => 'array',
        'generated_at'   => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_dismissed', false)->where('is_implemented', false);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'marketing_idea'       => 'Marketing Idea',
            'offer_suggestion'     => 'Offer Idea',
            'reactivation_message' => 'Win-Back Tip',
            default                => ucfirst(str_replace('_', ' ', $this->type)),
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'marketing_idea'       => 'violet',
            'offer_suggestion'     => 'amber',
            'reactivation_message' => 'rose',
            default                => 'slate',
        };
    }
}
