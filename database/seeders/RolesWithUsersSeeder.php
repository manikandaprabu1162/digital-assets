<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class RolesWithUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Use existing roles
        // Create sample users for each role
        $usersData = [
            [
                'name' => 'Super Admin User',
                'email' => 'superadmin@example.com',
                'role' => 'superadmin',
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Creator User',
                'email' => 'creator@example.com',
                'role' => 'creator',
            ],
            [
                'name' => 'Normal User',
                'email' => 'user@example.com',
                'role' => 'user',
            ],
        ];

        foreach ($usersData as $data) {
            // Create the user
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'id' => Str::uuid()->toString(),
                    'name' => $data['name'],
                    'password' => Hash::make('password'), // default password
                ]
            );

            // Find the role
            $role = Role::where('name', $data['role'])->first();
            
            // Directly insert the role assignment
            if ($role) {
                \DB::table('model_has_roles')->insert([
                    'role_id' => $role->id,
                    'model_type' => User::class,
                    'model_id' => $user->id
                ]);
            }
        }
    }
}
