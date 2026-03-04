<?php

namespace App\Policies;

use App\Models\MaintenanceTicket;
use App\Models\User;

class MaintenanceTicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('maintenance.view');
    }

    public function view(User $user, MaintenanceTicket $ticket): bool
    {
        return $user->property_id === null || $user->property_id === $ticket->property_id;
    }

    public function update(User $user, MaintenanceTicket $ticket): bool
    {
        return $user->can('maintenance.update') || $user->can('maintenance.assign');
    }
}
