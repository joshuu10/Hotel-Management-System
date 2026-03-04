<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('reservation.view');
    }

    public function view(User $user, Reservation $reservation): bool
    {
        if (!$user->can('reservation.view')) {
            return false;
        }
        return $user->property_id === null || $user->property_id === $reservation->property_id;
    }

    public function create(User $user): bool
    {
        return $user->can('reservation.create');
    }

    public function update(User $user, Reservation $reservation): bool
    {
        if (!$user->can('reservation.update')) {
            return false;
        }
        return $user->property_id === null || $user->property_id === $reservation->property_id;
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $user->can('reservation.cancel');
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        return $user->can('reservation.cancel');
    }

    public function checkIn(User $user, Reservation $reservation): bool
    {
        return $user->can('checkin.perform');
    }

    public function checkOut(User $user, Reservation $reservation): bool
    {
        return $user->can('checkout.perform');
    }
}
