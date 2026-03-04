<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FolioItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'folio_id',
        'type',
        'description',
        'transaction_date',
        'quantity',
        'unit_price',
        'total_amount',
        'pos_order_id',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
        ];
    }

    public function folio()
    {
        return $this->belongsTo(Folio::class);
    }

    public function posOrder()
    {
        return $this->belongsTo(PosOrder::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
