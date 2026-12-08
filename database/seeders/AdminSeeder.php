<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();

        User::firstOrCreate(
            [
                'email' => 'admin@skillmate.com',
            ],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrator',
                'password' => env('ADMIN_DEFAULT_PASSWORD', 'change-this-password'),
                'status' => 'active',
            ]
        );
    }
}
