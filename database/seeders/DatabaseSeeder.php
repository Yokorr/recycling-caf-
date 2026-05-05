<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Parametre;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // On crée la jauge par défaut (ex: 50 places max par créneau/jour)
        Parametre::firstOrCreate(
            ['cle' => 'capacite_maximale_jour'],
            ['valeur' => '20']
        );
        
        // Tu pourras ajouter d'autres variables globales ici plus tard
    }
}
