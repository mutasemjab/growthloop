<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustomerPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Customer $customer): bool
    {
        return $user->business?->id === $customer->business_id;
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->business?->id === $customer->business_id;
    }
}
