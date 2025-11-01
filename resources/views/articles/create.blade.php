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

    .btn-secondary:hover {
        background: #5a6268;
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
        <i class="fas fa-box me-2"></i> Ajouter un article
    </div>

    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div>
                    <label for="nom" class="form-label">Nom *</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="{{ old('nom') }}" required>
                </div>

                <div>
                    <label for="code_article" class="form-label">Code *</label>
                    <input type="text" id="code_article" name="code_article" class="form-control" value="{{ old('code_article') }}" required>
                </div>

                <div>
                    <label for="categorie_id" class="form-label">Catégorie *</label>
                    <select id="categorie_id" name="categorie_id" class="form-select" required>
                        <option value="">Sélectionner...</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="region_id" class="form-label">Région *</label>
                    <select id="region_id" name="region_id" class="form-select" required>
                        <option value="">Sélectionner...</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>
                                {{ $region->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantite_disponible" class="form-label">Quantité *</label>
                    <input type="number" id="quantite_disponible" name="quantite_disponible" class="form-control" value="{{ old('quantite_disponible', 0) }}" min="0" required>
                </div>

                <div>
                    <label for="seuil_minimum" class="form-label">Seuil min. *</label>
                    <input type="number" id="seuil_minimum" name="seuil_minimum" class="form-control" value="{{ old('seuil_minimum', 10) }}" min="1" required>
                </div>
            </div>

            <div class="mt-3">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
            </div>

            <div class="mt-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mt-3">
                <label class="form-label">Type de mouvement *</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="type_mouvement" id="entree" value="entree" {{ old('type_mouvement') == 'entree' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="entree">Entrée</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="type_mouvement" id="sortie" value="sortie" {{ old('type_mouvement') == 'sortie' ? 'checked' : '' }} required>
                    <label class="form-check-label" for="sortie">Sortie</label>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Créer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
