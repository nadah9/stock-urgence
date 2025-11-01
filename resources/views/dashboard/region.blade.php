@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Messages mouvement (succès / erreur) --}}
    @if(session('mouvement_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('mouvement_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif
    @if(session('mouvement_error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('mouvement_error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{ $region->nom }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Région {{ $region->nom }}</h2>
            <p class="text-muted">Dernière mise à jour: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-success me-2" onclick="exportToExcel()">
                <i class="fas fa-file-excel"></i> Exporter Excel
            </button>
            <button class="btn btn-primary me-2" onclick="location.reload();">
                <i class="fas fa-sync"></i> Actualiser
            </button>
            <a href="{{ route('articles.create') }}?region_id={{ $region->id }}" class="btn btn-danger">
                <i class="fas fa-plus"></i> Ajouter un article
            </a>
        </div>
    </div>

    <div class="row mb-4">
        @foreach(['total_articles' => 'TOTAL ARTICLES', 'stock_normal' => 'STOCK NORMAL', 'stock_faible' => 'STOCK FAIBLE', 'stock_critique' => 'STOCK CRITIQUE'] as $key => $label)
            @php
                $badgeClass = match($key) {
                    'total_articles' => 'primary',
                    'stock_normal' => 'success',
                    'stock_faible' => 'warning',
                    'stock_critique' => 'danger',
                    default => 'secondary',
                };
            @endphp
            <div class="col-md-3 mb-3 mb-md-0">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <h3 class="text-{{ $badgeClass }}">{{ $stats[$key] ?? 0 }}</h3>
                        <p class="mb-0">{{ $label }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="card h-100">
                <div class="card-header text-center fw-bold">Répartition des Stocks</div>
                <div class="card-body text-center">
                    <img src="{{ $pieChartUrl ?? '' }}" alt="Diagramme en secteurs" class="img-fluid">
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="card h-100">
                <div class="card-header text-center fw-bold">Articles par Catégorie</div>
                <div class="card-body text-center">
                    <img src="{{ $barChartUrl ?? '' }}" alt="Diagramme en barres" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des articles --}}
    <div class="card">
        <div class="card-header">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Gestion des Articles</h5>
                </div>
                <div class="col-md-6 text-end">
                    <button class="btn btn-success btn-sm me-2" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Exporter Excel
                    </button>
                    <a href="{{ route('articles.create') }}?region_id={{ $region->id }}" class="btn btn-danger btn-sm">
                        <i class="fas fa-plus"></i> Ajouter un article
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>NOM DE L'ARTICLE</th>
                            <th>CODE ARTICLE</th>
                            <th>CATÉGORIE</th>
                            <th>QUANTITÉ DISPONIBLE</th>
                            <th>SEUIL MINIMUM</th>
                            <th>MOUVEMENT STOCK</th>
                            <th>DESCRIPTION</th>
                            <th>IMAGE</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $article)
                        <tr>
                            <td>{{ $article->nom }}</td>
                            <td>{{ $article->code_article }}</td>
                            <td>{{ $article->categorie->nom ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $article->statut === 'normal' ? 'success' : ($article->statut === 'faible' ? 'warning' : 'danger') }}">
                                    {{ $article->quantite_disponible }}
                                </span>
                            </td>
                            <td>{{ $article->seuil_minimum }}</td>
                            <td>
                                @if(isset($article->dernierMouvement) && $article->dernierMouvement)
                                    <span class="badge bg-{{ $article->dernierMouvement->type === 'entree' ? 'success' : 'danger' }}">
                                        {{ $article->dernierMouvement->type === 'entree' ? 'Entrée' : 'Sortie' }}
                                    </span>
                                @else
                                    <span class="text-muted">Aucun mouvement</span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($article->description, 30) }}</td>
                            <td>
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" width="40" height="40" class="rounded" alt="Image de {{ $article->nom }}">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group" aria-label="Actions">
                                    {{-- Voir --}}
                                    <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    {{-- Modifier --}}
                                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- Mouvement (modal) --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-success"
                                            title="Effectuer un mouvement"
                                            data-bs-toggle="modal"
                                            data-bs-target="#mouvementModal-{{ $article->id }}">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>

                                    {{-- Supprimer --}}
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Supprimer"
                                            onclick="deleteArticle({{ $article->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">Aucun article trouvé</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $articles->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =========================
     MODALS MOUVEMENT PAR ARTICLE
========================= --}}
@foreach($articles as $article)
<div class="modal fade" id="mouvementModal-{{ $article->id }}" tabindex="-1" aria-labelledby="mouvementModalLabel-{{ $article->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('articles.mouvement', $article) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title" id="mouvementModalLabel-{{ $article->id }}">
                    Mouvement de stock — {{ $article->nom }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">

                {{-- Infos article en rappel --}}
                <div class="mb-3 p-2 bg-light rounded small">
                    <strong>Quantité actuelle :</strong>
                    <span class="badge bg-{{ $article->statut === 'normal' ? 'success' : ($article->statut === 'faible' ? 'warning' : 'danger') }}">
                        {{ $article->quantite_disponible }}
                    </span><br>
                    <strong>Seuil min. :</strong> {{ $article->seuil_minimum }}
                </div>

                <div class="mb-3">
                    <label for="type-{{ $article->id }}" class="form-label">Type de mouvement *</label>
                    <select name="type"
                            id="type-{{ $article->id }}"
                            class="form-select @error('type') is-invalid @enderror"
                            required>
                        <option value="">Sélectionner un type</option>
                        <option value="entree">Entrée</option>
                        <option value="sortie">Sortie</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="quantite-{{ $article->id }}" class="form-label">Quantité *</label>
                    <input type="number"
                           name="quantite"
                           id="quantite-{{ $article->id }}"
                           min="1"
                           max="999999"
                           class="form-control @error('quantite') is-invalid @enderror"
                           required>
                    @error('quantite')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="motif-{{ $article->id }}" class="form-label">Motif *</label>
                    <input type="text"
                           name="motif"
                           id="motif-{{ $article->id }}"
                           maxlength="255"
                           class="form-control @error('motif') is-invalid @enderror"
                           required>
                    @error('motif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="commentaire-{{ $article->id }}" class="form-label">Commentaire (optionnel)</label>
                    <textarea name="commentaire"
                              id="commentaire-{{ $article->id }}"
                              rows="3"
                              class="form-control @error('commentaire') is-invalid @enderror"></textarea>
                    @error('commentaire')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary btn-sm">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- =========================
     MODAL SUPPRESSION (générique)
========================= --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="deleteForm" method="POST" class="modal-content bg-white rounded shadow-sm" style="display: inline;">
            @csrf
            @method('DELETE')

            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer cet article ?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
            </div>
        </form>
    </div>
</div>


{{-- =========================
     MODAL EXPORT (chargement)
========================= --}}
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2 mb-0">Exportation en cours...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteArticle(id) {
    document.getElementById('deleteForm').action = `/articles/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function exportToExcel() {
    const exportModal = new bootstrap.Modal(document.getElementById('exportModal'));
    exportModal.show();

    const regionId = {{ $region->id }};
    const exportUrl = `/regions/${regionId}/articles/export`;

    const link = document.createElement('a');
    link.href = exportUrl;
    link.download = '';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    setTimeout(() => {
        exportModal.hide();
    }, 2000);
}
</script>
@endsection
