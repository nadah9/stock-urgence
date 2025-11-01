<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Article;
use App\Models\Region;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Nombre total d'articles en stock critique
        $stockCritiqueCount = Article::where('statut', 'critique')->count();

        // Liste des régions qui ont au moins un article en stock critique
        $regionsCritique = Region::whereHas('articles', function($query) {
            $query->where('statut', 'critique');
        })->get();

        // Partage à toutes les vues
        View::share('stockCritiqueCount', $stockCritiqueCount);
        View::share('regionsCritique', $regionsCritique);
    }
}
