@extends('layouts.app')

@section('title', 'Mon Profil - CineHub')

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

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Mon Profil</h1>
            <p class="text-gray-400">Gérez vos informations personnelles et vos paramètres</p>
        </div>

        <!-- Profile Info Card -->
        <div class="bg-gray-800 rounded-xl p-6 mb-6">
            <div class="flex items-center gap-6 mb-6">
                <div class="w-24 h-24 bg-gradient-to-br from-pink-500 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                    {{ strtoupper(substr($user->prenom ?? 'U', 0, 1)) }}{{ strtoupper(substr($user->nom ?? 'N', 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-gray-400">{{ $user->email }}</p>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <form method="POST" action="{{ route('profil.update') }}" class="border-t border-gray-700 pt-6">
                @csrf
                @method('PUT')

                <h3 class="text-xl font-semibold text-white mb-4">Informations personnelles</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Prénom</label>
                        <input type="text" name="prenom" value="{{ old('prenom', $user->prenom) }}" required
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500 @error('prenom') border-red-500 @enderror">
                        @error('prenom')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom', $user->nom) }}" required
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500 @error('nom') border-red-500 @enderror">
                        @error('nom')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-pink-600 to-red-600 text-white font-semibold rounded-lg hover:from-pink-700 hover:to-red-700 transition-all duration-300">
                    Mettre à jour le profil
                </button>
            </form>
        </div>

        <!-- Change Password Card -->
        <div class="bg-gray-800 rounded-xl p-6 mb-6">
            <form method="POST" action="{{ route('profil.password') }}">
                @csrf
                @method('PUT')

                <h3 class="text-xl font-semibold text-white mb-4">Changer le mot de passe</h3>

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Mot de passe actuel</label>
                        <input type="password" name="current_password" required
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500 @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nouveau mot de passe</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500 @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:border-pink-500">
                    </div>
                </div>

                <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    Changer le mot de passe
                </button>
            </form>
        </div>

        <!-- Danger Zone -->
        <div class="bg-red-900/20 border border-red-800 rounded-xl p-6">
            <h3 class="text-xl font-semibold text-red-400 mb-4">Zone dangereuse</h3>
            <p class="text-gray-400 mb-4">La suppression de votre compte est irréversible. Toutes vos données seront définitivement supprimées.</p>

            <form method="POST" action="{{ route('profil.delete') }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition-colors">
                    Supprimer mon compte
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

