@extends('layouts.app')

@if (session('success'))
    <div class="bg-green-500 text-white px-6 py-4 rounded-lg mb-4 flex items-center justify-between">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="bg-red-500 text-white px-6 py-4 rounded-lg mb-4 flex items-center justify-between">
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="text-white hover:text-gray-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@section('title', 'Movies - CineHub')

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
        <h1 class="text-3xl font-bold text-white mb-4">All Movies</h1>
        <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <h1 class="text-3xl font-bold text-white">All Movies</h1>

            <!-- === BOUTON AJOUTÉ === -->
            <a
                href="{{ route('films.create') }}"
                class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium shadow-md w-full md:w-auto text-center"
            >
                + Ajouter un film
            </a>
        </div>

        <!-- === MESSAGE DE SUCCÈS AJOUTÉ === -->
        @if (session('success'))
            <div class="mb-6 bg-green-800 border border-green-600 text-green-100 px-4 py-3 rounded-lg relative" role="alert">
                <strong class="font-bold">Succès !</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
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
                        href="{{ route('films.index') }}"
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
            <div class="group cursor-pointer">
                <div class="relative aspect-[2/3] rounded-lg overflow-hidden bg-gray-800 mb-3">
                    <!-- Image du film -->
                    @if(isset($film->image) && $film->image)
                        <img src="{{ asset('images/posters/' . $film->image) }}"
                             alt="{{ $film->titre }}"
                             class="absolute inset-0 w-full h-full object-cover"
                             onerror="this.onerror=null; this.src='{{ asset('images/placeholder-poster.svg') }}'">
                    @else
                        <img src="{{ asset('images/placeholder-poster.svg') }}"
                             alt="{{ $film->titre }}"
                             class="absolute inset-0 w-full h-full object-cover">
                    @endif

                    <!-- Rating Badge -->
                    <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded">
                        {{ number_format($film->note * 20, 0) }}%
                    </div>

                    <!-- Duration Badge -->
                    <div class="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                        {{ $film->duree }}min
                    </div>

                    <!-- Hover Overlay -->
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-70 transition-all duration-300 flex flex-col items-center justify-center p-4">
                        <svg class="w-16 h-16 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/>
                        </svg>
                        <p class="text-white text-xs text-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 line-clamp-3">
                            {{ $film->synopsis }}
                        </p>
                    </div>
                </div>

                <h3 class="text-white font-medium text-sm group-hover:text-pink-500 transition-colors line-clamp-2 mb-1">
                    {{ $film->titre }}
                </h3>
                <p class="text-gray-500 text-xs">{{ $film->date_sortie->format('YYYY') }}</p>
                <div class="flex items-center gap-1 mt-1">
                    <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-gray-400 text-xs">{{ number_format($film->note, 1) }}/5</span>
                </div>
            </div>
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
