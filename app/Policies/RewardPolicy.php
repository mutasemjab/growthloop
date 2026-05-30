<?php

namespace App\Policies;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RewardPolicy
{
    use HandlesAuthorization;

    public function update(User $user, Reward $reward): bool
    {
        return $user->business?->id === $reward->business_id;
    }

    public function delete(User $user, Reward $reward): bool
    {
        return $user->business?->id === $reward->business_id;
    }
}
