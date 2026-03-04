<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RatePlan;
use App\Models\RateRule;
use App\Models\RoomType;

class RatePlanSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();
        $roomTypes = RoomType::all();

        // BAR (Best Available Rate)
        $bar = RatePlan::create([
            'property_id' => $property->id,
            'name' => 'Best Available Rate',
            'code' => 'BAR',
            'type' => 'bar',
            'base_rate' => 0, // Will use room type base price
            'is_active' => true,
        ]);

        // Corporate Rate (10% discount)
        $corporate = RatePlan::create([
            'property_id' => $property->id,
            'name' => 'Corporate Rate',
            'code' => 'CORP',
            'type' => 'corporate',
            'base_rate' => 0,
            'discount_percentage' => 10,
            'is_active' => true,
        ]);

        // Weekend Rate (20% premium)
        $weekend = RatePlan::create([
            'property_id' => $property->id,
            'name' => 'Weekend Rate',
            'code' => 'WKD',
            'type' => 'weekend',
            'base_rate' => 0,
            'applicable_days' => [5, 6], // Friday, Saturday
            'is_active' => true,
        ]);

        // Create rate rules for each room type
        foreach ($roomTypes as $roomType) {
            // BAR uses base price
            RateRule::create([
                'rate_plan_id' => $bar->id,
                'room_type_id' => $roomType->id,
                'rate' => $roomType->base_price,
            ]);

            // Corporate: 10% off base
            RateRule::create([
                'rate_plan_id' => $corporate->id,
                'room_type_id' => $roomType->id,
                'rate' => (int)($roomType->base_price * 0.9),
            ]);

            // Weekend: 20% premium
            RateRule::create([
                'rate_plan_id' => $weekend->id,
                'room_type_id' => $roomType->id,
                'rate' => (int)($roomType->base_price * 1.2),
            ]);
        }
    }
}
