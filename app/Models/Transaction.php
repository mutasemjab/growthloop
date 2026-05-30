<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id', 'customer_id', 'type', 'points',
        'purchase_amount', 'note', 'reference', 'reward_id',
    ];

    protected $casts = [
        'purchase_amount' => 'decimal:2',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'earn'          => 'Points Earned',
            'redeem'        => 'Reward Redeemed',
            'manual_add'    => 'Manual Add',
            'manual_deduct' => 'Manual Deduct',
            default         => ucfirst($this->type),
        };
    }

    public function getIsPositiveAttribute(): bool
    {
        return in_array($this->type, ['earn', 'manual_add']);
    }
}
