<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer un utilisateur avec le rôle admin
        User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'name' => 'Super Admin',
            'email' => 'admin@cinehub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Créer un utilisateur avec le rôle gestionnaire
        User::create([
            'nom' => 'Gestionnaire',
            'prenom' => 'Manager',
            'name' => 'Manager Gestionnaire',
            'email' => 'gestionnaire@cinehub.com',
            'password' => Hash::make('password'),
            'role' => 'gestionnaire',
        ]);

        // Créer un utilisateur avec le rôle user
        User::create([
            'nom' => 'Utilisateur',
            'prenom' => 'Simple',
            'name' => 'Simple Utilisateur',
            'email' => 'user@cinehub.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}

