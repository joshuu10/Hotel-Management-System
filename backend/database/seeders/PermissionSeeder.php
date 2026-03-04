<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Reservations
            'reservation.create',
            'reservation.view',
            'reservation.update',
            'reservation.cancel',
            'reservation.override_rate',
            
            // Check-in/out
            'checkin.perform',
            'checkout.perform',
            
            // Folio & Payments
            'folio.view',
            'folio.adjust',
            'payment.record',
            'refund.process',
            'refund.approve',
            
            // Housekeeping
            'housekeeping.view',
            'housekeeping.assign',
            'housekeeping.update',
            
            // Maintenance
            'maintenance.create',
            'maintenance.view',
            'maintenance.assign',
            'maintenance.update',
            
            // Reports
            'reports.view',
            'exports.download',
            
            // Admin
            'users.manage',
            'roles.manage',
            'property.manage',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $superAdmin = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdmin->givePermissionTo(Permission::all());

        $hotelAdmin = Role::create(['name' => 'Hotel Admin', 'guard_name' => 'web']);
        $hotelAdmin->givePermissionTo([
            'reservation.create', 'reservation.view', 'reservation.update', 'reservation.cancel',
            'checkin.perform', 'checkout.perform',
            'folio.view', 'folio.adjust', 'payment.record', 'refund.process', 'refund.approve',
            'housekeeping.view', 'housekeeping.assign', 'housekeeping.update',
            'maintenance.create', 'maintenance.view', 'maintenance.assign', 'maintenance.update',
            'reports.view', 'exports.download',
            'users.manage', 'roles.manage', 'settings.manage',
        ]);

        $frontDesk = Role::create(['name' => 'Front Desk', 'guard_name' => 'web']);
        $frontDesk->givePermissionTo([
            'reservation.create', 'reservation.view', 'reservation.update',
            'checkin.perform', 'checkout.perform',
            'folio.view', 'payment.record',
        ]);

        $reservationsAgent = Role::create(['name' => 'Reservations Agent', 'guard_name' => 'web']);
        $reservationsAgent->givePermissionTo([
            'reservation.create', 'reservation.view', 'reservation.update', 'reservation.cancel',
            'folio.view',
        ]);

        $housekeepingSupervisor = Role::create(['name' => 'Housekeeping Supervisor', 'guard_name' => 'web']);
        $housekeepingSupervisor->givePermissionTo([
            'housekeeping.view', 'housekeeping.assign', 'housekeeping.update',
            'reports.view',
        ]);

        $housekeepingStaff = Role::create(['name' => 'Housekeeping Staff', 'guard_name' => 'web']);
        $housekeepingStaff->givePermissionTo([
            'housekeeping.view', 'housekeeping.update',
        ]);

        $maintenanceManager = Role::create(['name' => 'Maintenance Manager', 'guard_name' => 'web']);
        $maintenanceManager->givePermissionTo([
            'maintenance.create', 'maintenance.view', 'maintenance.assign', 'maintenance.update',
            'reports.view',
        ]);

        $maintenanceStaff = Role::create(['name' => 'Maintenance Staff', 'guard_name' => 'web']);
        $maintenanceStaff->givePermissionTo([
            'maintenance.view', 'maintenance.update',
        ]);

        $accountant = Role::create(['name' => 'Accountant', 'guard_name' => 'web']);
        $accountant->givePermissionTo([
            'folio.view', 'payment.record', 'refund.process',
            'reports.view', 'exports.download',
        ]);

        $manager = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
        $manager->givePermissionTo([
            'reservation.view', 'reservation.update', 'reservation.override_rate',
            'folio.view', 'refund.approve',
            'reports.view', 'exports.download',
        ]);
    }
}
