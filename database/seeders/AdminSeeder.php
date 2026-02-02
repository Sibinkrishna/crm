<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        /** ==============================
         *  GUARD NAME
         * ============================== */
        $guard = 'admin';

        /** ==============================
         *  PERMISSIONS LIST
         * ============================== */
        $permissions = [
            // Admin management
            'admin.create',
            'admin.view',
            'admin.edit',
            'admin.delete',

            // User management
            'user.create',
            'user.view',
            'user.edit',
            'user.delete',

            // Roles & permissions
            'role.create',
            'role.view',
            'role.edit',
            'role.delete',
        ];

        /** ==============================
         *  CREATE PERMISSIONS
         * ============================== */
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => $guard,
            ]);
        }

        /** ==============================
         *  CREATE SUPER ADMIN ROLE
         * ============================== */
        $superAdminRole = Role::firstOrCreate([
            'name'       => 'SUPER ADMIN',
            'guard_name' => $guard,
        ]);

        // Assign all permissions
        $superAdminRole->syncPermissions(Permission::where('guard_name', $guard)->get());

        /** ==============================
         *  CREATE SUPER ADMIN USER
         * ============================== */
        $admin = Admin::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'       => 'Super Admin',
                'username'   => 'superadmin',
                'password'   => Hash::make('Admin@123'),
                'is_active'  => true,
            ]
        );

        /** ==============================
         *  ASSIGN ROLE
         * ============================== */
        if (!$admin->hasRole('SUPER ADMIN')) {
            $admin->assignRole($superAdminRole);
        }
    }
}
