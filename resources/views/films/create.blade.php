@extends('layouts.app')

@section('title', 'Ajouter un film - CinéFlix')

@section('content')
    <div class="px-8 py-6">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-white mb-8">Ajouter un nouveau film</h1>

            <!-- Affichage des erreurs de validation -->
            @if ($errors->any())
                <div class="mb-6 bg-red-800 border border-red-600 text-red-100 px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold">Oups !</strong>
                    <span class="block sm:inline">Il y a eu des problèmes avec votre saisie.</span>
                    <ul class="mt-3 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulaire -->
            <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">                @csrf

                <!-- Champ Titre -->
                <div class="mb-6">
                    <label for="titre" class="block mb-2 text-sm font-medium text-gray-300">Titre</label>
                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        value="{{ old('titre') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('titre') border-red-500 @enderror"
                        placeholder="Titre du film"
                        required
                    >
                    @error('titre')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Réalisateur -->
                <div class="mb-6">
                    <label for="realisateur" class="block mb-2 text-sm font-medium text-gray-300">Réalisateur</label>
                    <input
                        type="text"
                        id="realisateur"
                        name="realisateur"
                        value="{{ old('realisateur') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('realisateur') border-red-500 @enderror"
                        placeholder="Nom du réalisateur"
                        required
                    >
                    @error('realisateur')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Genre -->
                <div class="mb-6">
                    <label for="genre" class="block mb-2 text-sm font-medium text-gray-300">Genre</label>
                    <input
                        type="text"
                        id="genre"
                        name="genre"
                        value="{{ old('genre') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('genre') border-red-500 @enderror"
                        placeholder="Ex: Action, Comédie, Drame..."
                        required
                    >
                    @error('genre')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Description -->
                <div class="mb-6">
                    <label for="synopsis" class="block mb-2 text-sm font-medium text-gray-300">Description / Synopsis</label>
                    <textarea
                        id="synopsis"
                        name="synopsis"
                        rows="5"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('description') border-red-500 @enderror"
                        placeholder="Entrez une courte description..."
                        required
                    >{{ old('synopsis') }}</textarea>
                    @error('synopsis')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Durée -->
                <div class="mb-6">
                    <label for="duree" class="block mb-2 text-sm font-medium text-gray-300">Durée (en minutes)</label>
                    <input
                        type="number"
                        id="duree"
                        name="duree"
                        value="{{ old('duree') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('duree') border-red-500 @enderror"
                        placeholder="Durée du film en minutes"
                        required
                    >
                    @error('duree')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Sortie -->
                <div class="mb-6">
                    <label for="date_sortie" class="block mb-2 text-sm font-medium text-gray-300">Année de sortie</label>
                    <input
                        type="date"
                        id="date_sortie"
                        name="date_sortie"
                        value="{{ old('sortie') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('sortie') border-red-500 @enderror"
                        placeholder="Année de sortie du film"
                        required
                    >
                    @error('date_sortie')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Média (URL) -->
                <div class="mb-8">
                    <label for="image" class="block mb-2 text-sm font-medium text-gray-300">Média (URL de l'affiche)</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        value="{{ old('image') }}"
                        class="w-full bg-gray-800 text-gray-100 rounded-lg pl-4 pr-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-600 placeholder-gray-500 border border-gray-700 @error('media') border-red-500 @enderror"
                        placeholder="image.jpg"
                        required
                    >
                    @error('image')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bouton de soumission -->
                <div class="flex justify-end">
                    <button type="submit" class="px-8 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium shadow-lg">
                        Créer le film
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
