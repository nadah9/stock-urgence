<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Region;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ArticlesExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ArticleController extends Controller
{
    /**
     * Affiche la liste paginée des articles avec filtres facultatifs.
     */
    public function index(Request $request)
    {
        try {
            $query = Article::with(['categorie', 'region', 'dernierMouvement']);

            // Filtres optionnels
            $query->when($request->filled('region_id'), fn($q) => $q->where('region_id', $request->region_id));
            $query->when($request->filled('categorie_id'), fn($q) => $q->where('categorie_id', $request->categorie_id));
            $query->when($request->filled('statut'), fn($q) => $q->where('statut', $request->statut));
            $query->when($request->filled('search'), function ($q) use ($request) {
                $search = '%' . $request->search . '%';
                $q->where(fn($sub) => $sub->where('nom', 'like', $search)->orWhere('code_article', 'like', $search));
            });

            $articles = $query->orderBy('created_at', 'desc')->paginate(15);
            $categories = Categorie::select('id', 'nom')->get();
            $regions = Region::select('id', 'nom')->get();

            return view('articles.index', compact('articles', 'categories', 'regions'));
        } catch (\Exception $e) {
            Log::error('Erreur dans ArticleController@index: ' . $e->getMessage());
            return back()->with('error', 'Erreur technique lors du chargement des articles.');
        }
    }

    /**
     * Formulaire de création d'article.
     */
    public function create()
    {
        try {
            $categories = Categorie::select('id', 'nom')->get();
            $regions = Region::select('id', 'nom')->get();
            return view('articles.create', compact('categories', 'regions'));
        } catch (\Exception $e) {
            Log::error('Erreur dans ArticleController@create: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Stocke un nouvel article et crée un mouvement stock initial.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code_article' => 'required|string|max:50|unique:articles',
            'categorie_id' => 'required|exists:categories,id',
            'region_id' => 'required|exists:regions,id',
            'quantite_disponible' => [
                'required', 'integer', 'min:0', 'max:999999',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('type_mouvement') === 'sortie' && $value > 0) {
                        $fail('La quantité initiale doit être 0 si le type de mouvement est "sortie".');
                    }
                }
            ],
            'seuil_minimum' => 'required|integer|min:1|max:999999',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type_mouvement' => 'required|in:entree,sortie',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only([
                'nom', 'code_article', 'categorie_id', 'region_id',
                'quantite_disponible', 'seuil_minimum', 'description'
            ]);

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $data['image'] = $image->storeAs('articles', time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension(), 'public');
            }

            $article = Article::create($data);

            // Crée un mouvement stock initial si nécessaire
            $quantite = $article->quantite_disponible;
            if ($quantite > 0 || $request->input('type_mouvement') === 'sortie') {
                $stock_apres = $request->input('type_mouvement') === 'entree' ? $quantite : 0;

                MouvementStock::create([
                    'article_id' => $article->id,
                    'type' => $request->input('type_mouvement'),
                    'quantite' => $quantite,
                    'stock_avant' => 0,
                    'stock_apres' => $stock_apres,
                    'motif' => 'Stock initial',
                    'user_id' => Auth::id(),
                ]);

                if ($request->input('type_mouvement') === 'sortie') {
                    $article->update(['quantite_disponible' => 0]);
                }
            }

            DB::commit();
            return redirect($request->input('redirect_url', route('articles.index')))->with('success', 'Article créé avec succès');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur dans ArticleController@store: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de la création.');
        }
    }

    /**
     * Affiche un article avec son historique de mouvements paginé.
     */
    public function show(Article $article)
    {
        try {
            $article->load(['categorie:id,nom', 'region:id,nom', 'dernierMouvement']);
            $mouvements = $article->mouvements()->with('user:id,name')->orderBy('created_at', 'desc')->paginate(10);
            return view('articles.show', compact('article', 'mouvements'));
        } catch (\Exception $e) {
            Log::error('Erreur dans ArticleController@show: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors du chargement.');
        }
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Article $article)
    {
        try {
            $categories = Categorie::select('id', 'nom')->get();
            $regions = Region::select('id', 'nom')->get();
            return view('articles.edit', compact('article', 'categories', 'regions'));
        } catch (\Exception $e) {
            Log::error('Erreur dans ArticleController@edit: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Met à jour un article.
     */
    public function update(Request $request, Article $article)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'code_article' => 'required|string|max:50|unique:articles,code_article,' . $article->id,
            'categorie_id' => 'required|exists:categories,id',
            'region_id' => 'required|exists:regions,id',
            'quantite_disponible' => 'required|integer|min:0|max:999999',
            'seuil_minimum' => 'required|integer|min:1|max:999999',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->only([
                'nom', 'code_article', 'categorie_id', 'region_id',
                'quantite_disponible', 'seuil_minimum', 'description'
            ]);

            if ($request->hasFile('image')) {
                if ($article->image && Storage::disk('public')->exists($article->image)) {
                    Storage::disk('public')->delete($article->image);
                }

                $image = $request->file('image');
                $data['image'] = $image->storeAs('articles', time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension(), 'public');
            }

            $article->update($data);
            DB::commit();

            return redirect($request->input('redirect_url', route('articles.index')))->with('success', 'Article modifié avec succès');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur dans ArticleController@update: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Supprime un article s'il a au plus un mouvement (le stock initial).
     */
    public function destroy(Request $request, Article $article)
    {
        try {
            DB::beginTransaction();

            if ($article->mouvements()->count() > 1) {
                return back()->with('error', 'Impossible de supprimer un article ayant des mouvements de stock.');
            }

            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }

            $article->mouvements()->delete();
            $article->delete();

            DB::commit();
            return redirect($request->input('redirect_url', route('articles.index')))->with('success', 'Article supprimé avec succès');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Erreur dans ArticleController@destroy: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue.');
        }
    }

    /**
     * Ajoute un mouvement de stock (entrée ou sortie).
     */
    /**
 * Ajoute un mouvement de stock (entrée ou sortie).
 */
public function mouvement(Request $request, Article $article)
{
    $request->validate([
        'type' => 'required|in:entree,sortie',
        'quantite' => 'required|integer|min:1|max:999999',
        'motif' => 'required|string|max:255',
        'commentaire' => 'nullable|string|max:500',
    ]);

    try {
        DB::beginTransaction();

        // Verrouillage pessimiste de l'article pour éviter les conflits
        $article = Article::lockForUpdate()->find($article->id);
        $stock_avant = $article->quantite_disponible;

        if ($request->type === 'entree') {
            $nouveau_stock = $stock_avant + $request->quantite;
        } else {
            if ($request->quantite > $stock_avant) {
                return back()->withInput()->withErrors(['quantite' => 'Stock insuffisant pour cette sortie.']);
            }
            $nouveau_stock = $stock_avant - $request->quantite;
        }

        // Création du mouvement
        MouvementStock::create([
            'article_id' => $article->id,
            'type' => $request->type,
            'quantite' => $request->quantite,
            'stock_avant' => $stock_avant,
            'stock_apres' => $nouveau_stock,
            'motif' => $request->motif,
            'commentaire' => $request->commentaire,
            'user_id' => Auth::id(),
        ]);

        // Mise à jour du stock de l'article
        $article->update(['quantite_disponible' => $nouveau_stock]);

        DB::commit();
        return redirect(route('articles.show', $article))->with('success', 'Mouvement enregistré.');
    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Erreur dans ArticleController@mouvement: ' . $e->getMessage());
        return back()->withInput()->with('error', 'Erreur lors de l\'enregistrement du mouvement.');
    }
}


    /**
     * Liste des articles en rupture (quantité <= seuil minimum).
     */
    public function ruptures()
    {
        try {
            $articles = Article::with(['categorie:id,nom', 'region:id,nom'])
                ->whereColumn('quantite_disponible', '<=', 'seuil_minimum')
                ->orderBy('quantite_disponible', 'asc')
                ->get();

            return view('articles.ruptures', compact('articles'));
        } catch (\Exception $e) {
            Log::error('Erreur dans ArticleController@ruptures: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement des articles en rupture.');
        }
    }

    public function export(Request $request)
{
    try {
        $query = Article::with(['categorie', 'region', 'dernierMouvement']);

        // Application des mêmes filtres que dans la méthode index
        $query->when($request->filled('region_id'), fn($q) => $q->where('region_id', $request->region_id));
        $query->when($request->filled('categorie_id'), fn($q) => $q->where('categorie_id', $request->categorie_id));
        $query->when($request->filled('statut'), fn($q) => $q->where('statut', $request->statut));
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = '%' . $request->search . '%';
            $q->where(fn($sub) => $sub->where('nom', 'like', $search)->orWhere('code_article', 'like', $search));
        });

        $query->orderBy('created_at', 'desc');

        // Récupération du nom de la région si filtré
        $regionNom = null;
        if ($request->filled('region_id')) {
            $region = Region::find($request->region_id);
            $regionNom = $region ? $region->nom : null;
        }

        // Nom du fichier avec timestamp
        $filename = 'articles_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        if ($regionNom) {
            $filename = 'articles_' . str_replace(' ', '', $regionNom) . '' . now()->format('Y-m-d_H-i-s') . '.xlsx';
        }

        return Excel::download(new ArticlesExport($query, $regionNom), $filename);

    } catch (\Exception $e) {
        Log::error('Erreur dans ArticleController@export: ' . $e->getMessage());
        return back()->with('error', 'Erreur lors de l\'exportation des données.');
    }
}

/**
 * Exporte les articles d'une région spécifique
 */
public function exportRegion(Region $region)
{
    try {
        $query = Article::with(['categorie', 'region', 'dernierMouvement'])
                       ->where('region_id', $region->id)
                       ->orderBy('created_at', 'desc');

        $filename = 'articles_' . str_replace(' ', '', $region->nom) . '' . now()->format('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new ArticlesExport($query, $region->nom), $filename);

    } catch (\Exception $e) {
        Log::error('Erreur dans ArticleController@exportRegion: ' . $e->getMessage());
        return back()->with('error', 'Erreur lors de l\'exportation des données.');
    }
}
public function exportPdf(Article $article)
{
    $mouvements = $article->mouvements()->latest()->get();

    $pdf = Pdf::loadView('articles.export-pdf', compact('article', 'mouvements'));
    return $pdf->download('fiche-article-' . $article->code_article . '.pdf');
}

}