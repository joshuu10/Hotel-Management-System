<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'property_id',
        'name',
        'email',
        'password',
        'phone',
        'department',
        'settings',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function createdReservations()
    {
        return $this->hasMany(Reservation::class, 'created_by');
    }

    public function assignedHousekeepingTasks()
    {
        return $this->hasMany(HousekeepingTask::class, 'assigned_to');
    }

    public function createdMaintenanceTickets()
    {
        return $this->hasMany(MaintenanceTicket::class, 'created_by');
    }

    public function assignedMaintenanceTickets()
    {
        return $this->hasMany(MaintenanceTicket::class, 'assigned_to');
    }
}
