<header class="bg-gray-900 border-b border-gray-800 px-8 py-4 sticky top-0 z-10">
    <div class="flex items-center justify-between">
        <!-- Page Title -->
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-white">@yield('page-title', 'CinéFlix')</h2>
        </div>

        <!-- Right Side Icons -->
        <div class="flex items-center gap-4">
            @auth
                <button class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </button>

                <button class="text-gray-400 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                </button>

                <a href="{{ route('profil.show') }}" class="w-10 h-10 bg-gradient-to-br from-pink-500 to-purple-600 rounded-full cursor-pointer hover:opacity-80 transition-opacity flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->prenom ?? 'U', 0, 1) . substr(auth()->user()->nom ?? 'U', 0, 1)) }}
                </a>

                <!-- Bouton déconnexion -->
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 text-gray-300 hover:text-white transition-colors font-medium">
                        Déconnexion
                    </button>
                </form>
            @endauth

            @guest
                <!-- Boutons de connexion et inscription -->
                <a href="{{ route('login') }}" class="px-4 py-2 text-gray-300 hover:text-white transition-colors font-medium">
                    Connexion
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded transition-colors font-medium">
                    S'inscrire
                </a>
            @endguest
        </div>
    </div>
</header>
