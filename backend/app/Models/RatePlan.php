<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'code',
        'description',
        'type',
        'base_rate',
        'discount_percentage',
        'valid_from',
        'valid_to',
        'applicable_days',
        'is_active',
    ];

    protected $casts = [
            'valid_from' => 'date',
            'valid_to' => 'date',
            'applicable_days' => 'array',
            'is_active' => 'boolean',
        ];
    

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function rateRules()
    {
        return $this->hasMany(RateRule::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getRateForRoomType($roomTypeId, $date = null)
    {
        $rule = $this->rateRules()
            ->where('room_type_id', $roomTypeId)
            ->when($date, function ($query) use ($date) {
                $query->where(function ($q) use ($date) {
                    $q->whereNull('valid_from')
                        ->orWhere('valid_from', '<=', $date);
                })->where(function ($q) use ($date) {
                    $q->whereNull('valid_to')
                        ->orWhere('valid_to', '>=', $date);
                });
            })
            ->first();

        if ($rule) {
            return $rule->rate;
        }

        return $this->base_rate;
    }
}
