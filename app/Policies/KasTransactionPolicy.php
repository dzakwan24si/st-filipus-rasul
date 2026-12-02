<?php

namespace App\Policies;

use App\Models\User;
use App\Policies\Concerns\HandlesParishPolicy;

class KasTransactionPolicy
{
    use HandlesParishPolicy;

    protected function allowed(User $user): bool
    {
        return $user->canManageKas();
    }
}
