@extends('layouts.app')

@section('title', 'Modifier un film - CinéFlix')

@section('content')
    <div class="px-8 py-6 max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-white mb-6">Modifier le film : <span class="text-pink-500">{{ $film->titre }}</span></h1>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-600 text-white rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('films.update', $film->id) }}" method="POST" class="space-y-5 bg-gray-800 p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div>
                <label for="titre" class="block text-gray-300 font-semibold mb-1">Titre</label>
                <input type="text" name="titre" id="titre" value="{{ old('titre', $film->titre) }}"
                       class="w-full bg-gray-700 text-white px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-pink-600"
                       placeholder="Titre du film">
            </div>

            <!-- Date de sortie -->
            <div>
                <label for="date_sortie" class="block text-gray-300 font-semibold mb-1">Date de sortie</label>
                <input type="date" name="date_sortie" id="date_sortie" value="{{ old('date_sortie', $film->date_sortie->format('Y-m-d')) }}"
                       class="w-full bg-gray-700 text-white px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-pink-600">
            </div>

            <!-- Synopsis -->
            <div>
                <label for="synopsis" class="block text-gray-300 font-semibold mb-1">Synopsis</label>
                <textarea name="synopsis" id="synopsis" rows="5"
                          class="w-full bg-gray-700 text-white px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-pink-600"
                          placeholder="Résumé du film">{{ old('synopsis', $film->synopsis) }}</textarea>
            </div>

            <!-- Boutons -->
            <div class="flex gap-4 mt-4">
                <button type="submit"
                        class="bg-pink-600 text-white px-6 py-2 rounded hover:bg-pink-700 transition-colors font-semibold">
                    Enregistrer
                </button>
                <a href="{{ route('films.show', $film->id) }}"
                   class="bg-gray-700 text-white px-6 py-2 rounded hover:bg-gray-600 transition-colors font-semibold">
                    Annuler
                </a>
            </div>
        </form>
    </div>
@endsection
