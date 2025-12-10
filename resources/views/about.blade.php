@extends('layouts.app')

@section('title', 'À propos - CinéFlix')

@section('content')
<div class="px-8 py-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-4">À propos de CinéFlix</h1>
        <p class="text-gray-400 text-lg">Votre passion pour le cinéma, notre mission</p>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
        <!-- Main Content Area -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-gray-800 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-white mb-4">Notre histoire</h2>
                <p class="text-gray-300 leading-relaxed mb-4">
                    CinéFlix est né de la passion de quelques cinéphiles qui rêvaient de créer une plateforme
                    centralisant toutes les informations sur le monde du cinéma. Lancé en 2024, notre projet
                    vise à rassembler les amateurs de films autour d'une communauté dynamique et bienveillante.
                </p>
                <p class="text-gray-300 leading-relaxed">
                    Nous croyons que le cinéma est plus qu'un simple divertissement : c'est un art, une fenêtre
                    sur différentes cultures, une source d'inspiration et un moyen de connexion entre les personnes.
                    CinéFlix a été conçu pour célébrer cette richesse et la partager avec le plus grand nombre.
                </p>
            </div>

            <div class="bg-gray-800 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-white mb-6">Notre mission</h2>
                <p class="text-gray-300 leading-relaxed mb-6">
                    Notre mission est de rendre la découverte cinématographique accessible, enrichissante et
                    agréable pour tous. Que vous soyez un cinéphile averti ou un spectateur occasionnel,
                    CinéFlix vous accompagne dans votre exploration du 7ème art.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-900 rounded-lg p-6 border-l-4 border-pink-600">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">🎯</span>
                            <h3 class="text-white font-semibold text-lg">Accessibilité</h3>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Rendre l'information cinématographique accessible à tous, partout et à tout moment.
                        </p>
                    </div>

                    <div class="bg-gray-900 rounded-lg p-6 border-l-4 border-blue-600">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">🤝</span>
                            <h3 class="text-white font-semibold text-lg">Communauté</h3>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Favoriser les échanges et le partage entre passionnés de cinéma dans le respect mutuel.
                        </p>
                    </div>

                    <div class="bg-gray-900 rounded-lg p-6 border-l-4 border-purple-600">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">✨</span>
                            <h3 class="text-white font-semibold text-lg">Qualité</h3>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Offrir une expérience utilisateur optimale avec des informations fiables et pertinentes.
                        </p>
                    </div>

                    <div class="bg-gray-900 rounded-lg p-6 border-l-4 border-green-600">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">🌍</span>
                            <h3 class="text-white font-semibold text-lg">Diversité</h3>
                        </div>
                        <p class="text-gray-400 text-sm">
                            Célébrer la diversité du cinéma mondial, des blockbusters aux films indépendants.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-800 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-white mb-4">Notre équipe</h2>
                <p class="text-gray-300 leading-relaxed mb-4">
                    CinéFlix est développé par une équipe passionnée de développeurs, de designers et de
                    cinéphiles dévoués. Nous travaillons constamment pour améliorer la plateforme, ajouter
                    de nouvelles fonctionnalités et enrichir votre expérience.
                </p>
                <p class="text-gray-300 leading-relaxed">
                    Chaque membre de notre équipe apporte son expertise et sa passion pour créer une plateforme
                    qui répond aux besoins de notre communauté grandissante.
                </p>
            </div>
        </div>

        <!-- Sidebar Stats -->
        <div class="space-y-6">
            <div class="bg-gradient-to-br from-pink-600 to-purple-700 rounded-xl p-8 text-center">
                <div class="text-5xl font-bold text-white mb-2">20</div>
                <div class="text-pink-100 text-sm font-medium">Films référencés</div>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-cyan-700 rounded-xl p-8 text-center">
                <div class="text-5xl font-bold text-white mb-2">4</div>
                <div class="text-blue-100 text-sm font-medium">Utilisateurs actifs</div>
            </div>

            <div class="bg-gradient-to-br from-purple-600 to-indigo-700 rounded-xl p-8 text-center">
                <div class="text-5xl font-bold text-white mb-2">20</div>
                <div class="text-purple-100 text-sm font-medium">Critiques publiées</div>
            </div>

            <div class="bg-gradient-to-br from-green-600 to-emerald-700 rounded-xl p-8 text-center">
                <div class="text-5xl font-bold text-white mb-2">Mercredi Après-midi</div>
                <div class="text-green-100 text-sm font-medium">Disponibilité</div>
            </div>
        </div>
    </div>

    <!-- Featured Banner -->
    <div class="bg-gradient-to-r from-pink-900 to-purple-900 rounded-xl p-12 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Rejoignez la communauté CinéFlix</h2>
        <p class="text-gray-200 mb-6 max-w-2xl mx-auto">
            Découvrez des milliers de films, partagez vos avis et connectez-vous avec d'autres passionnés de cinéma
        </p>
        <button class="bg-white text-purple-900 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
            Commencer maintenant
        </button>
    </div>
</div>
@endsection
