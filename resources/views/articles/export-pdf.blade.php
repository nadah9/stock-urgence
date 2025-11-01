<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, h4 { margin-bottom: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        .image { margin-top: 15px; }
    </style>
</head>
<body>
    <h2>Fiche Article - {{ $article->nom }}</h2>
    <p><strong>Code Article :</strong> {{ $article->code_article }}</p>
    <p><strong>Catégorie :</strong> {{ $article->categorie->nom ?? 'N/A' }}</p>
    <p><strong>Région :</strong> {{ $article->region->nom ?? 'N/A' }}</p>
    <p><strong>Quantité Disponible :</strong> {{ $article->quantite_disponible }}</p>
    <p><strong>Seuil Minimum :</strong> {{ $article->seuil_minimum }}</p>
    <p><strong>Statut :</strong> {{ ucfirst($article->statut) }}</p>
    <p><strong>Créé le :</strong> {{ $article->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Modifié le :</strong> {{ $article->updated_at->format('d/m/Y H:i') }}</p>

    @if($article->image)
        <div class="image">
            <strong>Image :</strong><br>
            <img src="{{ public_path('storage/' . $article->image) }}" width="200">
        </div>
    @endif

    @if($article->description)
        <h4>Description</h4>
        <p>{{ $article->description }}</p>
    @endif

    @if($mouvements->count() > 0)
        <h4>Historique des Mouvements</h4>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Motif</th>
                    <th>Utilisateur</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mouvements as $mouvement)
                    <tr>
                        <td>{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ ucfirst($mouvement->type) }}</td>
                        <td>{{ $mouvement->quantite }}</td>
                        <td>{{ $mouvement->motif }}</td>
                        <td>{{ $mouvement->user->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Aucun mouvement enregistré.</p>
    @endif
</body>
</html>