<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Folio extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'folio_number',
        'total_charges',
        'total_payments',
        'balance',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($folio) {
            if (!$folio->folio_number) {
                $folio->folio_number = 'FOL-' . strtoupper(Str::random(8));
            }
        });
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items()
    {
        return $this->hasMany(FolioItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function updateBalance()
    {
        $this->total_charges = $this->items()->sum('total_amount');
        $this->total_payments = $this->payments()
            ->where('type', 'payment')
            ->where('status', 'completed')
            ->sum('amount');
        $this->balance = $this->total_charges - $this->total_payments;
        $this->status = $this->balance <= 0 ? 'settled' : 'open';
        $this->save();
    }
}
