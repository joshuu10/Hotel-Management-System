<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'confirmation_number',
        'status',
        'source',
        'check_in_date',
        'check_out_date',
        'adults',
        'children',
        'total_nights',
        'total_amount',
        'paid_amount',
        'balance',
        'rate_plan_id',
        'special_requests',
        'cancellation_reason',
        'cancelled_at',
        'cancelled_by',
        'is_group_booking',
        'group_name',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'cancelled_at' => 'datetime',
            'is_group_booking' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            if (!$reservation->confirmation_number) {
                $reservation->confirmation_number = strtoupper(Str::random(8));
            }
            if (!$reservation->total_nights) {
                $reservation->total_nights = $reservation->check_in_date
                    ->diffInDays($reservation->check_out_date);
            }
        });
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class);
    }

    public function guests()
    {
        return $this->belongsToMany(Guest::class, 'reservation_guests')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function reservationRooms()
    {
        return $this->hasMany(ReservationRoom::class);
    }

    public function folio()
    {
        return $this->hasOne(Folio::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cancelledByUser()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function posOrders()
    {
        return $this->hasMany(PosOrder::class);
    }
}
