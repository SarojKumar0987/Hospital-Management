<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage-users',
            'manage-doctors',
            'manage-patients',
            'manage-appointments',
            'manage-departments',
            'manage-billing',
            'manage-records',
            'view-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        Role::create(['name' => 'admin'])->givePermissionTo(Permission::all());
        Role::create(['name' => 'doctor'])->givePermissionTo(['manage-appointments', 'manage-records', 'manage-patients']);
        Role::create(['name' => 'receptionist'])->givePermissionTo(['manage-appointments', 'manage-patients', 'manage-billing']);
        Role::create(['name' => 'patient']);
    }
}
