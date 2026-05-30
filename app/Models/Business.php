<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'slug', 'category', 'logo', 'phone',
        'address', 'city', 'currency', 'points_per_purchase',
        'points_to_reward', 'is_active', 'openai_api_key', 'ai_last_run_at',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'ai_last_run_at'  => 'datetime',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function qrCodes()
    {
        return $this->hasMany(QrCode::class);
    }

    public function aiSuggestions()
    {
        return $this->hasMany(AiSuggestion::class);
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function growthPlans()
    {
        return $this->hasMany(GrowthPlan::class);
    }

    public function contentGenerations()
    {
        return $this->hasMany(ContentGeneration::class);
    }

    public function reelScripts()
    {
        return $this->hasMany(ReelScript::class);
    }

    // ─── Accessors / Scopes ──────────────────────────────────────────────────────

    public function getMainQrCodeAttribute()
    {
        return $this->qrCodes()->where('type', 'checkin')->where('is_active', true)->first();
    }

    public function getTotalCustomersAttribute(): int
    {
        return $this->customers()->count();
    }

    public function getActiveCustomersAttribute(): int
    {
        return $this->customers()->where('segment', '!=', 'inactive')->count();
    }

    public function getTotalPointsIssuedAttribute(): int
    {
        return $this->transactions()->where('type', 'earn')->sum('points');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    public static function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = static::where('slug', 'like', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'cafe'       => 'Café / Coffee Shop',
            'restaurant' => 'Restaurant',
            'salon'      => 'Beauty & Salon',
            'gym'        => 'Gym & Fitness',
            default      => ucfirst($this->category),
        };
    }

    public function getCategoryEmojiAttribute(): string
    {
        return match($this->category) {
            'cafe'       => '☕',
            'restaurant' => '🍽️',
            'salon'      => '💅',
            'gym'        => '💪',
            default      => '🏪',
        };
    }
}
