<?php

namespace App\Providers;

use App\Models\AiSuggestion;
use App\Models\Customer;
use App\Models\Reward;
use App\Policies\AiSuggestionPolicy;
use App\Policies\CustomerPolicy;
use App\Policies\RewardPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Customer::class     => CustomerPolicy::class,
        Reward::class       => RewardPolicy::class,
        AiSuggestion::class => AiSuggestionPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
