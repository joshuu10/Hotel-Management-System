<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class RevenueReportExport implements FromCollection, WithHeadings
{
    protected $propertyId;
    protected $from;
    protected $to;

    public function __construct($propertyId, $from, $to)
    {
        $this->propertyId = $propertyId;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        return Payment::join('folios', 'payments.folio_id', '=', 'folios.id')
            ->join('reservations', 'folios.reservation_id', '=', 'reservations.id')
            ->where('reservations.property_id', $this->propertyId)
            ->whereBetween('payments.created_at', [$this->from, $this->to])
            ->where('payments.type', 'payment')
            ->where('payments.status', 'completed')
            ->select(
                DB::raw('DATE(payments.created_at) as date'),
                DB::raw('SUM(payments.amount) as revenue'),
                DB::raw('COUNT(DISTINCT payments.id) as transactions')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function headings(): array
    {
        return ['Date', 'Revenue', 'Transactions'];
    }
}
