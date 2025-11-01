@extends('layouts.app')

@section('content')
<style>
    :root {
        --emergency-red: #dc2626;
        --emergency-blue: #1e40af;
        --warning-orange: #b71c1c;
        --success-green: #059669;
        --neutral-gray: #6b7280;
        --light-gray: #f8fafc;
        --dark-blue: #1e293b;
        --shadow-light: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-heavy: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, var(--emergency-red), var(--warning-orange), var(--emergency-blue));
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
    }

    .bg-decoration {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
        animation: float 20s infinite ease-in-out;
    }

    .decoration-1 {
        width: 250px;
        height: 250px;
        background: white;
        top: -125px;
        left: -125px;
    }

    .decoration-2 {
        width: 180px;
        height: 180px;
        background: white;
        bottom: -90px;
        right: -90px;
        animation-delay: -10s;
    }

    .decoration-3 {
        width: 130px;
        height: 130px;
        background: rgba(255, 255, 255, 0.5);
        top: 20%;
        right: 10%;
        animation-delay: -5s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        25% { transform: translateY(-15px) rotate(90deg); }
        50% { transform: translateY(0) rotate(180deg); }
        75% { transform: translateY(15px) rotate(270deg); }
    }

    .emergency-container {
        padding: 2rem 1rem;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 10;
    }

    .emergency-card {
        display: flex;
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow-heavy);
        overflow: hidden;
        width: 100%;
        max-width: 850px;
        min-height: 500px;
        position: relative;
        animation: slideInUp 0.8s ease-out;
    }

    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(50px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .welcome-section {
        flex: 1;
        background: linear-gradient(135deg, var(--emergency-red), var(--warning-orange));
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .welcome-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: repeating-linear-gradient(45deg, transparent, transparent 15px, rgba(255, 255, 255, 0.05) 15px, rgba(255, 255, 255, 0.05) 30px);
        animation: movePattern 30s linear infinite;
    }

    @keyframes movePattern {
        0% { transform: translate(-50%, -50%) rotate(0); }
        100% { transform: translate(-50%, -50%) rotate(360deg); }
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .welcome-title {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .welcome-subtitle {
        color: white;
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 1rem;
        opacity: 0.9;
    }

    .welcome-description {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
        line-height: 1.6;
    }

    .emergency-icon-large {
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 1.5rem;
        animation: pulse 3s infinite;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .emergency-body {
        flex: 1;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
    }

    .login-subtitle {
        color: var(--neutral-gray);
        font-size: 0.9rem;
    }

    /* Nouveau style pour le logo */
    .protection-civile-logo {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin: 0 auto 1rem;
        display: block;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        padding: 8px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .login-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin: 0 auto 1rem;
        display: block;
        border-radius: 8px;
        background: rgba(30, 64, 175, 0.1);
        padding: 8px;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--dark-blue);
        margin-bottom: 0.3rem;
        font-size: 0.875rem;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--neutral-gray);
        font-size: 1rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 0.75rem 0.75rem 2.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
    }

    .form-control:focus {
        border-color: var(--emergency-blue);
        box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
    }

    .form-check {
        margin: 1.2rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-check-input {
        width: 18px;
        height: 18px;
        border: 2px solid #cbd5e1;
        border-radius: 4px;
    }

    .form-check-input:checked {
        background-color: var(--emergency-blue);
        border-color: var(--emergency-blue);
    }

    .form-check-label {
        color: var(--neutral-gray);
        font-size: 0.9rem;
    }

    .btn-emergency {
        background: linear-gradient(135deg, var(--emergency-red), var(--warning-orange));
        color: white;
        border: none;
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        text-transform: uppercase;
        width: 100%;
        box-shadow: var(--shadow-medium);
        position: relative;
        overflow: hidden;
    }

    .btn-emergency:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-heavy);
    }

    .btn-emergency::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
    }

    .btn-emergency:hover::before {
        left: 100%;
    }

    .forgot-password {
        text-align: center;
        margin-top: 1rem;
    }

    .status-indicator {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 10px;
        height: 10px;
        background: var(--success-green);
        border-radius: 50%;
        animation: blink 2s infinite;
    }

    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0.3; }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .emergency-card {
            flex-direction: column;
            max-width: 400px;
            min-height: auto;
        }

        .welcome-section {
            padding: 1.5rem;
        }

        .emergency-body {
            padding: 1.5rem;
        }

        .welcome-title {
            font-size: 1.7rem;
        }

        .login-title {
            font-size: 1.4rem;
        }

        .form-control {
            padding: 0.7rem 0.7rem 0.7rem 2rem;
        }

        .protection-civile-logo {
            width: 60px;
            height: 60px;
        }

        .login-logo {
            width: 50px;
            height: 50px;
        }
    }
    
    /* Masquer tous les badges et notifications visuels */
    .badge,
    .notification-badge,
    .round-badge,
    span[class*="badge"]:not(.btn),
    i.fas.fa-exclamation-triangle,
    i.fa.fa-bell,
    [data-notification],
    [data-badge] {
        display: none !important;
    }
</style>

<!-- Décorations -->
<div class="bg-decoration decoration-1"></div>
<div class="bg-decoration decoration-2"></div>
<div class="bg-decoration decoration-3"></div>

<div class="emergency-container">
    <div class="emergency-card">
        <div class="status-indicator" title="Système opérationnel"></div>

        <div class="welcome-section">
            <div class="welcome-content">
                <!-- Logo Protection Civile dans la section gauche -->
                <img src="{{ asset('storage/articles/logos-protection-civile.png') }}" 
                     alt="Logo Protection Civile" 
                     class="protection-civile-logo">
                <div class="emergency-icon-large">🚨</div>
                <h1 class="welcome-title">BIENVENUE</h1>
                <p class="welcome-subtitle">STOCK D'URGENCE</p>
                <p class="welcome-description">
                    Système de gestion des stocks d'urgence pour la Protection Civile. Accédez aux ressources critiques et gérez les approvisionnements en temps réel pour assurer une réponse efficace aux situations d'urgence.
                </p>
            </div>
        </div>

        <div class="emergency-body">
            <div class="login-header">
                <!-- Logo Protection Civile dans la section droite (plus petit) -->
                <img src="{{ asset('storage/articles/logos-protection-civile.png') }}" 
                     alt="Logo Protection Civile" 
                     class="login-logo">
                <h2 class="login-title">Connexion Sécurisée</h2>
                <p class="login-subtitle">Accédez au système de gestion</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Identifiant Agent</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="agent@protection-civile.gov">
                    </div>
                    @error('email')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Code d'Accès</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" required autocomplete="current-password" placeholder="••••••••••">
                    </div>
                    @error('password')
                        <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                           {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Maintenir la session active</label>
                </div>

                <button type="submit" class="btn-emergency">Accès Sécurisé</button>

                @if (Route::has('password.request'))
                    <div class="forgot-password">
                        <a class="btn-link" href="{{ route('password.request') }}">Code oublié ?</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection