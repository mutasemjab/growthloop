<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'title', 'description', 'type', 'emoji',
        'original_price', 'offer_price', 'times_claimed',
        'is_active', 'starts_at', 'ends_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'starts_at'  => 'datetime',
        'ends_at'    => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->original_price && $this->offer_price) {
            return (int) round((($this->original_price - $this->offer_price) / $this->original_price) * 100);
        }
        return null;
    }

    public function getIsActiveNowAttribute(): bool
    {
        if (!$this->is_active) return false;
        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) return false;
        if ($this->ends_at && $now->gt($this->ends_at)) return false;
        return true;
    }
}
