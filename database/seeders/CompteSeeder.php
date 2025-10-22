<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer 3 comptes pour chaque client valide (id > 0)
        \App\Models\User::where('role', 'client')->where('id', '>', 0)->each(function ($user) {
            \App\Models\Compte::factory(3)->create([
                'user_id' => $user->id,
                'titulaireCompte' => $user->nom . ' ' . $user->prenom
            ]);
        });
    }
}
