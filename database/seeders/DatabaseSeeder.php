<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Crée un compte admin et un compte utilisateur de test.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Admin',
                'phone' => '00000000',
                'usertype' => 'admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@hotel.com'],
            [
                'name' => 'Utilisateur',
                'phone' => '11111111',
                'usertype' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
