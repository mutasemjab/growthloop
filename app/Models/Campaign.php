<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'name', 'description', 'message', 'type', 'target_segment',
        'offer_type', 'offer_value', 'status', 'starts_at', 'ends_at', 'reach_count',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at'   => 'datetime',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
