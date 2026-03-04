<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReservationRequest;
use App\Http\Requests\Api\UpdateReservationRequest;
use App\Http\Requests\Api\CheckInRequest;
use App\Http\Requests\Api\CheckOutRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService,
        protected AuditLogService $auditLogService
    ) {
    }

    public function index(Request $request)
    {
        $query = Reservation::where('property_id', $request->user()->property_id)
            ->with(['guests', 'reservationRooms.room.roomType', 'ratePlan']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('check_in_date')) {
            $query->where('check_in_date', '>=', $request->check_in_date);
        }

        if ($request->has('check_out_date')) {
            $query->where('check_out_date', '<=', $request->check_out_date);
        }

        $reservations = $query->latest()->paginate(20);

        return ReservationResource::collection($reservations);
    }

    public function store(StoreReservationRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['property_id'] = $request->user()->property_id;

        $reservation = $this->reservationService->createReservation($data);

        $this->auditLogService->log(
            'reservation.created',
            $reservation,
            null,
            $reservation->toArray(),
            "Reservation {$reservation->confirmation_number} created"
        );

        return new ReservationResource($reservation->load(['guests', 'reservationRooms.room', 'folio']));
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);

        return new ReservationResource($reservation->load([
            'guests',
            'reservationRooms.room.roomType',
            'ratePlan',
            'folio.items',
            'folio.payments',
        ]));
    }

    public function update(UpdateReservationRequest $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $oldValues = $reservation->toArray();
        $reservation->update($request->validated());
        $newValues = $reservation->fresh()->toArray();

        $this->auditLogService->log(
            'reservation.updated',
            $reservation,
            $oldValues,
            $newValues,
            "Reservation {$reservation->confirmation_number} updated"
        );

        return new ReservationResource($reservation->load(['guests', 'reservationRooms.room', 'folio']));
    }

    public function checkIn(CheckInRequest $request, Reservation $reservation)
    {
        $this->authorize('checkIn', $reservation);

        $data = $request->validated();
        $data['processed_by'] = $request->user()->id;

        $reservation = $this->reservationService->checkIn($reservation, $data);

        $this->auditLogService->log(
            'reservation.checked_in',
            $reservation,
            null,
            $reservation->toArray(),
            "Reservation {$reservation->confirmation_number} checked in"
        );

        return new ReservationResource($reservation->load(['guests', 'reservationRooms.room', 'folio']));
    }

    public function checkOut(CheckOutRequest $request, Reservation $reservation)
    {
        $this->authorize('checkOut', $reservation);

        $data = $request->validated();
        $data['processed_by'] = $request->user()->id;

        $reservation = $this->reservationService->checkOut($reservation, $data);

        $this->auditLogService->log(
            'reservation.checked_out',
            $reservation,
            null,
            $reservation->toArray(),
            "Reservation {$reservation->confirmation_number} checked out"
        );

        return new ReservationResource($reservation->load(['guests', 'reservationRooms.room', 'folio']));
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        $this->authorize('cancel', $reservation);

        $oldValues = $reservation->toArray();
        $reservation->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->input('reason'),
            'cancelled_at' => now(),
            'cancelled_by' => $request->user()->id,
        ]);

        $this->auditLogService->log(
            'reservation.cancelled',
            $reservation,
            $oldValues,
            $reservation->toArray(),
            "Reservation {$reservation->confirmation_number} cancelled"
        );

        return new ReservationResource($reservation);
    }
}
