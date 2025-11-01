<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Stock Urgence') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            color: #dc3545 !important;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .navbar-brand img {
            height: 40px;
            width: auto;
            margin-right: 10px;
        }
        .card-stat {
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-2px);
        }
        .status-normal { border-left-color: #28a745; }
        .status-alerte { border-left-color: #ffc107; }
        .status-urgence { border-left-color: #dc3545; }
        .btn-region {
            height: 60px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
<img src="{{ asset('storage/articles/logos-protection-civile.png') }}" alt="Logo Protection Civile">
                    <div>
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        STOCK URGENCE
                    </div>
                </a>

                <div class="navbar-nav ms-auto d-flex align-items-center">

                    {{-- Dropdown notification des régions en stock critique --}}
                    <div class="nav-item dropdown me-3">
                        <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Articles en stock critique">
                            <i class="fas fa-exclamation-triangle text-danger fa-lg"></i>
                            @if(isset($stockCritiqueCount) && $stockCritiqueCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size:0.65rem;">
                                    {{ $stockCritiqueCount }}
                                    <span class="visually-hidden">articles en stock critique</span>
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="min-width: 300px;">
                            <li><h6 class="dropdown-header">Régions en stock critique</h6></li>

                            @if(isset($regionsCritique) && $regionsCritique->isNotEmpty())
                                @foreach($regionsCritique as $region)
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="{{ route('dashboard.region', $region->id) }}">
                                            {{ $region->nom }}
                                            <span class="badge bg-danger rounded-pill">
                                                {{ $region->articles()->where('statut', 'critique')->count() }}
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="dropdown-item text-muted">Aucune région en critique</li>
                            @endif
                        </ul>
                    </div>

                    @guest
                        @if (Route::has('login'))
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        @endif
                    @else
                        <div class="dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Bienvenue, {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Déconnexion
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>