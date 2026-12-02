<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesParishPolicy;

class UmatPindahPolicy
{
    use HandlesParishPolicy;

    protected function allowed(User $user): bool
    {
        return $user->canManageUmat();
    }
}
