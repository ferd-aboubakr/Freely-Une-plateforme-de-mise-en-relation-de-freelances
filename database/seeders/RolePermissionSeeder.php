<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'manage users',
            'view all missions',
            'create mission',
            'edit own missions',
            'delete own missions',
            'view missions',
            'apply to mission',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $clientRole = Role::firstOrCreate(['name' => 'Client']);
        $freelanceRole = Role::firstOrCreate(['name' => 'Freelance']);

        // Admin permissions
        $adminRole->givePermissionTo(['manage users', 'view all missions']);

        // Client permissions
        $clientRole->givePermissionTo(['create mission', 'edit own missions', 'delete own missions', 'view missions']);

        // Freelance permissions
        $freelanceRole->givePermissionTo(['view missions', 'apply to mission']);
    }
}
