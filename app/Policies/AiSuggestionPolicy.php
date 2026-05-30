<?php

namespace App\Policies;

use App\Models\AiSuggestion;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AiSuggestionPolicy
{
    use HandlesAuthorization;

    public function update(User $user, AiSuggestion $suggestion): bool
    {
        return $user->business?->id === $suggestion->business_id;
    }
}
