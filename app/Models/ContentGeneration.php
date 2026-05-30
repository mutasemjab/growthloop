<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentGeneration extends Model
{
    protected $fillable = ['business_id', 'type', 'goal', 'tone', 'json_data'];

    protected $casts = ['json_data' => 'array'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'posts'      => 'Social Posts',
            'stories'    => 'Stories',
            'promotions' => 'Promotions',
            default      => ucfirst($this->type),
        };
    }

    public function getGoalLabel(): string
    {
        return match($this->goal) {
            'increase_sales'   => 'Increase Sales',
            'promote_offer'    => 'Promote an Offer',
            'bring_customers'  => 'Bring Customers Back',
            'increase_visits'  => 'Increase Visits',
            default            => ucfirst(str_replace('_', ' ', $this->goal ?? '')),
        };
    }

    public function getToneLabel(): string
    {
        return match($this->tone) {
            'friendly' => 'Friendly',
            'premium'  => 'Premium',
            'urgent'   => 'Urgent',
            default    => ucfirst($this->tone ?? ''),
        };
    }
}
