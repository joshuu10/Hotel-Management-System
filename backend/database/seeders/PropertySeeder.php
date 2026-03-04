<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\Branding;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $property = Property::create([
            'name' => 'Grand Hotel',
            'code' => 'GH001',
            'address' => '123 Main Street',
            'city' => 'New York',
            'country' => 'USA',
            'phone' => '+1-555-0100',
            'email' => 'info@grandhotel.com',
            'timezone' => 'America/New_York',
            'currency' => 'USD',
            'tax_id' => 'TAX-123456',
            'is_active' => true,
        ]);

        Branding::create([
            'property_id' => $property->id,
            'primary_color' => '#1976d2',
        ]);
    }
}
