<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supprimer les utilisateurs existants
        User::truncate();

        // Créer un administrateur
        User::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'name' => 'Super Admin',
            'email' => 'admin@cinehub.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Créer un modérateur
        User::create([
            'nom' => 'Moderator',
            'prenom' => 'John',
            'name' => 'John Moderator',
            'email' => 'moderator@cinehub.com',
            'password' => Hash::make('password'),
            'role' => 'moderator',
            'email_verified_at' => now(),
        ]);

        // Créer plusieurs utilisateurs normaux
        User::create([
            'nom' => 'Dupont',
            'prenom' => 'Marie',
            'name' => 'Marie Dupont',
            'email' => 'marie.dupont@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'nom' => 'Martin',
            'prenom' => 'Pierre',
            'name' => 'Pierre Martin',
            'email' => 'pierre.martin@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'nom' => 'Bernard',
            'prenom' => 'Sophie',
            'name' => 'Sophie Bernard',
            'email' => 'sophie.bernard@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'nom' => 'Petit',
            'prenom' => 'Lucas',
            'name' => 'Lucas Petit',
            'email' => 'lucas.petit@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'nom' => 'Dubois',
            'prenom' => 'Emma',
            'name' => 'Emma Dubois',
            'email' => 'emma.dubois@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'nom' => 'Moreau',
            'prenom' => 'Thomas',
            'name' => 'Thomas Moreau',
            'email' => 'thomas.moreau@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ 8 utilisateurs créés avec succès (1 admin, 1 modérateur, 6 utilisateurs)');
    }
}

