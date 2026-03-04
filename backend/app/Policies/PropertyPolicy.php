<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function view(User $user, Property $property): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function update(User $user, Property $property): bool
    {
        return $user->hasRole('Super Admin') || $user->property_id === $property->id;
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->hasRole('Super Admin');
    }
}
