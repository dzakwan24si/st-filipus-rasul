<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesParishPolicy;

class ChurchLeaderPolicy
{
    use HandlesParishPolicy;

    protected function allowed(User $user): bool
    {
        return $user->canManageCms();
    }
}
