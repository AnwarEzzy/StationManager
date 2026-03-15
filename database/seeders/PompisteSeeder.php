<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pompiste;

class PompisteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pompiste::create([
            'cin' => 'CIN001',
            'nom' => 'Doe',
            'prenom' => 'John',
            'photo' => null,
            'email' => 'john.doe@gmail.com',
            'tel' => '0723456789',
            'adresse' => '16 novembre',
            'ville' => 'khouribga',
        ]);

        Pompiste::create([
            'cin' => 'CIN002',
            'nom' => 'Smith',
            'prenom' => 'Jane',
            'photo' => null,
            'email' => 'jane.smith@gmail.com',
            'tel' => '0623456789',
            'adresse' => '456 rue ',
            'ville' => 'casablanca',
        ]);

        Pompiste::create([
            'cin' => 'CIN003',
            'nom' => 'Brown',
            'prenom' => 'Mike',
            'photo' => null,
            'email' => 'mike.brown@gmail.com',
            'tel' => '0723456789',
            'adresse' => 'rue 789',
            'ville' => 'oujda',
        ]);
    }
}
