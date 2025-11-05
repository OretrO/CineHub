@extends('layouts.app')

@section('title', 'Contact - CineHub')

@section('content')
<div class="px-8 py-6">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-4">Contactez-nous</h1>
        <p class="text-gray-400 text-lg">Nous sommes à votre écoute</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contact Form -->
        <div class="lg:col-span-2">
            <div class="bg-gray-800 rounded-xl p-8">
                <h2 class="text-2xl font-bold text-white mb-6">Envoyez-nous un message</h2>
                <form action="#" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-gray-300 font-medium mb-2">Nom complet *</label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required 
                               placeholder="Votre nom"
                               class="w-full bg-gray-900 text-gray-100 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 border border-gray-700">
                    </div>

                    <div>
                        <label for="email" class="block text-gray-300 font-medium mb-2">Email *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               placeholder="votre.email@exemple.com"
                               class="w-full bg-gray-900 text-gray-100 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 border border-gray-700">
                    </div>

                    <div>
                        <label for="subject" class="block text-gray-300 font-medium mb-2">Sujet *</label>
                        <select id="subject" 
                                name="subject" 
                                required
                                class="w-full bg-gray-900 text-gray-100 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 border border-gray-700">
                            <option value="">Choisissez un sujet</option>
                            <option value="question">Question générale</option>
                            <option value="suggestion">Suggestion</option>
                            <option value="bug">Signaler un bug</option>
                            <option value="partnership">Partenariat</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label for="message" class="block text-gray-300 font-medium mb-2">Message *</label>
                        <textarea id="message" 
                                  name="message" 
                                  required 
                                  rows="6"
                                  placeholder="Votre message..."
                                  class="w-full bg-gray-900 text-gray-100 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 border border-gray-700 resize-vertical"></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-pink-600 to-purple-600 text-white font-semibold py-3 rounded-lg hover:from-pink-700 hover:to-purple-700 transition-all duration-300 transform hover:-translate-y-0.5">
                        Envoyer le message
                    </button>
                </form>
            </div>

            <!-- FAQ Section -->
            <div class="bg-gray-800 rounded-xl p-8 mt-8">
                <h2 class="text-2xl font-bold text-white mb-6">Questions fréquentes</h2>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-pink-600 pl-4">
                        <h3 class="text-white font-semibold mb-2">❓ Comment créer un compte sur CinéHub ?</h3>
                        <p class="text-gray-400">L'inscription est simple et rapide. Cliquez sur le bouton "S'inscrire" en haut de la page et suivez les instructions.</p>
                    </div>

                    <div class="border-l-4 border-blue-600 pl-4">
                        <h3 class="text-white font-semibold mb-2">❓ CinéHub est-il gratuit ?</h3>
                        <p class="text-gray-400">Oui, l'accès à CinéHub est entièrement gratuit. Vous pouvez consulter les films, lire les critiques et participer à la communauté sans frais.</p>
                    </div>

                    <div class="border-l-4 border-purple-600 pl-4">
                        <h3 class="text-white font-semibold mb-2">❓ Comment puis-je signaler un contenu inapproprié ?</h3>
                        <p class="text-gray-400">Utilisez le bouton "Signaler" présent sur chaque contenu, ou contactez-nous directement via ce formulaire en sélectionnant "Signaler un bug" comme sujet.</p>
                    </div>

                    <div class="border-l-4 border-green-600 pl-4">
                        <h3 class="text-white font-semibold mb-2">❓ Puis-je suggérer de nouveaux films à ajouter ?</h3>
                        <p class="text-gray-400">Absolument ! Nous accueillons toutes les suggestions. Utilisez le formulaire ci-dessus avec le sujet "Suggestion" pour nous faire part de vos idées.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info Sidebar -->
        <div class="space-y-6">
            <div class="bg-gray-800 rounded-xl p-6">
                <div class="flex items-start gap-4 mb-6">
                    <div class="bg-pink-600 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Email</h3>
                        <p class="text-gray-400 text-sm">contact@cinehub.fr</p>
                        <p class="text-gray-500 text-xs mt-1">Réponse sous 24-48h</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-800 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <div class="bg-blue-600 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Adresse</h3>
                        <p class="text-gray-400 text-sm">123 Avenue du Cinéma<br>75001 Paris, France</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-800 rounded-xl p-6">
                <div class="flex items-start gap-4">
                    <div class="bg-purple-600 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-1">Horaires</h3>
                        <p class="text-gray-400 text-sm">Lundi - Vendredi<br>9h00 - 18h00</p>
                        <p class="text-gray-500 text-xs mt-1">Weekend : Fermé</p>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-pink-600 to-purple-600 rounded-xl p-6">
                <h3 class="text-white font-semibold mb-3">💬 Réseaux sociaux</h3>
                <p class="text-pink-100 text-sm mb-4">Suivez-nous pour rester informé !</p>
                <div class="flex gap-3">
                    <a href="#" class="bg-white bg-opacity-20 p-2 rounded-lg hover:bg-opacity-30 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="bg-white bg-opacity-20 p-2 rounded-lg hover:bg-opacity-30 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="#" class="bg-white bg-opacity-20 p-2 rounded-lg hover:bg-opacity-30 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
