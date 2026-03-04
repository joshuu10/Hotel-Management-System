<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            PropertySeeder::class,
            UserSeeder::class,
            RoomTypeSeeder::class,
            RoomSeeder::class,
            RatePlanSeeder::class,
            TaxFeeSeeder::class,
            GuestSeeder::class,
            ReservationSeeder::class,
        ]);
    }
}
