<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voiture;

class VoitureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Voiture::create(['immatriculation' => 'ABC123', 'modele' => 'Model A', 'couleur' => 'Red', 'marque' => 'Brand X']);
        Voiture::create(['immatriculation' => 'DEF456', 'modele' => 'Model B', 'couleur' => 'Blue', 'marque' => 'Brand Y']);
        Voiture::create(['immatriculation' => 'GHI789', 'modele' => 'Model C', 'couleur' => 'Green', 'marque' => 'Brand Z']);
        Voiture::create(['immatriculation' => 'JKL012', 'modele' => 'Model D', 'couleur' => 'Black', 'marque' => 'Brand W']);
        Voiture::create(['immatriculation' => 'MNO345', 'modele' => 'Model E', 'couleur' => 'White', 'marque' => 'Brand V']);
        Voiture::create(['immatriculation' => 'PQR678', 'modele' => 'Model F', 'couleur' => 'Yellow', 'marque' => 'Brand U']);
    }
}
