<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $role = Role::firstOrCreate(['name' => 'admin']);

        $user = User::firstOrCreate(
            ['email' => 'adminmitra@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('adminsauri2026'),
            ]
        );

        if (!$user->hasRole('admin')) {
            $user->assignRole($role);
        }
    }
}
