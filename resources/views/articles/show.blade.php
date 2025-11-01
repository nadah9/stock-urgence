@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">{{ $article->nom }}</h5>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('dashboard.region', $article->region) }}">{{ $article->region->nom }}</a></li>
                                <li class="breadcrumb-item active">{{ $article->nom }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->nom }}"
                                     class="img-fluid rounded">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-muted">Aucune image</span>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-8">
                            <table class="table table-borderless">
                                <tr><td><strong>Code Article:</strong></td><td>{{ $article->code_article }}</td></tr>
                                <tr><td><strong>Catégorie:</strong></td><td>{{ $article->categorie->nom ?? 'N/A' }}</td></tr>
                                <tr><td><strong>Région:</strong></td><td>{{ $article->region->nom ?? 'N/A' }}</td></tr>
                                <tr>
                                    <td><strong>Quantité Disponible:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $article->statut === 'normal' ? 'success' : ($article->statut === 'faible' ? 'warning' : 'danger') }} fs-6">
                                            {{ $article->quantite_disponible }}
                                        </span>
                                    </td>
                                </tr>
                                <tr><td><strong>Seuil Minimum:</strong></td><td>{{ $article->seuil_minimum }}</td></tr>
                                <tr>
                                    <td><strong>Statut:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $article->statut === 'normal' ? 'success' : ($article->statut === 'faible' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($article->statut) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr><td><strong>Créé le:</strong></td><td>{{ $article->created_at->format('d/m/Y H:i:s') }}</td></tr>
                                <tr><td><strong>Modifié le:</strong></td><td>{{ $article->updated_at->format('d/m/Y H:i:s') }}</td></tr>
                            </table>

                            @if($article->dernierMouvement)
                                <div class="mt-3">
                                    <strong>Dernier mouvement :</strong>
                                    <span class="badge bg-{{ $article->dernierMouvement->type === 'entree' ? 'success' : 'danger' }}">
                                        {{ ucfirst($article->dernierMouvement->type) }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $article->dernierMouvement->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($article->description)
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Description:</h6>
                            <p>{{ $article->description }}</p>
                        </div>
                    </div>
                    @endif

                    @if($mouvements->count() > 0)
                        <div class="mt-4">
                            <h6>Historique des mouvements</h6>
                            <table class="table table-bordered table-sm">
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
                                            <td>
                                                <span class="badge bg-{{ $mouvement->type === 'entree' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($mouvement->type) }}
                                                </span>
                                            </td>
                                            <td>{{ $mouvement->quantite }}</td>
                                            <td>{{ $mouvement->motif }}</td>
                                            <td>{{ $mouvement->user->name ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $mouvements->links() }}
                        </div>
                    @else
                        <p class="text-muted mt-3">Aucun mouvement enregistré pour cet article.</p>
                    @endif

                    {{-- Actions --}}
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('dashboard.region', $article->region) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la région
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('articles.export.pdf', $article) }}" class="btn btn-outline-dark" target="_blank">
                                <i class="fas fa-file-pdf"></i> Exporter PDF
                            </a>
                            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <button type="button" class="btn btn-danger" data-article-id="{{ $article->id }}" onclick="deleteArticle(this)">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal suppression --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                Êtes-vous sûr de vouloir supprimer l'article "{{ $article->nom }}" ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function deleteArticle(button) {
    var articleId = button.getAttribute('data-article-id');
    var form = document.getElementById('deleteForm');
    form.action = '/articles/' + articleId;
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}
</script>
@endsection
