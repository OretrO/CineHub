<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des Films</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f4f5; /* Couleur de fond gris clair */
        }
    </style>
</head>
<body class="antialiased">
<div class="container mx-auto px-4 py-8">

    <h1 class="text-4xl font-bold text-gray-800 text-center mb-10">
        Catalogue de Films
    </h1>

    <!-- Formulaire de recherche -->
    <form method="GET" action="{{ route('films.index') }}" class="mb-8 flex justify-center gap-4">
        <input
            type="text"
            name="search"
            value="{{ $search ?? '' }}"
            placeholder="Rechercher par titre, réalisateur, genre..."
            class="px-4 py-2 border rounded-lg w-80"
        >
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Rechercher
        </button>

        @if($search)
            <a
                href="{{ route('films.index') }}"
                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition"
            >
                Réinitialiser
            </a>
        @endif
    </form>

    <!-- Message si recherche active -->
    @if($search)
        <div class="mb-6 text-center">
            <p class="text-gray-600">
                Résultats pour : <strong class="text-blue-600">"{{ $search }}"</strong>
                <span class="text-gray-400">({{ $films->count() }} film(s) trouvé(s))</span>
            </p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse ($films as $film)

            <x-film-card :film="$film" />

        @empty
            <p class="col-span-full text-center text-gray-500 text-lg">
                @if($search)
                    Aucun film ne correspond à votre recherche "{{ $search }}".
                @else
                    Aucun film n'a été trouvé dans la base de données.
                @endif
            </p>
        @endforelse
    </div>

</div>
</body>
</html>
