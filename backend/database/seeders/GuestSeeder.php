<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();

        Guest::create([
            'property_id' => $property->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+1-555-0101',
            'nationality' => 'USA',
            'id_type' => 'passport',
            'id_number' => 'P123456789',
            'address' => '123 Guest Street',
            'city' => 'New York',
            'country' => 'USA',
        ]);

        Guest::create([
            'property_id' => $property->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '+1-555-0102',
            'nationality' => 'USA',
            'id_type' => 'national_id',
            'id_number' => 'ID987654321',
            'address' => '456 Visitor Avenue',
            'city' => 'Los Angeles',
            'country' => 'USA',
        ]);

        Guest::create([
            'property_id' => $property->id,
            'first_name' => 'Robert',
            'last_name' => 'Johnson',
            'email' => 'robert.j@example.com',
            'phone' => '+1-555-0103',
            'nationality' => 'UK',
            'id_type' => 'passport',
            'id_number' => 'GB123456',
            'address' => '789 Traveler Road',
            'city' => 'London',
            'country' => 'UK',
        ]);
    }
}
