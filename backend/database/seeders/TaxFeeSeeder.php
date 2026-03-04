<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TaxFee;

class TaxFeeSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();

        TaxFee::create([
            'property_id' => $property->id,
            'name' => 'VAT',
            'type' => 'tax',
            'rate' => 10.00,
            'is_percentage' => true,
            'is_inclusive' => false,
            'is_active' => true,
        ]);

        TaxFee::create([
            'property_id' => $property->id,
            'name' => 'City Tax',
            'type' => 'tax',
            'rate' => 5.00,
            'is_percentage' => true,
            'is_inclusive' => false,
            'is_active' => true,
        ]);

        TaxFee::create([
            'property_id' => $property->id,
            'name' => 'Service Charge',
            'type' => 'fee',
            'fixed_amount' => 500, // $5.00 in cents
            'is_percentage' => false,
            'is_inclusive' => false,
            'is_active' => true,
        ]);
    }
}
