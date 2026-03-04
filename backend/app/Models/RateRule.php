<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RateRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rate_plan_id',
        'room_type_id',
        'rate',
        'valid_from',
        'valid_to',
    ];

    protected function casts(): array
    {
        return [
            'valid_from' => 'date',
            'valid_to' => 'date',
        ];
    }

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}
