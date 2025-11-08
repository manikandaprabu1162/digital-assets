<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Create Roles
        $roles = [
            'user',
            'creator',
            'admin',
            'superadmin'
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'name' => $role,
                'guard_name' => 'web'
            ]);
        }

        // 2️⃣ Default Permissions (Add more based on your project)
        $permissions = [
            'view posts',
            'create posts',
            'edit posts',
            'delete posts',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 3️⃣ Give All Permissions to SuperAdmin
        $superAdminRole = Role::where('name', 'superadmin')->first();
        $allPermissions = Permission::all();
        
        // Using query builder to insert the relationships
        $rolePermissions = [];
        foreach ($allPermissions as $permission) {
            $rolePermissions[] = [
                'permission_id' => $permission->id,
                'role_id' => $superAdminRole->id
            ];
        }
        
        if (!empty($rolePermissions)) {
            \DB::table('role_has_permissions')->insert($rolePermissions);
        }

        // 4️⃣ Optional: Assign SuperAdmin role to the first registered user
        $firstUser = User::first();
        if ($firstUser) {
            $firstUser->assignRole('superadmin');
        }
    }
}
