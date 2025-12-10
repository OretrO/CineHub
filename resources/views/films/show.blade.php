@extends('layouts.app')

@section('title', $film->titre . ' - CinéFlix')

@section('page-title', $film->titre)

@section('content')
<div class="px-8 py-6">
    <!-- Success/Info Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-600 text-white px-6 py-4 rounded-lg flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 bg-blue-600 text-white px-6 py-4 rounded-lg flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">{{ session('info') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <!-- Film Header -->
    <div class="mb-8">
        <a href="{{ route('films.index') }}" class="inline-flex items-center text-gray-400 hover:text-white transition-colors mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour aux films
        </a>
    </div>

    <!-- Film Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Poster Column -->
        <div class="lg:col-span-1">
            <div class="sticky top-24">
                <div class="relative aspect-[2/3] rounded-xl overflow-hidden bg-gray-800 shadow-2xl">
                    @if(isset($film->image) && $film->image)
                        <img src="{{ asset('images/posters/' . $film->image) }}"
                             alt="{{ $film->titre }}"
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'absolute inset-0 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center\'><svg class=\'w-24 h-24 text-gray-600\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z\'/></svg></div>';">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
                            <svg class="w-24 h-24 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                            </svg>
                        </div>
                    @endif

                    <!-- Rating Badge -->
                    <div class="absolute top-4 left-4 bg-red-600 text-white text-sm font-bold px-3 py-2 rounded-lg shadow-lg">
                        {{ number_format($film->note * 20, 0) }}%
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 space-y-3">
                    @auth
                        <a href="{{ route('films.player', $film->id) }}" class="w-full bg-gradient-to-r from-pink-600 to-red-600 text-white font-semibold py-3 rounded-lg hover:from-pink-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                            </svg>
                            Regarder
                        </a>

                        @php
                            $isInWatchlist = \App\Models\Watchlist::where('film_id', $film->id)->where('user_id', auth()->id())->exists();
                        @endphp

                        @if($isInWatchlist)
                            <form action="{{ route('watchlist.destroy', $film->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-pink-600 text-white font-semibold py-3 rounded-lg hover:bg-pink-700 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                    </svg>
                                    Dans ma liste
                                </button>
                            </form>
                        @else
                            <form action="{{ route('watchlist.store', $film->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-gray-800 text-white font-semibold py-3 rounded-lg hover:bg-gray-700 transition-colors flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Ajouter à ma liste
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="w-full bg-gradient-to-r from-pink-600 to-red-600 text-white font-semibold py-3 rounded-lg hover:from-pink-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Connectez-vous pour regarder
                        </a>
                    @endauth

                    <!-- Delete Button -->
                    <form action="{{ route('films.destroy', $film->id) }}" method="POST"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce film ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-700 text-white font-semibold py-3 rounded-lg hover:bg-red-800 transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Supprimer le film
                        </button>
                    </form>

                    <a href="{{ route('films.edit', $film->id) }}" class="w-full bg-yellow-800 text-white font-semibold py-3 rounded-lg hover:bg-yellow-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                        Modifier
                    </a>
                </div>
            </div>
        </div>

        <!-- Content Column -->
        <div class="lg:col-span-2">
            <!-- Title and Year -->
            <div class="mb-6">
                <h1 class="text-4xl font-bold text-white mb-2">{{ $film->titre }}</h1>
                <div class="flex items-center gap-4 text-gray-400">
                    <span class="text-lg">{{ $film->date_sortie->format('Y') }}</span>
                    <span>•</span>
                    <span>{{ $film->duree }} min</span>
                    <span>•</span>
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="font-semibold text-white">{{ number_format($film->note, 1) }}</span>
                        <span>/5</span>
                    </div>
                </div>
            </div>

            <!-- Info Cards -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-gray-800 rounded-lg p-4">
                    <div class="text-gray-400 text-sm mb-1">Genre</div>
                    <div class="text-white font-semibold">{{ $film->genre }}</div>
                </div>

                <div class="bg-gray-800 rounded-lg p-4">
                    <div class="text-gray-400 text-sm mb-1">Réalisateur</div>
                    <div class="text-white font-semibold">{{ $film->realisateur }}</div>
                </div>

                <div class="bg-gray-800 rounded-lg p-4">
                    <div class="text-gray-400 text-sm mb-1">Sortie</div>
                    <div class="text-white font-semibold">{{ $film->date_sortie->format('d/m/Y') }}</div>
                </div>
            </div>

            <!-- Synopsis -->
            <div class="bg-gray-800 rounded-xl p-6 mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Synopsis</h2>
                <p class="text-gray-300 leading-relaxed text-lg">
                    {{ $film->synopsis }}
                </p>
            </div>

            <!-- Cast Section (Optional - if you add actors later) -->
            <div class="bg-gray-800 rounded-xl p-6 mb-8">
                <h2 class="text-2xl font-bold text-white mb-4">Informations complémentaires</h2>
                <div class="space-y-4">
                    <div class="flex border-b border-gray-700 pb-3">
                        <span class="text-gray-400 w-32">Titre original</span>
                        <span class="text-white flex-1">{{ $film->titre }}</span>
                    </div>
                    <div class="flex border-b border-gray-700 pb-3">
                        <span class="text-gray-400 w-32">Genre</span>
                        <span class="text-white flex-1">{{ $film->genre }}</span>
                    </div>
                    <div class="flex border-b border-gray-700 pb-3">
                        <span class="text-gray-400 w-32">Réalisateur</span>
                        <span class="text-white flex-1">{{ $film->realisateur }}</span>
                    </div>
                    <div class="flex border-b border-gray-700 pb-3">
                        <span class="text-gray-400 w-32">Durée</span>
                        <span class="text-white flex-1">{{ $film->duree }} minutes</span>
                    </div>
                    <div class="flex">
                        <span class="text-gray-400 w-32">Date de sortie</span>
                        <span class="text-white flex-1">{{ $film->date_sortie->format('d F Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Share Section -->
            <div class="bg-gray-800 rounded-xl p-6">
                <h2 class="text-xl font-bold text-white mb-4">Partager ce film</h2>
                <div class="flex gap-3">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </button>
                    <button class="bg-sky-500 hover:bg-sky-600 text-white p-3 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                        </svg>
                    </button>
                    <button class="bg-gray-700 hover:bg-gray-600 text-white p-3 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Movies Section (Optional) -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-white mb-6">Films similaires</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
            <div class="text-center text-gray-500 col-span-full py-8">
                <p>Aucun film similaire pour le moment</p>
            </div>
        </div>
    </div>
</div>
@endsection
