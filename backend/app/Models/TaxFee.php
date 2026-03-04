<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'type',
        'rate',
        'fixed_amount',
        'is_percentage',
        'is_inclusive',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_percentage' => 'boolean',
            'is_inclusive' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function calculate($amount)
    {
        if ($this->is_percentage) {
            return (int) round($amount * ($this->rate / 100));
        }
        return $this->fixed_amount ?? 0;
    }
}
