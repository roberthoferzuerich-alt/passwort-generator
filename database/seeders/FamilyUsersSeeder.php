<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FamilyUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'robert@heimnetz.local'],
            [
                'name' => 'Robert',
                'password' => Hash::make('Robert-2026!'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'annemarie@heimnetz.local'],
            [
                'name' => 'Annemarie',
                'password' => Hash::make('Sonne-2026!'),
            ]
        );
    }
}
