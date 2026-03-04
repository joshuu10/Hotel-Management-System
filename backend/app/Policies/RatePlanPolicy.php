<?php

namespace App\Policies;

use App\Models\RatePlan;
use App\Models\User;

class RatePlanPolicy
{
    public function view(User $user, RatePlan $ratePlan): bool
    {
        return $user->property_id === null || $user->property_id === $ratePlan->property_id;
    }

    public function update(User $user, RatePlan $ratePlan): bool
    {
        return $user->property_id === null || $user->property_id === $ratePlan->property_id;
    }

    public function delete(User $user, RatePlan $ratePlan): bool
    {
        return $user->property_id === null || $user->property_id === $ratePlan->property_id;
    }
}
