<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();

        RoomType::create([
            'property_id' => $property->id,
            'name' => 'Standard Room',
            'code' => 'STD',
            'description' => 'Comfortable standard room with all basic amenities',
            'max_occupancy' => 2,
            'base_price' => 10000, // $100.00 in cents
            'amenities' => ['TV', 'WiFi', 'AC', 'Mini Bar'],
            'size_sqm' => 25,
            'is_active' => true,
        ]);

        RoomType::create([
            'property_id' => $property->id,
            'name' => 'Deluxe Room',
            'code' => 'DLX',
            'description' => 'Spacious deluxe room with premium amenities',
            'max_occupancy' => 3,
            'base_price' => 15000, // $150.00 in cents
            'amenities' => ['TV', 'WiFi', 'AC', 'Mini Bar', 'Balcony', 'Room Service'],
            'size_sqm' => 35,
            'is_active' => true,
        ]);

        RoomType::create([
            'property_id' => $property->id,
            'name' => 'Suite',
            'code' => 'SUITE',
            'description' => 'Luxurious suite with separate living area',
            'max_occupancy' => 4,
            'base_price' => 25000, // $250.00 in cents
            'amenities' => ['TV', 'WiFi', 'AC', 'Mini Bar', 'Balcony', 'Room Service', 'Jacuzzi', 'Kitchenette'],
            'size_sqm' => 60,
            'is_active' => true,
        ]);
    }
}
