@extends('layouts.layout')

@section('title', 'À propos')

@push('styles')
    <style>
        .about-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 3rem;
        }

        .about-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .about-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .about-content h3 {
            color: #667eea;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            margin-top: 2rem;
        }

        .about-content h3:first-of-type {
            margin-top: 0;
        }

        .about-content p {
            color: #555;
            line-height: 1.8;
            margin-bottom: 1rem;
            text-align: justify;
        }

        .mission-values {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .value-box {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .value-box h4 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .value-box p {
            color: #666;
            font-size: 0.95rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-box .number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-box .label {
            font-size: 1rem;
            opacity: 0.9;
        }
    </style>
@endpush

@section('content')
    <div class="about-header">
        <h2>À propos de CinéHub</h2>
        <p>Votre passion pour le cinéma, notre mission</p>
    </div>

    <div class="about-content">
        <h3>Notre histoire</h3>
        <p>
            CinéHub est né de la passion de quelques cinéphiles qui rêvaient de créer une plateforme
            centralisant toutes les informations sur le monde du cinéma. Lancé en 2024, notre projet
            vise à rassembler les amateurs de films autour d'une communauté dynamique et bienveillante.
        </p>
        <p>
            Nous croyons que le cinéma est plus qu'un simple divertissement : c'est un art, une fenêtre
            sur différentes cultures, une source d'inspiration et un moyen de connexion entre les personnes.
            CinéHub a été conçu pour célébrer cette richesse et la partager avec le plus grand nombre.
        </p>

        <h3>Notre mission</h3>
        <p>
            Notre mission est de rendre la découverte cinématographique accessible, enrichissante et
            agréable pour tous. Que vous soyez un cinéphile averti ou un spectateur occasionnel,
            CinéHub vous accompagne dans votre exploration du 7ème art.
        </p>

        <div class="mission-values">
            <div class="value-box">
                <h4>🎯 Accessibilité</h4>
                <p>Rendre l'information cinématographique accessible à tous, partout et à tout moment.</p>
            </div>
            <div class="value-box">
                <h4>🤝 Communauté</h4>
                <p>Favoriser les échanges et le partage entre passionnés de cinéma dans le respect mutuel.</p>
            </div>
            <div class="value-box">
                <h4>✨ Qualité</h4>
                <p>Offrir une expérience utilisateur optimale avec des informations fiables et pertinentes.</p>
            </div>
            <div class="value-box">
                <h4>🌍 Diversité</h4>
                <p>Célébrer la diversité du cinéma mondial, des blockbusters aux films indépendants.</p>
            </div>
        </div>

        <h3>Notre équipe</h3>
        <p>
            CinéHub est développé par une équipe passionnée de développeurs, de designers et de
            cinéphiles dévoués. Nous travaillons constamment pour améliorer la plateforme, ajouter
            de nouvelles fonctionnalités et enrichir votre expérience.
        </p>
        <p>
            Chaque membre de notre équipe apporte son expertise et sa passion pour créer une plateforme
            qui répond aux besoins de notre communauté grandissante.
        </p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="number">10K+</div>
            <div class="label">Films référencés</div>
        </div>
        <div class="stat-box">
            <div class="number">5K+</div>
            <div class="label">Utilisateurs actifs</div>
        </div>
        <div class="stat-box">
            <div class="number">50K+</div>
            <div class="label">Critiques publiées</div>
        </div>
        <div class="stat-box">
            <div class="number">24/7</div>
            <div class="label">Disponibilité</div>
        </div>
    </div>
@endsection
