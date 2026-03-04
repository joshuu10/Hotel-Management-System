<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomType;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();
        $roomTypes = RoomType::all();

        // Create 10 Standard Rooms (101-110)
        $standardType = $roomTypes->where('code', 'STD')->first();
        for ($i = 101; $i <= 110; $i++) {
            Room::create([
                'property_id' => $property->id,
                'room_type_id' => $standardType->id,
                'number' => (string)$i,
                'floor' => '1',
                'status' => 'available',
                'housekeeping_status' => 'clean',
            ]);
        }

        // Create 8 Deluxe Rooms (201-208)
        $deluxeType = $roomTypes->where('code', 'DLX')->first();
        for ($i = 201; $i <= 208; $i++) {
            Room::create([
                'property_id' => $property->id,
                'room_type_id' => $deluxeType->id,
                'number' => (string)$i,
                'floor' => '2',
                'status' => 'available',
                'housekeeping_status' => 'clean',
            ]);
        }

        // Create 4 Suites (301-304)
        $suiteType = $roomTypes->where('code', 'SUITE')->first();
        for ($i = 301; $i <= 304; $i++) {
            Room::create([
                'property_id' => $property->id,
                'room_type_id' => $suiteType->id,
                'number' => (string)$i,
                'floor' => '3',
                'status' => 'available',
                'housekeeping_status' => 'clean',
            ]);
        }
    }
}
