<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Folio;
use App\Models\FolioItem;
use App\Models\RatePlan;
use App\Models\TaxFee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReservationService
{
    public function checkAvailability($propertyId, $checkIn, $checkOut, $roomTypeId = null, $adults = 1)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);

        $query = Room::where('property_id', $propertyId)
            ->where('status', 'available');

        if ($roomTypeId) {
            $query->where('room_type_id', $roomTypeId);
        }

        $rooms = $query->get();

        $availableRooms = $rooms->filter(function ($room) use ($checkIn, $checkOut) {
            return $room->isAvailable($checkIn, $checkOut);
        });

        $grouped = $availableRooms->groupBy('room_type_id');

        $result = [];
        foreach ($grouped as $typeId => $typeRooms) {
            $roomType = RoomType::find($typeId);
            if ($roomType && $roomType->max_occupancy >= $adults) {
                $result[] = [
                    'room_type_id' => $typeId,
                    'room_type' => $roomType,
                    'available_count' => $typeRooms->count(),
                    'rooms' => $typeRooms,
                ];
            }
        }

        return $result;
    }

    public function calculatePrice($propertyId, $roomTypeId, $checkIn, $checkOut, $ratePlanId = null, $overrideRate = null)
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);
        $nights = $checkIn->diffInDays($checkOut);

        $roomType = RoomType::findOrFail($roomTypeId);
        $baseRate = $overrideRate ?? $roomType->base_price;

        if ($ratePlanId) {
            $ratePlan = RatePlan::findOrFail($ratePlanId);
            $rate = $ratePlan->getRateForRoomType($roomTypeId, $checkIn);
            if ($rate > 0) {
                $baseRate = $rate;
            }
            if ($ratePlan->discount_percentage) {
                $baseRate = $baseRate * (1 - ($ratePlan->discount_percentage / 100));
            }
        }

        $subtotal = $baseRate * $nights;

        $taxesFees = TaxFee::where('property_id', $propertyId)
            ->where('is_active', true)
            ->get();

        $taxes = [];
        $totalTax = 0;

        foreach ($taxesFees as $tax) {
            if ($tax->is_inclusive) {
                continue; // Already included in price
            }
            $amount = $tax->calculate($subtotal);
            $taxes[] = [
                'id' => $tax->id,
                'name' => $tax->name,
                'amount' => $amount,
            ];
            $totalTax += $amount;
        }

        $total = $subtotal + $totalTax;

        return [
            'nights' => $nights,
            'rate_per_night' => (int) round($baseRate),
            'subtotal' => (int) round($subtotal),
            'taxes' => $taxes,
            'total_tax' => (int) round($totalTax),
            'total' => (int) round($total),
        ];
    }

    public function createReservation(array $data)
    {
        return DB::transaction(function () use ($data) {
            $pricing = $this->calculatePrice(
                $data['property_id'],
                $data['room_type_id'],
                $data['check_in_date'],
                $data['check_out_date'],
                $data['rate_plan_id'] ?? null,
                $data['override_rate'] ?? null
            );

            $reservation = Reservation::create([
                'property_id' => $data['property_id'],
                'status' => $data['status'] ?? 'confirmed',
                'source' => $data['source'] ?? 'walk_in',
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'adults' => $data['adults'] ?? 1,
                'children' => $data['children'] ?? 0,
                'total_nights' => $pricing['nights'],
                'total_amount' => $pricing['total'],
                'rate_plan_id' => $data['rate_plan_id'] ?? null,
                'special_requests' => $data['special_requests'] ?? null,
                'is_group_booking' => $data['is_group_booking'] ?? false,
                'group_name' => $data['group_name'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $data['created_by'],
            ]);

            // Assign rooms if provided
            if (isset($data['room_ids']) && is_array($data['room_ids'])) {
                foreach ($data['room_ids'] as $roomId) {
                    $room = Room::findOrFail($roomId);
                    $reservation->reservationRooms()->create([
                        'room_id' => $roomId,
                        'room_type_id' => $room->room_type_id,
                        'rate_per_night' => $pricing['rate_per_night'],
                        'total_amount' => $pricing['total'],
                    ]);
                }
            } else {
                // Just room type, no specific room assigned yet
                $reservation->reservationRooms()->create([
                    'room_type_id' => $data['room_type_id'],
                    'rate_per_night' => $pricing['rate_per_night'],
                    'total_amount' => $pricing['total'],
                ]);
            }

            // Attach guests
            if (isset($data['guest_ids']) && is_array($data['guest_ids'])) {
                foreach ($data['guest_ids'] as $index => $guestId) {
                    $reservation->guests()->attach($guestId, [
                        'is_primary' => $index === 0,
                    ]);
                }
            }

            // Create folio
            $folio = Folio::create([
                'reservation_id' => $reservation->id,
            ]);

            // Add room charges to folio
            FolioItem::create([
                'folio_id' => $folio->id,
                'type' => 'room_charge',
                'description' => "Room charge for {$pricing['nights']} nights",
                'transaction_date' => $data['check_in_date'],
                'quantity' => $pricing['nights'],
                'unit_price' => $pricing['rate_per_night'],
                'total_amount' => $pricing['subtotal'],
                'created_by' => $data['created_by'],
            ]);

            // Add taxes
            foreach ($pricing['taxes'] as $tax) {
                FolioItem::create([
                    'folio_id' => $folio->id,
                    'type' => 'tax',
                    'description' => $tax['name'],
                    'transaction_date' => $data['check_in_date'],
                    'quantity' => 1,
                    'unit_price' => $tax['amount'],
                    'total_amount' => $tax['amount'],
                    'created_by' => $data['created_by'],
                ]);
            }

            $folio->updateBalance();

            $reservation->load(['guests', 'reservationRooms.room', 'folio']);

            return $reservation;
        });
    }

    public function checkIn(Reservation $reservation, array $data)
    {
        return DB::transaction(function () use ($reservation, $data) {
            if ($reservation->status !== 'confirmed') {
                throw new \Exception('Reservation must be confirmed to check in');
            }

            $reservation->status = 'checked_in';
            $reservation->save();

            // Assign rooms if provided
            if (isset($data['room_ids']) && is_array($data['room_ids'])) {
                foreach ($reservation->reservationRooms as $resRoom) {
                    if ($resRoom->room_id) {
                        continue; // Already assigned
                    }
                    if (!empty($data['room_ids'])) {
                        $roomId = array_shift($data['room_ids']);
                        $room = Room::findOrFail($roomId);
                        $resRoom->room_id = $roomId;
                        $resRoom->save();
                        $room->status = 'occupied';
                        $room->housekeeping_status = 'dirty';
                        $room->save();
                    }
                }
            }

            // Capture deposit if provided
            if (isset($data['deposit_amount']) && $data['deposit_amount'] > 0) {
                $payment = $reservation->folio->payments()->create([
                    'type' => 'deposit',
                    'method' => $data['deposit_method'] ?? 'cash',
                    'amount' => $data['deposit_amount'],
                    'status' => 'completed',
                    'processed_by' => $data['processed_by'],
                ]);
                $reservation->folio->updateBalance();
            }

            $reservation->load(['guests', 'reservationRooms.room', 'folio']);

            return $reservation;
        });
    }

    public function checkOut(Reservation $reservation, array $data)
    {
        return DB::transaction(function () use ($reservation, $data) {
            if ($reservation->status !== 'checked_in') {
                throw new \Exception('Reservation must be checked in to check out');
            }

            $reservation->status = 'checked_out';
            $reservation->save();

            // Release rooms
            foreach ($reservation->reservationRooms as $resRoom) {
                if ($resRoom->room) {
                    $room = $resRoom->room;
                    $room->status = 'available';
                    $room->housekeeping_status = 'dirty';
                    $room->save();
                }
            }

            // Process final payment if needed
            if (isset($data['payment_amount']) && $data['payment_amount'] > 0) {
                $payment = $reservation->folio->payments()->create([
                    'type' => 'payment',
                    'method' => $data['payment_method'] ?? 'cash',
                    'amount' => $data['payment_amount'],
                    'status' => 'completed',
                    'processed_by' => $data['processed_by'],
                ]);
            }

            $reservation->folio->updateBalance();
            $reservation->folio->status = 'closed';
            $reservation->folio->save();

            $reservation->load(['guests', 'reservationRooms.room', 'folio']);

            return $reservation;
        });
    }
}
