<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'folio_id',
        'payment_number',
        'type',
        'method',
        'amount',
        'reference_number',
        'status',
        'notes',
        'processed_by',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            if (!$payment->payment_number) {
                $payment->payment_number = 'PAY-' . strtoupper(Str::random(8));
            }
        });
    }

    public function folio()
    {
        return $this->belongsTo(Folio::class);
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
