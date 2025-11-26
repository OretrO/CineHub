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
        ]);

        $user->nom = $data['nom'];
        $user->prenom = $data['prenom'];
        $user->name = trim($data['prenom'].' '.$data['nom']);
        $user->email = $data['email'];
        $user->save();

        return redirect()->route('profil.show')->with('status', 'Profil mis à jour.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ],[
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('profil.edit')->with('status', 'Mot de passe mis à jour.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        // delete the user
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Compte supprimé.');
    }
}
