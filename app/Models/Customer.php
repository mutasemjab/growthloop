<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'name', 'phone', 'email', 'birthday',
        'total_points', 'lifetime_points', 'total_visits',
        'segment', 'last_visit_at', 'qr_token',
    ];

    protected $casts = [
        'birthday'      => 'date',
        'last_visit_at' => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('segment', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('segment', 'inactive');
    }

    public function scopeVip($query)
    {
        return $query->where('segment', 'vip');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    public static function generateQrToken(): string
    {
        do {
            $token = Str::random(12);
        } while (static::where('qr_token', $token)->exists());

        return $token;
    }

    public function getSegmentColorAttribute(): string
    {
        return match($this->segment) {
            'vip'      => 'amber',
            'inactive' => 'gray',
            default    => 'emerald',
        };
    }

    public function getSegmentLabelAttribute(): string
    {
        return match($this->segment) {
            'vip'      => 'VIP',
            'inactive' => 'Inactive',
            default    => 'Active',
        };
    }

    public function getDaysSinceVisitAttribute(): int
    {
        if (!$this->last_visit_at) return 9999;
        return now()->diffInDays($this->last_visit_at);
    }

    public function updateSegment(): void
    {
        $days = $this->days_since_visit;

        if ($this->lifetime_points >= 500 || $this->total_visits >= 20) {
            $this->segment = 'vip';
        } elseif ($days > 30) {
            $this->segment = 'inactive';
        } else {
            $this->segment = 'active';
        }

        $this->save();
    }

    public function canRedeem(Reward $reward): bool
    {
        return $this->total_points >= $reward->points_required && $reward->is_active;
    }
}
