<?php

namespace App\Policies;

use App\Models\HousekeepingTask;
use App\Models\User;

class HousekeepingTaskPolicy
{
    public function update(User $user, HousekeepingTask $task): bool
    {
        return $user->can('housekeeping.update') || $user->can('housekeeping.assign');
    }
}
