<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $property = \App\Models\Property::first();

        // Super Admin (no property)
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@hotel.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('Super Admin');

        // Hotel Admin
        $hotelAdmin = User::create([
            'property_id' => $property->id,
            'name' => 'Hotel Admin',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Administration',
            'is_active' => true,
        ]);
        $hotelAdmin->assignRole('Hotel Admin');

        // Front Desk
        $frontDesk = User::create([
            'property_id' => $property->id,
            'name' => 'Front Desk User',
            'email' => 'frontdesk@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Front Office',
            'is_active' => true,
        ]);
        $frontDesk->assignRole('Front Desk');

        // Reservations Agent
        $resAgent = User::create([
            'property_id' => $property->id,
            'name' => 'Reservations Agent',
            'email' => 'reservations@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Reservations',
            'is_active' => true,
        ]);
        $resAgent->assignRole('Reservations Agent');

        // Housekeeping Supervisor
        $hkSupervisor = User::create([
            'property_id' => $property->id,
            'name' => 'Housekeeping Supervisor',
            'email' => 'hk.supervisor@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Housekeeping',
            'is_active' => true,
        ]);
        $hkSupervisor->assignRole('Housekeeping Supervisor');

        // Housekeeping Staff
        $hkStaff = User::create([
            'property_id' => $property->id,
            'name' => 'Housekeeping Staff',
            'email' => 'hk.staff@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Housekeeping',
            'is_active' => true,
        ]);
        $hkStaff->assignRole('Housekeeping Staff');

        // Maintenance Manager
        $maintManager = User::create([
            'property_id' => $property->id,
            'name' => 'Maintenance Manager',
            'email' => 'maintenance.manager@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Maintenance',
            'is_active' => true,
        ]);
        $maintManager->assignRole('Maintenance Manager');

        // Maintenance Staff
        $maintStaff = User::create([
            'property_id' => $property->id,
            'name' => 'Maintenance Staff',
            'email' => 'maintenance.staff@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Maintenance',
            'is_active' => true,
        ]);
        $maintStaff->assignRole('Maintenance Staff');

        // Accountant
        $accountant = User::create([
            'property_id' => $property->id,
            'name' => 'Accountant',
            'email' => 'accountant@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Finance',
            'is_active' => true,
        ]);
        $accountant->assignRole('Accountant');

        // Manager
        $manager = User::create([
            'property_id' => $property->id,
            'name' => 'General Manager',
            'email' => 'manager@hotel.com',
            'password' => Hash::make('password'),
            'department' => 'Management',
            'is_active' => true,
        ]);
        $manager->assignRole('Manager');
    }
}
