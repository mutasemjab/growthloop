<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'name', 'description', 'type',
        'points_required', 'discount_value', 'discount_type',
        'times_redeemed', 'is_active', 'expires_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'discount'  => 'Discount',
            'free_item' => 'Free Item',
            'upgrade'   => 'Upgrade',
            default     => ucfirst($this->type),
        };
    }

    public function getTypeEmojiAttribute(): string
    {
        return match($this->type) {
            'discount'  => '💸',
            'free_item' => '🎁',
            'upgrade'   => '⭐',
            default     => '🏆',
        };
    }

    public function getValueLabelAttribute(): string
    {
        if ($this->type === 'discount' && $this->discount_value) {
            return $this->discount_type === 'percentage'
                ? "{$this->discount_value}% off"
                : "{$this->discount_value} off";
        }
        return $this->name;
    }
}
