<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Article;
use App\Models\Categorie;

class DashboardController extends Controller
{
    public function index()
    {
        $regions = Region::with('articles')->get();

        $stats = [
            'total_regions' => $regions->count(),
            'regions_normales' => $regions->where('statut', 'normal')->count(),
            'regions_alertes' => $regions->where('statut', 'alerte')->count(),
            'regions_urgences' => $regions->where('statut', 'urgence')->count(),
        ];

        return view('dashboard.index', compact('regions', 'stats'));
    }

    public function region($id)
    {
        $region = Region::findOrFail($id);

        // Articles paginés avec leur catégorie
        $articles = Article::with('categorie')
            ->where('region_id', $region->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Statistiques pour la région
        $stats = [
            'total_articles' => $articles->total(),
            'stock_normal' => Article::where('region_id', $region->id)->where('statut', 'normal')->count(),
            'stock_faible' => Article::where('region_id', $region->id)->where('statut', 'faible')->count(),
            'stock_critique' => Article::where('region_id', $region->id)->where('statut', 'critique')->count(),
        ];

        // Variable booléenne pour savoir si on a au moins un article en stock critique
        $hasCriticalStock = $stats['stock_critique'] > 0;

        // Pie Chart URL
        $pieChartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode([
            'type' => 'pie',
            'data' => [
                'labels' => ['Stock Normal', 'Stock Faible', 'Stock Critique'],
                'datasets' => [[
                    'data' => [
                        $stats['stock_normal'],
                        $stats['stock_faible'],
                        $stats['stock_critique']
                    ],
                    'backgroundColor' => ['#198754', '#ffc107', '#dc3545']
                ]]
            ]
        ]));

        // Bar Chart URL - Articles par Catégorie
        $categories = Categorie::all();
        $barLabels = $categories->pluck('nom')->toArray();
        $barData = $categories->map(function ($cat) use ($region) {
            return $cat->articles()->where('region_id', $region->id)->count();
        })->toArray();

        $barChartUrl = 'https://quickchart.io/chart?c=' . urlencode(json_encode([
            'type' => 'bar',
            'data' => [
                'labels' => $barLabels,
                'datasets' => [[
                    'label' => 'Articles par Catégorie',
                    'data' => $barData,
                    'backgroundColor' => '#0d6efd'
                ]]
            ]
        ]));

        return view('dashboard.region', compact('region', 'articles', 'stats', 'pieChartUrl', 'barChartUrl', 'hasCriticalStock'));
    }
}
