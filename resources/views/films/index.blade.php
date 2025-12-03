@extends('layouts.app')


@section('title', 'Movies - CineHub')

@section('page-title', 'All Movies')

@section('content')
<div class="px-8 py-6">
    <!-- Success Message -->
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

    <!-- Page Title -->
    <div class="mb-8">
        <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <h1 class="text-3xl font-bold text-white mb-4 md:mb-0">All Movies</h1>

            <!-- Bouton Ajouter - Visible uniquement pour gestionnaires et admins -->
            @if(auth()->check() && in_array(auth()->user()->role, ['gestionnaire', 'admin']))
                <a
                    href="{{ route('films.create') }}"
                    class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium shadow-md w-full md:w-auto text-center"
                >
                    + Ajouter un film
                </a>
            @endif
        </div>

        <!-- Search Form -->
        <div class="max-w-2xl">
            <form method="GET" action="{{ route('films.index') }}" class="flex gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Rechercher par titre, réalisateur, genre..."
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-10 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500"
                    >
                </div>
                <button type="submit" class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium">
                    Rechercher
                </button>
                @if($search)
                    <a
                        href="{{ route('films.index', ['reset' => 1]) }}"
                        class="px-6 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors font-medium"
                    >
                        Réinitialiser
                    </a>
                @endif
            </form>
            @if($search)
                <div class="mt-4">
                    <p class="text-gray-400">
                        Résultats pour : <strong class="text-pink-500">"{{ $search }}"</strong>
                        <span class="text-gray-500">({{ $films->count() }} film(s) trouvé(s))</span>
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- Films Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-6">
        @forelse ($films as $film)
            <x-film-card :film="$film" />
        @empty
            <div class="col-span-full">
                <div class="text-center py-16">
                    <svg class="w-24 h-24 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                    </svg>
                    <p class="text-gray-500 text-lg">
                        @if($search)
                            Aucun film ne correspond à votre recherche "{{ $search }}".
                        @else
                            Aucun film n'a été trouvé dans la base de données.
                        @endif
                    </p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
