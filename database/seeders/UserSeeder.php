<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un admin
        \App\Models\User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'System',
            'email' => 'admin@banque.com',
            'role' => 'admin'
        ]);

        // Créer 10 clients
        \App\Models\User::factory(10)->create([
            'role' => 'client'
        ]);
    }
}
