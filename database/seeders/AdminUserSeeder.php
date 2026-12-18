<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['NrkKry' => '1234567890'],
            [
                'name' => 'Administrator',
                'email' => 'admin@oremus.id',
                'password' => Hash::make('Admin123@'),
                'is_admin' => true,
                'is_active' => true,
            ]
        );
    }
}
