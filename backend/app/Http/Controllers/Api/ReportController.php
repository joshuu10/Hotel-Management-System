<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\Folio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OccupancyReportExport;
use App\Exports\RevenueReportExport;

class ReportController extends Controller
{
    public function occupancy(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);
        
        $propertyId = $request->user()->property_id;
        $from = $request->from;
        $to = $request->to;
        
        $occupancy = Reservation::where('property_id', $propertyId)
            ->whereBetween('check_in_date', [$from, $to])
            ->select(
                DB::raw('DATE(check_in_date) as date'),
                DB::raw('COUNT(*) as reservations'),
                DB::raw('SUM(total_nights) as room_nights'),
                DB::raw('AVG(total_amount / total_nights) as adr')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return response()->json($occupancy);
    }

    public function revenue(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);
        
        $propertyId = $request->user()->property_id;
        $from = $request->from;
        $to = $request->to;
        
        $revenue = Payment::join('folios', 'payments.folio_id', '=', 'folios.id')
            ->join('reservations', 'folios.reservation_id', '=', 'reservations.id')
            ->where('reservations.property_id', $propertyId)
            ->whereBetween('payments.created_at', [$from, $to])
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
        
        return response()->json($revenue);
    }

    public function payments(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);
        
        $propertyId = $request->user()->property_id;
        $from = $request->from;
        $to = $request->to;
        
        $payments = Payment::join('folios', 'payments.folio_id', '=', 'folios.id')
            ->join('reservations', 'folios.reservation_id', '=', 'reservations.id')
            ->where('reservations.property_id', $propertyId)
            ->whereBetween('payments.created_at', [$from, $to])
            ->select(
                'payments.method',
                DB::raw('SUM(payments.amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('payments.method')
            ->get();
        
        return response()->json($payments);
    }

    public function noShows(Request $request)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);
        
        $propertyId = $request->user()->property_id;
        
        $noShows = Reservation::where('property_id', $propertyId)
            ->where('status', 'no_show')
            ->whereBetween('check_in_date', [$request->from, $request->to])
            ->with(['guests', 'ratePlan'])
            ->get();
        
        return response()->json($noShows);
    }

    public function guestLedger(Request $request)
    {
        $request->validate([
            'guest_id' => 'required|exists:guests,id',
        ]);
        
        $guest = \App\Models\Guest::findOrFail($request->guest_id);
        
        $reservations = Reservation::whereHas('guests', function ($query) use ($guest) {
            $query->where('guests.id', $guest->id);
        })
            ->with(['folio.items', 'folio.payments'])
            ->get();
        
        return response()->json([
            'guest' => $guest,
            'reservations' => $reservations,
        ]);
    }

    public function export(Request $request, $type)
    {
        $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after:from',
        ]);
        
        switch ($type) {
            case 'occupancy':
                return Excel::download(
                    new OccupancyReportExport($request->user()->property_id, $request->from, $request->to),
                    "occupancy_report_{$request->from}_{$request->to}.xlsx"
                );
            case 'revenue':
                return Excel::download(
                    new RevenueReportExport($request->user()->property_id, $request->from, $request->to),
                    "revenue_report_{$request->from}_{$request->to}.xlsx"
                );
            default:
                return response()->json(['message' => 'Invalid export type'], 400);
        }
    }
}
