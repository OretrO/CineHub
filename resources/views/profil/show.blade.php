@extends('layouts.app')

@section('page-title', 'Mon Profil')

@section('content')
    <div class="px-8 py-8">
        <div class="max-w-5xl mx-auto">
            @if(session('status'))
                <div class="mb-6 bg-green-500/10 border border-green-500/50 text-green-400 px-4 py-3 rounded-lg flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            <!-- Profile Header Card -->
            <div class="bg-gradient-to-br from-pink-600 to-purple-600 rounded-2xl p-8 mb-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/5 rounded-full -ml-24 -mb-24"></div>
                
                <div class="relative flex items-center space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-4xl font-bold text-white border-4 border-white/30">
                            {{ strtoupper(substr($user->prenom, 0, 1) . substr($user->nom, 0, 1)) }}
                        </div>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-white mb-2">{{ $user->name }}</h1>
                        <p class="text-pink-100 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ $user->email }}
                        </p>
                        <p class="text-pink-100 mt-1 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Membre depuis {{ $user->created_at->locale('fr')->isoFormat('MMMM YYYY') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Personal Information Card -->
                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <svg class="w-6 h-6 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Informations personnelles
                        </h2>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-28 text-gray-400 text-sm font-medium">Prénom</div>
                            <div class="flex-1 text-white">{{ $user->prenom }}</div>
                        </div>
                        <div class="h-px bg-gray-700"></div>
                        
                        <div class="flex items-start">
                            <div class="w-28 text-gray-400 text-sm font-medium">Nom</div>
                            <div class="flex-1 text-white">{{ $user->nom }}</div>
                        </div>
                        <div class="h-px bg-gray-700"></div>
                        
                        <div class="flex items-start">
                            <div class="w-28 text-gray-400 text-sm font-medium">Email</div>
                            <div class="flex-1 text-white break-all">{{ $user->email }}</div>
                        </div>
                    </div>
                </div>

                <!-- Account Stats Card -->
                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
                    <h2 class="text-xl font-semibold text-white mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        Mes Statistiques
                    </h2>
                    
                    <div class="grid grid-cols-2 gap-4">
                        @php
                            $watchlistCount = $user->watchlists()->count();
                            $totalFilms = \App\Models\Film::count();
                            $memberDays = max(1, $user->created_at->diffInDays(now()));
                        @endphp
                        
                        <div class="bg-gradient-to-br from-pink-500/20 to-pink-600/20 border border-pink-500/30 rounded-xl p-5 text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-pink-400 mb-2">{{ $watchlistCount }}</div>
                            <div class="text-gray-300 text-sm font-medium">Films en watchlist</div>
                            @if($totalFilms > 0)
                                <div class="mt-2 text-xs text-pink-300">{{ round(($watchlistCount / $totalFilms) * 100) }}% du catalogue</div>
                            @endif
                        </div>
                        
                        <div class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 border border-purple-500/30 rounded-xl p-5 text-center transform hover:scale-105 transition-transform">
                            <div class="text-4xl font-bold text-purple-400 mb-2">{{ $totalFilms }}</div>
                            <div class="text-gray-300 text-sm font-medium">Films disponibles</div>
                            <div class="mt-2 text-xs text-purple-300">Dans le catalogue</div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-blue-500/20 to-blue-600/20 border border-blue-500/30 rounded-xl p-5 text-center transform hover:scale-105 transition-transform">
                            @php
                                $memberDaysFormatted = number_format($memberDays, 1, ',', ' ');
                            @endphp
                            <div class="text-4xl font-bold text-blue-400 mb-2">{{ $memberDaysFormatted }}</div>
                            <div class="text-gray-300 text-sm font-medium">Jours d'activité</div>
                            <div class="mt-2 text-xs text-blue-300">Depuis {{ $user->created_at->locale('fr')->diffForHumans() }}</div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-green-500/20 to-green-600/20 border border-green-500/30 rounded-xl p-5 text-center transform hover:scale-105 transition-transform">
                            @php
                                $avgPerDay = $memberDays > 0 ? number_format($watchlistCount / $memberDays, 1, ',', ' ') : 0;
                            @endphp
                            <div class="text-4xl font-bold text-green-400 mb-2">{{ $avgPerDay }}</div>
                            <div class="text-gray-300 text-sm font-medium">Films/jour</div>
                            <div class="mt-2 text-xs text-green-300">Moyenne d'ajout</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Favorite Genres Section -->
            @if($watchlistCount > 0)
                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 mt-6">
                    <h2 class="text-xl font-semibold text-white mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Genres préférés
                    </h2>
                    
                    @php
                        $genres = $user->watchlists()->with('film')->get()->pluck('film.genre')->filter()->countBy();
                        $topGenres = $genres->sortDesc()->take(5);
                    @endphp
                    
                    <div class="flex flex-wrap gap-3">
                        @foreach($topGenres as $genre => $count)
                            <div class="bg-gradient-to-r from-pink-500/20 to-purple-500/20 border border-pink-500/30 rounded-full px-6 py-3 flex items-center gap-3">
                                <span class="text-white font-semibold">{{ $genre }}</span>
                                <span class="bg-pink-500/30 text-pink-200 text-sm font-bold px-3 py-1 rounded-full">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Actions Card -->
            <div class="bg-gray-800 rounded-xl border border-gray-700 p-6 mt-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Paramètres du compte
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('profil.edit') }}" 
                       class="flex items-center justify-center space-x-2 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 transform hover:scale-105">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Modifier le profil</span>
                    </a>

                    <a href="{{ route('watchlist.index') }}" 
                       class="flex items-center justify-center space-x-2 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                        </svg>
                        <span>Ma watchlist</span>
                    </a>

                    <form method="POST" action="{{ route('profil.destroy') }}" 
                          onsubmit="return confirm('⚠️ Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible et toutes vos données seront perdues.');"
                          class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center space-x-2 bg-red-600/20 border-2 border-red-600 hover:bg-red-600 text-red-500 hover:text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Supprimer le compte</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
