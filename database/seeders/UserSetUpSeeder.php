<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSetUpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach(Role::ROLES as $role) {
            $roleCreated = Role::create($role);
            if ($role['name'] === 'superadmin') {
                $user = User::create([
                    'full_name' => 'Admin admin',
                    'email' => 'admin@admin.com',
                    'username' => 'admin',
                    'password' => Hash::make('password'),
                ]);

                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $roleCreated->id,
                ]);
            }
        }

    }
}
