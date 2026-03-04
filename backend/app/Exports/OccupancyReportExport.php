<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

class OccupancyReportExport implements FromCollection, WithHeadings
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
        return Reservation::where('property_id', $this->propertyId)
            ->whereBetween('check_in_date', [$this->from, $this->to])
            ->select(
                DB::raw('DATE(check_in_date) as date'),
                DB::raw('COUNT(*) as reservations'),
                DB::raw('SUM(total_nights) as room_nights'),
                DB::raw('AVG(total_amount / total_nights) as adr')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function headings(): array
    {
        return ['Date', 'Reservations', 'Room Nights', 'ADR'];
    }
}
