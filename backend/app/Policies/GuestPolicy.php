<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\User;

class GuestPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Guest $guest): bool
    {
        return $user->property_id === null || $user->property_id === $guest->property_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Guest $guest): bool
    {
        return $user->property_id === null || $user->property_id === $guest->property_id;
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $user->property_id === null || $user->property_id === $guest->property_id;
    }
}
