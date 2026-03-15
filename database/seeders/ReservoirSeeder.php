<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reservoir;

class ReservoirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Reservoir::create(['typeProduit' => 'gasoil', 'qteStock' => 1000]);
        Reservoir::create(['typeProduit' => 'SSp', 'qteStock' => 1500]);
        Reservoir::create(['typeProduit' => 'gasoil', 'qteStock' => 1200]);
        Reservoir::create(['typeProduit' => 'SSp', 'qteStock' => 1300]);
    }
}
