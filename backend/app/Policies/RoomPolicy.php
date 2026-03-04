<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Room $room): bool
    {
        return $user->property_id === null || $user->property_id === $room->property_id;
    }

    public function create(User $user): bool
    {
        return $user->can('property.manage') || $user->hasRole('Hotel Admin');
    }

    public function update(User $user, Room $room): bool
    {
        return $user->property_id === null || $user->property_id === $room->property_id;
    }

    public function delete(User $user, Room $room): bool
    {
        return $user->property_id === null || $user->property_id === $room->property_id;
    }
}
