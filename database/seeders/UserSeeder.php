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
            ['email' => 'admin@library.test'],
            [
                'name' => 'Alice Anderson',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'officer1@library.test'],
            [
                'name' => 'Brian Carter',
                'password' => Hash::make('password'),
                'role' => 'officer',
            ]
        );

        User::updateOrCreate(
            ['email' => 'officer2@library.test'],
            [
                'name' => 'Carol Davis',
                'password' => Hash::make('password'),
                'role' => 'officer',
            ]
        );
    }
}
