<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run()
    {
        $regions = [
            ['nom' => 'Tanger-Tétouan-Al Hoceima', 'code' => 'TTA', 'zone' => 'Nord du Maroc'],
            ['nom' => 'Oriental', 'code' => 'ORI', 'zone' => 'Est du Maroc'],
            ['nom' => 'Fès-Meknès', 'code' => 'FES', 'zone' => 'Centre-Nord'],
            ['nom' => 'Rabat-Salé-Kénitra', 'code' => 'RSK', 'zone' => 'Centre'],
            ['nom' => 'Béni Mellal-Khénifra', 'code' => 'BMK', 'zone' => 'Centre'],
            ['nom' => 'Casablanca-Settat', 'code' => 'CAS', 'zone' => 'Centre-Ouest'],
            ['nom' => 'Marrakech-Safi', 'code' => 'MAR', 'zone' => 'Centre-Sud'],
            ['nom' => 'Drâa-Tafilalet', 'code' => 'DRA', 'zone' => 'Sud-Est'],
            ['nom' => 'Souss-Massa', 'code' => 'SOU', 'zone' => 'Sud'],
            ['nom' => 'Guelmim-Oued Noun', 'code' => 'GUE', 'zone' => 'Sud'],
            ['nom' => 'Laâyoune-Sakia El Hamra', 'code' => 'LAA', 'zone' => 'Sud'],
            ['nom' => 'Dakhla-Oued Ed-Dahab', 'code' => 'DAK', 'zone' => 'Sud'],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
