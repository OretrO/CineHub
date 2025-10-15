@extends('layouts.layout')

@section('title', 'Accueil')

@push('styles')
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 2rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .btn {
            background: white;
            color: #667eea;
            padding: 0.8rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: transform 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.8;
        }

        .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
@endpush

@section('content')
    <div class="hero">
        <h2>Bienvenue sur CinéHub</h2>
        <p>Votre destination ultime pour tout ce qui concerne le cinéma</p>
        <a href="{{ route('about') }}" class="btn">Découvrir plus</a>
    </div>

    <h2 style="text-align: center; margin-bottom: 2rem; color: #333;">Pourquoi choisir CinéHub ?</h2>

    <div class="features">
        <div class="feature-card">
            <div class="icon">🎥</div>
            <h3>Large catalogue</h3>
            <p>Découvrez des milliers de films et séries, des classiques intemporels aux dernières sorties. Notre bibliothèque est constamment mise à jour pour vous offrir le meilleur du cinéma.</p>
        </div>

        <div class="feature-card">
            <div class="icon">⭐</div>
            <h3>Critiques et notes</h3>
            <p>Consultez les avis de la communauté et partagez vos propres critiques. Aidez les autres cinéphiles à découvrir leurs prochains films préférés.</p>
        </div>

        <div class="feature-card">
            <div class="icon">📱</div>
            <h3>Accessible partout</h3>
            <p>Profitez de CinéHub sur tous vos appareils : ordinateur, tablette ou smartphone. Votre expérience cinéma vous suit partout.</p>
        </div>

        <div class="feature-card">
            <div class="icon">🎬</div>
            <h3>Recommandations personnalisées</h3>
            <p>Notre algorithme intelligent vous suggère des films adaptés à vos goûts. Découvrez de nouveaux horizons cinématographiques.</p>
        </div>

        <div class="feature-card">
            <div class="icon">👥</div>
            <h3>Communauté active</h3>
            <p>Rejoignez une communauté passionnée de cinéphiles. Partagez vos coups de cœur et participez aux discussions.</p>
        </div>

        <div class="feature-card">
            <div class="icon">🆕</div>
            <h3>Toujours à jour</h3>
            <p>Restez informé des dernières sorties cinéma et des actualités du 7ème art. Ne ratez plus aucune première.</p>
        </div>
    </div>
@endsection
