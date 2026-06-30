<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@spksmartphone.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@spksmartphone.com',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'demo@spksmartphone.com'],
            [
                'name'     => 'Demo User',
                'email'    => 'demo@spksmartphone.com',
                'password' => Hash::make('password'),
            ]
        );
    }
}
