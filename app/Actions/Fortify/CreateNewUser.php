<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'password' => $this->passwordRules(),
        ], [
            // Messages d'erreur personnalisés
            'nom.required' => 'Le nom est requis.',
            'nom.string' => 'Le nom doit être une chaîne de caractères.',
            'nom.max' => 'Le nom ne doit pas dépasser :max caractères.',

            'prenom.required' => 'Le prénom est requis.',
            'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
            'prenom.max' => 'Le prénom ne doit pas dépasser :max caractères.',

            'email.required' => "L'adresse e-mail est requise.",
            'email.email' => "L'adresse e-mail doit être une adresse valide.",
            'email.max' => "L'adresse e-mail ne doit pas dépasser :max caractères.",

            'password.required' => 'Le mot de passe est requis.',
        ])->validate();

        return User::create([
            // Construire le nom complet à partir du prénom + nom
            'name' => trim(($input['prenom'] ?? '') . ' ' . ($input['nom'] ?? '')),
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
