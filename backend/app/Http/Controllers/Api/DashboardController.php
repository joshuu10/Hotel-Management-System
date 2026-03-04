<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTicket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $propertyId = $request->user()->property_id;
        $today = Carbon::today();

        // Occupancy metrics
        $totalRooms = Room::where('property_id', $propertyId)->count();
        $occupiedRooms = Room::where('property_id', $propertyId)
            ->where('status', 'occupied')
            ->count();
        $occupancyRate = $totalRooms > 0 ? ($occupiedRooms / $totalRooms) * 100 : 0;

        // Check-ins/Check-outs today
        $checkInsToday = Reservation::where('property_id', $propertyId)
            ->where('check_in_date', $today)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->count();

        $checkOutsToday = Reservation::where('property_id', $propertyId)
            ->where('check_out_date', $today)
            ->whereIn('status', ['checked_in', 'checked_out'])
            ->count();

        // Revenue today
        $revenueToday = DB::table('payments')
            ->join('folios', 'payments.folio_id', '=', 'folios.id')
            ->join('reservations', 'folios.reservation_id', '=', 'reservations.id')
            ->where('reservations.property_id', $propertyId)
            ->whereDate('payments.created_at', $today)
            ->where('payments.type', 'payment')
            ->where('payments.status', 'completed')
            ->sum('payments.amount');

        // ADR (Average Daily Rate)
        $adr = DB::table('reservations')
            ->where('property_id', $propertyId)
            ->whereDate('check_in_date', $today)
            ->where('status', 'checked_in')
            ->avg('total_amount');

        // RevPAR
        $revpar = $occupancyRate > 0 ? ($adr * $occupancyRate) / 100 : 0;

        // Housekeeping status
        $housekeepingStatus = HousekeepingTask::where('property_id', $propertyId)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Maintenance open tickets
        $openMaintenance = MaintenanceTicket::where('property_id', $propertyId)
            ->whereIn('status', ['open', 'assigned', 'in_progress'])
            ->count();

        // Revenue by source (last 30 days)
        $revenueBySource = Reservation::where('property_id', $propertyId)
            ->where('check_in_date', '>=', $today->copy()->subDays(30))
            ->select('source', DB::raw('sum(total_amount) as revenue'))
            ->groupBy('source')
            ->get();

        return response()->json([
            'occupancy' => [
                'rate' => round($occupancyRate, 2),
                'occupied' => $occupiedRooms,
                'total' => $totalRooms,
            ],
            'today' => [
                'check_ins' => $checkInsToday,
                'check_outs' => $checkOutsToday,
                'revenue' => $revenueToday,
            ],
            'metrics' => [
                'adr' => round($adr ?? 0, 2),
                'revpar' => round($revpar, 2),
            ],
            'housekeeping' => $housekeepingStatus,
            'maintenance' => [
                'open_tickets' => $openMaintenance,
            ],
            'revenue_by_source' => $revenueBySource,
        ]);
    }
}
