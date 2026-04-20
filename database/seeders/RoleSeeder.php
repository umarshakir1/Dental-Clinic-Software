<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-dashboard',
            'manage-doctors', 'view-doctors',
            'manage-patients', 'view-patients',
            'manage-appointments', 'view-appointments',
            'manage-prescriptions', 'view-prescriptions',
            'manage-invoices', 'view-invoices',
            'manage-diseases', 'manage-treatments',
            'manage-settings',
            'view-reports',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $doctor = Role::firstOrCreate(['name' => 'doctor']);
        $doctor->syncPermissions([
            'view-dashboard', 'view-doctors', 'view-patients',
            'manage-appointments', 'view-appointments',
            'manage-prescriptions', 'view-prescriptions',
            'view-reports',
        ]);

        $receptionist = Role::firstOrCreate(['name' => 'receptionist']);
        $receptionist->syncPermissions([
            'view-dashboard', 'view-doctors', 'manage-patients',
            'view-patients', 'manage-appointments', 'view-appointments',
            'manage-invoices', 'view-invoices',
        ]);

        $accountant = Role::firstOrCreate(['name' => 'accountant']);
        $accountant->syncPermissions([
            'view-dashboard',
            'manage-invoices', 'view-invoices',
            'view-reports',
        ]);
    }
}
