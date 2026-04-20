<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage admin area',
            'manage store area',
            'manage catalog',
            'manage pricing',
            'manage inventory',
            'manage orders',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $seller = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);

        $admin->syncPermissions(Permission::all());
        $seller->syncPermissions(['manage store area', 'manage orders']);
    }
}
