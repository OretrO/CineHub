@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Connexion</h2>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('email') border-red-500 @enderror">

                    @error('email')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('password') border-red-500 @enderror">

                    @error('password')
                    <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6 flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="mr-2 leading-tight" {{ old('remember') ? 'checked' : '' }}>
                    <label class="text-sm text-gray-700" for="remember">
                        Se souvenir de moi
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                        Se connecter
                    </button>
                </div>

                <div class="text-center mt-4">
                    <a class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800" href="{{ route('register') }}">
                        Pas encore de compte ? S'inscrire
                    </a>
                </div>

                @if (Route::has('password.request'))
                    <div class="text-center mt-2">
                        <a class="inline-block align-baseline text-xs text-gray-500 hover:text-gray-800" href="{{ route('password.request') }}">
                            Mot de passe oublié ?
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection
