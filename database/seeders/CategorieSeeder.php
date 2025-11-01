<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['nom' => 'Médicaments', 'code' => 'MED', 'description' => 'Produits pharmaceutiques et médicaments d\'urgence'],
            ['nom' => 'Matériel Médical', 'code' => 'MAT', 'description' => 'Équipements et matériel médical'],
            ['nom' => 'Alimentation', 'code' => 'ALI', 'description' => 'Produits alimentaires de première nécessité'],
            ['nom' => 'Eau et Boissons', 'code' => 'EAU', 'description' => 'Eau potable et boissons'],
            ['nom' => 'Hygiène', 'code' => 'HYG', 'description' => 'Produits d\'hygiène et de nettoyage'],
            ['nom' => 'Couvertures et Vêtements', 'code' => 'COV', 'description' => 'Textile et vêtements d\'urgence'],
            ['nom' => 'Outils et Équipements', 'code' => 'OUT', 'description' => 'Outils et équipements divers'],
        ];

        foreach ($categories as $categorie) {
            Categorie::create($categorie);
        }
    }
}
