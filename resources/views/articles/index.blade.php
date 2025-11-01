@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des articles</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($articles->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Code article</th>
                    <th>Catégorie</th>
                    <th>Région</th>
                    <th>Quantité disponible</th>
                    <th>Dernier mouvement</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                    <tr>
                        <td>
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="Image de {{ $article->code_article }}"
                                     width="60" height="60"
                                     style="object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="text-muted">Aucune</span>
                            @endif
                        </td>
                        <td>{{ $article->nom }}</td>
                        <td>{{ $article->code_article }}</td>
                        <td>{{ $article->categorie->nom ?? 'N/A' }}</td>
                        <td>{{ $article->region->nom ?? 'N/A' }}</td>
                        <td>{{ $article->quantite_disponible }}</td>
                        <td>
                            @if ($article->dernierMouvement)
                                <span class="badge bg-{{ $article->dernierMouvement->type === 'entree' ? 'success' : 'danger' }}">
                                    {{ ucfirst($article->dernierMouvement->type) }}
                                </span>
                                <br>
                                <small class="text-muted">
                                    {{ $article->dernierMouvement->created_at->format('d/m/Y H:i') }}
                                </small>
                            @else
                                <span class="text-muted">Aucun</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $articles->links() }} {{-- Pagination --}}
    @else
        <p>Aucun article trouvé.</p>
    @endif
</div>
@endsection
