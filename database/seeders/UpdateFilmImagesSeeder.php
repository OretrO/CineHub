<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateFilmImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Associer les images aux films
        $filmImages = [
            'Inception' => 'inception.jpg',
            'Le Parrain' => 'le parain.webp',
            'The Dark Knight' => 'batman.jpg',
            'Pulp Fiction' => 'pulp fiction.jpg',
            'Forrest Gump' => 'forrest gump.webp',
            'La Ligne verte' => 'la ligne verte.webp',
            'Le Seigneur des Anneaux : Le Retour du roi' => 'seigneur des anneaux.jpg',
            'Intouchables' => 'intouchable.jpg',
            'Le Silence des agneaux' => 'silence des agneaux.jpg',
            'Parasite' => 'parasite.jpg',
            'Le Voyage de Chihiro' => 'chihiro.webp',
            'Interstellar' => 'Interstellar.jpg',
            'Gladiator' => 'Gladiator.jpg',
            'Django Unchained' => 'Django.jpg',
            'Blade Runner 2049' => 'blade runner 2049.jpg',
            'Mad Max: Fury Road' => 'Mad Max.jpg',
            'Joker' => 'joker.jpg',
            'La Haine' => 'la haine.jpg',
            'Oppenheimer' => 'oppenheimer.jpg',
            'Matrix' => 'matrix.jpg',
        ];

        foreach ($filmImages as $titre => $image) {
            DB::table('films')
                ->where('titre', $titre)
                ->update(['image' => $image]);
        }

        $this->command->info('Images des films mises à jour avec succès !');
    }
}
