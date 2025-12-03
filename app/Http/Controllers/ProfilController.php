<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('profil.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(\App\Models\User::class)->ignore($user->id)],
        ], [
            'nom.required' => 'Le nom est requis.',
            'prenom.required' => 'Le prénom est requis.',
            'email.required' => "L'adresse email est requise.",
            'email.email' => "L'adresse email doit être valide.",
            'email.unique' => 'Cet email est déjà utilisé.',
        ]);

        $user->nom = $data['nom'];
        $user->prenom = $data['prenom'];
        $user->name = trim($data['prenom'].' '.$data['nom']);
        $user->email = $data['email'];
        $user->save();

        return redirect()->route('profil.show')->with('status', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ],[
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'current_password.required' => 'Le mot de passe actuel est requis.',
            'password.required' => 'Le nouveau mot de passe est requis.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('profil.edit')->with('status', 'Mot de passe mis à jour avec succès.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        // Delete the user
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Votre compte a été supprimé avec succès.');
    }
}
