@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
    :root {
        --primary: #e53935;
        --secondary: #b71c1c;
        --success: #43a047;
        --bg: #f9f9f9;
        --text: #263238;
    }

    .compact-card {
        background: white;
        border-radius: 15px;
        max-width: 550px;
        margin: 2rem auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        animation: fadeSlide 0.4s ease-out;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .compact-card .card-header {
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        padding: 1rem 1.5rem;
        font-weight: bold;
        font-size: 1.2rem;
        text-align: center;
    }

    .card-body {
        padding: 1.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.3rem;
        color: var(--text);
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1.5px solid #ddd;
        padding: 0.55rem 0.9rem;
        font-size: 0.9rem;
        background-color: var(--bg);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 0.15rem rgba(229, 57, 53, 0.2);
        background-color: white;
    }

    .btn {
        font-weight: 600;
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-size: 0.9rem;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
        border: none;
    }

    .btn-primary:hover {
        background: var(--success);
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
        border: none;
    }

    .btn-outline-info {
        border: 1px solid #17a2b8;
        color: #17a2b8;
    }

    .alert {
        font-size: 0.85rem;
        border-left: 4px solid var(--primary);
        background: rgba(229, 57, 53, 0.1);
        padding: 0.75rem 1rem;
        border-radius: 10px;
    }

    @media (max-width: 576px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="compact-card">
    <div class="card-header">
        <i class="fas fa-edit me-2"></i> Modifier l'article : {{ $article->nom }}
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div>
                    <label for="nom" class="form-label">Nom *</label>
                    <input type="text" class="form-control" id="nom" name="nom"
                        value="{{ old('nom', $article->nom) }}" required>
                </div>

                <div>
                    <label for="code_article" class="form-label">Code *</label>
                    <input type="text" class="form-control" id="code_article" name="code_article"
                        value="{{ old('code_article', $article->code_article) }}" required>
                </div>

                <div>
                    <label for="categorie_id" class="form-label">Catégorie *</label>
                    <select class="form-select" id="categorie_id" name="categorie_id" required>
                        <option value="">Sélectionner...</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}"
                                {{ old('categorie_id', $article->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="region_id" class="form-label">Région *</label>
                    <select class="form-select" id="region_id" name="region_id" required>
                        <option value="">Sélectionner...</option>
                        @foreach ($regions as $region)
                            <option value="{{ $region->id }}"
                                {{ old('region_id', $article->region_id) == $region->id ? 'selected' : '' }}>
                                {{ $region->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantite_disponible" class="form-label">Quantité *</label>
                    <input type="number" class="form-control" id="quantite_disponible" name="quantite_disponible"
                        value="{{ old('quantite_disponible', $article->quantite_disponible) }}" min="0" required>
                </div>

                <div>
                    <label for="seuil_minimum" class="form-label">Seuil min. *</label>
                    <input type="number" class="form-control" id="seuil_minimum" name="seuil_minimum"
                        value="{{ old('seuil_minimum', $article->seuil_minimum) }}" min="1" required>
                </div>
            </div>

            <div class="mt-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $article->description) }}</textarea>
            </div>

            <div class="mt-3">
                <label for="image" class="form-label">Image</label>
                @if($article->image)
                    <div class="mb-2">
                        <p class="small text-muted">Image actuelle :</p>
                        <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->nom }}"
                            class="img-thumbnail" style="max-width: 150px;">
                    </div>
                @endif
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <div class="form-text">Laissez vide pour conserver l'image actuelle</div>
            </div>

            <div class="row mt-4">
                <div class="col">
                    <label class="form-label">Statut</label>
                    <div>
                        <span class="badge bg-{{ $article->statut === 'normal' ? 'success' : ($article->statut === 'faible' ? 'warning' : 'danger') }}">
                            {{ ucfirst($article->statut) }}
                        </span>
                    </div>
                </div>
                <div class="col text-end">
                    <label class="form-label">Modifié le</label>
                    <div class="text-muted">{{ $article->updated_at->format('d/m/Y H:i:s') }}</div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <div>
                    <a href="{{ route('dashboard.region', $article->region) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                    <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-info">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }, 5000);
    }
});
</script>
@endsection
