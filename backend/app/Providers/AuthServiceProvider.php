<?php

namespace App\Providers;

use App\Models\Property;
use App\Models\Reservation;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Models\FolioItem;
use App\Models\MaintenanceTicket;
use App\Models\HousekeepingTask;
use App\Models\RatePlan;
use App\Models\TaxFee;
use App\Policies\PropertyPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\GuestPolicy;
use App\Policies\RoomPolicy;
use App\Policies\RoomTypePolicy;
use App\Policies\UserPolicy;
use App\Policies\FolioItemPolicy;
use App\Policies\MaintenanceTicketPolicy;
use App\Policies\HousekeepingTaskPolicy;
use App\Policies\RatePlanPolicy;
use App\Policies\TaxFeePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Property::class => PropertyPolicy::class,
        Reservation::class => ReservationPolicy::class,
        Guest::class => GuestPolicy::class,
        Room::class => RoomPolicy::class,
        RoomType::class => RoomTypePolicy::class,
        User::class => UserPolicy::class,
        FolioItem::class => FolioItemPolicy::class,
        MaintenanceTicket::class => MaintenanceTicketPolicy::class,
        HousekeepingTask::class => HousekeepingTaskPolicy::class,
        RatePlan::class => RatePlanPolicy::class,
        TaxFee::class => TaxFeePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
