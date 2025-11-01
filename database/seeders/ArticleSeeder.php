<?php
// database/seeders/ArticleSeeder.php
namespace Database\Seeders;

use App\Models\Article;
use App\Models\Region;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        $regions = Region::all();
        $categories = Categorie::all();

        $articlesBase = [
            // Médicaments
            ['nom' => 'Paracétamol 500mg', 'code' => 'MED001', 'seuil' => 1000],
            ['nom' => 'Ibuprofène 400mg', 'code' => 'MED002', 'seuil' => 800],
            ['nom' => 'Antibiotique Amoxicilline', 'code' => 'MED003', 'seuil' => 500],
            ['nom' => 'Désinfectant Bétadine', 'code' => 'MED004', 'seuil' => 200],

            // Matériel Médical
            ['nom' => 'Masques chirurgicaux', 'code' => 'MAT001', 'seuil' => 2000],
            ['nom' => 'Gants latex', 'code' => 'MAT002', 'seuil' => 1500],
            ['nom' => 'Seringues 5ml', 'code' => 'MAT003', 'seuil' => 1000],
            ['nom' => 'Pansements stériles', 'code' => 'MAT004', 'seuil' => 500],

            // Alimentation
            ['nom' => 'Riz 1kg', 'code' => 'ALI001', 'seuil' => 500],
            ['nom' => 'Conserves de sardines', 'code' => 'ALI002', 'seuil' => 1000],
            ['nom' => 'Huile d\'olive 1L', 'code' => 'ALI003', 'seuil' => 200],
            ['nom' => 'Lentilles 1kg', 'code' => 'ALI004', 'seuil' => 300],

            // Eau et Boissons
            ['nom' => 'Eau minérale 1.5L', 'code' => 'EAU001', 'seuil' => 1000],
            ['nom' => 'Comprimés purification eau', 'code' => 'EAU002', 'seuil' => 200],

            // Hygiène
            ['nom' => 'Savon antibactérien', 'code' => 'HYG001', 'seuil' => 300],
            ['nom' => 'Gel hydroalcoolique', 'code' => 'HYG002', 'seuil' => 400],

            // Couvertures et Vêtements
            ['nom' => 'Couvertures de survie', 'code' => 'VET001', 'seuil' => 200],
            ['nom' => 'Combinaisons protection', 'code' => 'VET002', 'seuil' => 100],

            // Outils et Équipements
            ['nom' => 'Lampes torches', 'code' => 'OUT001', 'seuil' => 150],
            ['nom' => 'Piles AA', 'code' => 'OUT002', 'seuil' => 500],
        ];

        foreach ($regions as $region) {
            foreach ($articlesBase as $index => $articleData) {
                $categorie = $categories[$index % $categories->count()];

                // Génération de quantités aléatoires pour simuler différents niveaux de stock
                $quantite = rand(0, $articleData['seuil'] * 2);

                Article::create([
                    'nom' => $articleData['nom'],
                    'code_article' => $articleData['code'] . '_' . $region->code,
                    'categorie_id' => $categorie->id,
                    'region_id' => $region->id,
                    'quantite_disponible' => $quantite,
                    'seuil_minimum' => $articleData['seuil'],
                    'mouvement_stock' => rand(-50, 100),
                    'description' => 'Article d\'urgence pour la région ' . $region->nom,
                ]);
            }
        }

        // Mise à jour des statuts des régions après création des articles
        foreach ($regions as $region) {
            $region->updateStatut();
        }
    }
}
