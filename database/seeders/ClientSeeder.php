<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use Illuminate\Support\Facades\Hash;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Client::create([
            'titulaire' => 'John Doe',
            'nci' => '1234567890123',
            'email' => 'john.doe@example.com',
            'telephone' => '771234567',
            'password' => Hash::make('Password123!'),
            'code_auth' => '123456'
        ]);

        // Créer quelques clients supplémentaires pour les tests
        Client::create([
            'titulaire' => 'Jane Doe',
            'nci' => '9876543210987',
            'email' => 'jane.doe@example.com',
            'telephone' => '772345678',
            'password' => Hash::make('Password123!'),
            'code_auth' => '654321'
        ]);
    }
}