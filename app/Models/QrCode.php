<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class QrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'type', 'token', 'label',
        'scan_count', 'is_active', 'expires_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public static function generateToken(): string
    {
        do {
            $token = Str::upper(Str::random(8));
        } while (static::where('token', $token)->exists());
        return $token;
    }

    public function getCheckinUrlAttribute(): string
    {
        return route('checkin.scan', $this->token);
    }

    public function getQrImageUrlAttribute(): string
    {
        $data = urlencode($this->checkin_url);
        return "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={$data}&bgcolor=ffffff&color=1a1a1a&margin=10";
    }
}
