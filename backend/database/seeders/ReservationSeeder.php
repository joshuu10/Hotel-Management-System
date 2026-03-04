<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Guest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\RatePlan;
use App\Models\Folio;
use App\Models\FolioItem;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();
        $admin = \App\Models\User::where('email', 'admin@hotel.com')->first();
        $guests = Guest::all();
        $rooms = Room::all();
        $roomTypes = RoomType::all();
        $ratePlan = RatePlan::where('code', 'BAR')->first();

        // Create a past reservation (checked out)
        $pastReservation = Reservation::create([
            'property_id' => $property->id,
            'status' => 'checked_out',
            'source' => 'website',
            'check_in_date' => Carbon::now()->subDays(5),
            'check_out_date' => Carbon::now()->subDays(2),
            'adults' => 2,
            'children' => 0,
            'total_nights' => 3,
            'total_amount' => 33000, // $330.00
            'paid_amount' => 33000,
            'balance' => 0,
            'rate_plan_id' => $ratePlan->id,
            'created_by' => $admin->id,
        ]);

        $pastReservation->guests()->attach($guests[0]->id, ['is_primary' => true]);
        $pastRoom = $rooms->where('number', '101')->first();
        ReservationRoom::create([
            'reservation_id' => $pastReservation->id,
            'room_id' => $pastRoom->id,
            'room_type_id' => $pastRoom->room_type_id,
            'rate_per_night' => 10000,
            'total_amount' => 30000,
        ]);

        $pastFolio = Folio::create([
            'reservation_id' => $pastReservation->id,
            'status' => 'settled',
            'total_charges' => 33000,
            'total_payments' => 33000,
            'balance' => 0,
        ]);

        // Create current reservation (checked in)
        $currentReservation = Reservation::create([
            'property_id' => $property->id,
            'status' => 'checked_in',
            'source' => 'walk_in',
            'check_in_date' => Carbon::now()->subDay(),
            'check_out_date' => Carbon::now()->addDays(2),
            'adults' => 2,
            'children' => 1,
            'total_nights' => 3,
            'total_amount' => 49500, // $495.00
            'paid_amount' => 20000, // Deposit
            'balance' => 29500,
            'rate_plan_id' => $ratePlan->id,
            'created_by' => $admin->id,
        ]);

        $currentReservation->guests()->attach($guests[1]->id, ['is_primary' => true]);
        $currentRoom = $rooms->where('number', '201')->first();
        $currentRoom->status = 'occupied';
        $currentRoom->save();
        ReservationRoom::create([
            'reservation_id' => $currentReservation->id,
            'room_id' => $currentRoom->id,
            'room_type_id' => $currentRoom->room_type_id,
            'rate_per_night' => 15000,
            'total_amount' => 45000,
        ]);

        $currentFolio = Folio::create([
            'reservation_id' => $currentReservation->id,
            'status' => 'open',
            'total_charges' => 49500,
            'total_payments' => 20000,
            'balance' => 29500,
        ]);

        FolioItem::create([
            'folio_id' => $currentFolio->id,
            'type' => 'room_charge',
            'description' => 'Room charge for 3 nights',
            'transaction_date' => Carbon::now()->subDay(),
            'quantity' => 3,
            'unit_price' => 15000,
            'total_amount' => 45000,
            'created_by' => $admin->id,
        ]);

        // Create future reservation (confirmed)
        $futureReservation = Reservation::create([
            'property_id' => $property->id,
            'status' => 'confirmed',
            'source' => 'ota',
            'check_in_date' => Carbon::now()->addDays(3),
            'check_out_date' => Carbon::now()->addDays(6),
            'adults' => 2,
            'children' => 0,
            'total_nights' => 3,
            'total_amount' => 33000,
            'paid_amount' => 0,
            'balance' => 33000,
            'rate_plan_id' => $ratePlan->id,
            'created_by' => $admin->id,
        ]);

        $futureReservation->guests()->attach($guests[2]->id, ['is_primary' => true]);
        $futureRoom = $rooms->where('number', '102')->first();
        ReservationRoom::create([
            'reservation_id' => $futureReservation->id,
            'room_id' => $futureRoom->id,
            'room_type_id' => $futureRoom->room_type_id,
            'rate_per_night' => 10000,
            'total_amount' => 30000,
        ]);

        $futureFolio = Folio::create([
            'reservation_id' => $futureReservation->id,
            'status' => 'open',
            'total_charges' => 33000,
            'total_payments' => 0,
            'balance' => 33000,
        ]);
    }
}
