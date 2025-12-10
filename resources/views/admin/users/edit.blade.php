@extends('layouts.app')

@section('title', 'Modifier un Utilisateur - CinéFlix')

@section('content')
<div class="px-8 py-6">
    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center text-sm text-gray-400">
        <a href="{{ route('admin.users.index') }}" class="hover:text-white transition-colors">Gestion des utilisateurs</a>
        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-white">Modifier {{ $user->name }}</span>
    </nav>

    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Modifier l'Utilisateur</h1>
        <p class="text-gray-400 mt-2">Modifier les informations de {{ $user->name }}</p>
    </div>

    <!-- Formulaire -->
    <div class="max-w-3xl">
        <div class="bg-gray-800 rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <!-- Informations personnelles -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Informations Personnelles
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nom -->
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-300 mb-2">
                                Nom <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="nom"
                                id="nom"
                                value="{{ old('nom', $user->nom) }}"
                                required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent @error('nom') border-red-500 @enderror"
                            >
                            @error('nom')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prénom -->
                        <div>
                            <label for="prenom" class="block text-sm font-medium text-gray-300 mb-2">
                                Prénom <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="prenom"
                                id="prenom"
                                value="{{ old('prenom', $user->prenom) }}"
                                required
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent @error('prenom') border-red-500 @enderror"
                            >
                            @error('prenom')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Nom d'utilisateur -->
                    <div class="mt-6">
                        <label for="name" class="block text-sm font-medium text-gray-300 mb-2">
                            Nom d'utilisateur <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent @error('name') border-red-500 @enderror"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mt-6">
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent @error('email') border-red-500 @enderror"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Sécurité (optionnel) -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Modifier le Mot de Passe (optionnel)
                    </h2>

                    <div class="bg-blue-900 bg-opacity-30 border border-blue-700 rounded-lg p-4 mb-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-blue-300">Laissez ces champs vides si vous ne souhaitez pas changer le mot de passe</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nouveau mot de passe -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                                Nouveau mot de passe
                            </label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent @error('password') border-red-500 @enderror"
                                placeholder="••••••••"
                            >
                            @error('password')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirmer nouveau mot de passe -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">
                                Confirmer le nouveau mot de passe
                            </label>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-600 focus:border-transparent"
                                placeholder="••••••••"
                            >
                        </div>
                    </div>
                </div>

                <!-- Rôle -->
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Rôle et Permissions
                    </h2>

                    <div class="space-y-4">
                        <!-- Utilisateur -->
                        <label class="flex items-start p-4 bg-gray-700 rounded-lg cursor-pointer hover:bg-gray-650 transition-colors border-2 border-transparent has-[:checked]:border-blue-600">
                            <input
                                type="radio"
                                name="role"
                                value="user"
                                {{ old('role', $user->role) === 'user' ? 'checked' : '' }}
                                class="mt-1 text-blue-600 focus:ring-blue-600"
                            >
                            <div class="ml-3 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-600 text-white">Utilisateur</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Accès standard : consultation, commentaires, watchlist</p>
                            </div>
                        </label>

                        <!-- Gestionnaire -->
                        <label class="flex items-start p-4 bg-gray-700 rounded-lg cursor-pointer hover:bg-gray-650 transition-colors border-2 border-transparent has-[:checked]:border-green-600">
                            <input
                                type="radio"
                                name="role"
                                value="gestionnaire"
                                {{ old('role', $user->role) === 'gestionnaire' ? 'checked' : '' }}
                                class="mt-1 text-green-600 focus:ring-green-600"
                            >
                            <div class="ml-3 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-600 text-white">Gestionnaire</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Gestion des films et commentaires</p>
                            </div>
                        </label>

                        <!-- Administrateur -->
                        <label class="flex items-start p-4 bg-gray-700 rounded-lg cursor-pointer hover:bg-gray-650 transition-colors border-2 border-transparent has-[:checked]:border-purple-600">
                            <input
                                type="radio"
                                name="role"
                                value="admin"
                                {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}
                                class="mt-1 text-purple-600 focus:ring-purple-600"
                            >
                            <div class="ml-3 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-600 text-white">Administrateur</span>
                                </div>
                                <p class="text-sm text-gray-400 mt-1">Accès complet à toutes les fonctionnalités</p>
                            </div>
                        </label>
                    </div>

                    @error('role')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Informations supplémentaires -->
                <div class="mb-8 p-4 bg-gray-750 rounded-lg">
                    <h3 class="text-sm font-semibold text-gray-300 mb-2">Informations</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-400">
                        <div>
                            <span class="font-medium">Créé le :</span>
                            {{ $user->created_at->format('d/m/Y à H:i') }}
                        </div>
                        <div>
                            <span class="font-medium">Dernière modification :</span>
                            {{ $user->updated_at->format('d/m/Y à H:i') }}
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-700">
                    <a
                        href="{{ route('admin.users.index') }}"
                        class="px-6 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors font-medium"
                    >
                        Annuler
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors font-medium flex items-center gap-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

