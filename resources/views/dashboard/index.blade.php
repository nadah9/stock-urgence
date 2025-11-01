<!-- resources/views/dashboard/index.blade.php -->
@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-center mb-4">Régions du Maroc</h1>
            <p class="text-center text-muted">Sélectionnez une région pour accéder à la gestion des stocks d'urgence</p>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card card-stat status-normal">
                <div class="card-body text-center">
                    <h2 class="text-success">{{ $stats['regions_normales'] }}</h2>
                    <p class="mb-0">RÉGIONS NORMALES</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat status-alerte">
                <div class="card-body text-center">
                    <h2 class="text-warning">{{ $stats['regions_alertes'] }}</h2>
                    <p class="mb-0">ALERTES</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat status-urgence">
                <div class="card-body text-center">
                    <h2 class="text-danger">{{ $stats['regions_urgences'] }}</h2>
                    <p class="mb-0">URGENCES</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stat" style="border-left-color:rgb(0, 60, 255);">
                <div class="card-body text-center">
                    <h2 class="text-primary">{{ $stats['total_regions'] }}</h2>
                    <p class="mb-0">TOTAL RÉGIONS</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Barre de recherche -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Rechercher une région...">
                        <button class="btn btn-outline-secondary" type="button" onclick="searchRegions()">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-danger me-2 active" onclick="filterByStatus('')">Toutes</button>
                        <button class="btn btn-outline-success me-2" onclick="filterByStatus('normal')">Normales</button>
                        <button class="btn btn-outline-warning me-2" onclick="filterByStatus('alerte')">Alertes</button>
                        <button class="btn btn-outline-danger" onclick="filterByStatus('urgence')">Urgences</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des régions -->
    <div class="row" id="regionsContainer">
        @foreach($regions as $region)
        <div class="col-md-4 mb-4 region-card" data-statut="{{ $region->statut }}" data-nom="{{ strtolower($region->nom) }}">
            <div class="card h-100">
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                        <div>
                            <h5 class="mb-0">{{ $region->nom }}</h5>
                            <small class="text-muted">{{ $region->zone }}</small>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <h4 class="text-primary">{{ $region->total_unites }}</h4>
                            <small>UNITÉS</small>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning">{{ $region->alertes }}</h4>
                            <small>ALERTES</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($region->statut === 'normal')
                            <span class="badge bg-success">Stock Normal</span>
                        @elseif($region->statut === 'alerte')
                            <span class="badge bg-warning">Alerte Stock</span>
                        @else
                            <span class="badge bg-danger">Stock Critique</span>
                        @endif
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            {{ $region->articles->count() }} articles en stock
                        </small>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('dashboard.region', $region->id) }}" class="btn btn-danger w-100">
                        Accéder à la région
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Message si aucune région trouvée -->
    <div id="noRegionsMessage" class="text-center mt-4" style="display: none;">
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            Aucune région trouvée avec les critères de recherche.
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function searchRegions() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    filterRegions(searchTerm, getCurrentStatus());
}

function filterByStatus(status) {
    // Mise à jour des boutons actifs
    document.querySelectorAll('.btn-outline-success, .btn-outline-warning, .btn-outline-danger, .btn-danger').forEach(btn => {
        btn.classList.remove('active', 'btn-success', 'btn-warning', 'btn-danger');
        if (btn.textContent.includes('Toutes')) {
            btn.classList.add('btn-danger');
            btn.classList.add(status === '' ? 'active' : 'btn-outline-danger');
        } else if (btn.textContent.includes('Normales')) {
            btn.classList.add(status === 'normal' ? 'btn-success' : 'btn-outline-success');
            if (status === 'normal') btn.classList.add('active');
        } else if (btn.textContent.includes('Alertes')) {
            btn.classList.add(status === 'alerte' ? 'btn-warning' : 'btn-outline-warning');
            if (status === 'alerte') btn.classList.add('active');
        } else if (btn.textContent.includes('Urgences')) {
            btn.classList.add(status === 'urgence' ? 'btn-danger' : 'btn-outline-danger');
            if (status === 'urgence') btn.classList.add('active');
        }
    });

    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    filterRegions(searchTerm, status);
}

function filterRegions(searchTerm, status) {
    const regions = document.querySelectorAll('.region-card');
    let visibleCount = 0;

    regions.forEach(region => {
        const regionName = region.getAttribute('data-nom');
        const regionStatus = region.getAttribute('data-statut');

        const matchesSearch = searchTerm === '' || regionName.includes(searchTerm);
        const matchesStatus = status === '' || regionStatus === status;

        if (matchesSearch && matchesStatus) {
            region.style.display = 'block';
            visibleCount++;
        } else {
            region.style.display = 'none';
        }
    });

    // Afficher/masquer le message "aucune région trouvée"
    const noRegionsMessage = document.getElementById('noRegionsMessage');
    if (visibleCount === 0) {
        noRegionsMessage.style.display = 'block';
    } else {
        noRegionsMessage.style.display = 'none';
    }
}

function getCurrentStatus() {
    const activeBtn = document.querySelector('.btn.active');
    if (activeBtn.textContent.includes('Normales')) return 'normal';
    if (activeBtn.textContent.includes('Alertes')) return 'alerte';
    if (activeBtn.textContent.includes('Urgences')) return 'urgence';
    return '';
}

// Recherche en temps réel
document.getElementById('searchInput').addEventListener('input', function() {
    searchRegions();
});

// Actualisation automatique toutes les 30 secondes
setInterval(function() {
    location.reload();
}, 30000);
</script>
@endsection

@section('styles')
<style>
.card-stat {
    border-left: 4px solid;
    transition: transform 0.2s;
}

.card-stat:hover {
    transform: translateY(-2px);
}

.status-normal {
    border-left-color: #28a745;
}

.status-alerte {
    border-left-color: #ffc107;
}

.status-urgence {
    border-left-color: #dc3545;
}

.region-card {
    transition: all 0.3s ease;
}

.region-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
</style>
@endsection
