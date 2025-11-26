<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FilmSeeder extends Seeder
{
    /**
     * Exécute les seeds de la base de données.
     */
    public function run(): void
    {
        DB::table('films')->truncate();

        $films = [
            [
                'titre' => 'Inception',
                'realisateur' => 'Christopher Nolan',
                'genre' => 'Science-fiction',
                'date_sortie' => '2010-07-21',
                'synopsis' => 'Un voleur qui s\'approprie des secrets d\'entreprise via l\'utilisation de la technologie du partage de rêves se voit offrir une tâche inverse : implanter une idée dans l\'esprit d\'un PDG.',
                'duree' => 148,
                'note' => 4.8,
            ],
            [
                'titre' => 'Le Parrain',
                'realisateur' => 'Francis Ford Coppola',
                'genre' => 'Crime',
                'date_sortie' => '1972-10-18',
                'synopsis' => 'Le patriarche vieillissant d\'une dynastie de la mafia new-yorkaise passe le flambeau de son empire clandestin à son fils réticent.',
                'duree' => 175,
                'note' => 4.9,
            ],
            [
                'titre' => 'The Dark Knight',
                'realisateur' => 'Christopher Nolan',
                'genre' => 'Action',
                'date_sortie' => '2008-08-13',
                'synopsis' => 'Lorsque la menace connue sous le nom du Joker sème le trouble et le chaos parmi les habitants de Gotham, Batman doit accepter l\'un de ses plus grands défis psychologiques et physiques pour lutter contre l\'injustice.',
                'duree' => 152,
                'note' => 4.8,
            ],
            [
                'titre' => 'Pulp Fiction',
                'realisateur' => 'Quentin Tarantino',
                'genre' => 'Crime',
                'date_sortie' => '1994-10-26',
                'synopsis' => 'Les vies de deux tueurs à gages, d\'un boxeur, de la femme d\'un gangster et de deux braqueurs de diner s\'entremêlent dans quatre histoires de violence et de rédemption.',
                'duree' => 154,
                'note' => 4.7,
            ],
            [
                'titre' => 'Forrest Gump',
                'realisateur' => 'Robert Zemeckis',
                'genre' => 'Drame',
                'date_sortie' => '1994-10-05',
                'synopsis' => 'Les présidences de Kennedy et Johnson, la guerre du Vietnam, le scandale du Watergate et d\'autres événements historiques se déroulent à travers la perspective d\'un homme de l\'Alabama avec un QI de 75.',
                'duree' => 142,
                'note' => 4.6,
            ],
            [
                'titre' => 'La Ligne verte',
                'realisateur' => 'Frank Darabont',
                'genre' => 'Drame',
                'date_sortie' => '2000-03-01',
                'synopsis' => 'La vie des gardiens du couloir de la mort est affectée par l\'un de leurs détenus : un homme noir accusé de meurtre et de viol d\'enfants, mais qui possède un don mystérieux.',
                'duree' => 189,
                'note' => 4.7,
            ],
            [
                'titre' => 'Le Seigneur des Anneaux : Le Retour du roi',
                'realisateur' => 'Peter Jackson',
                'genre' => 'Fantasy',
                'date_sortie' => '2003-12-17',
                'synopsis' => 'Gandalf et Aragorn mènent le Monde des Hommes contre l\'armée de Sauron pour détourner son regard de Frodon et Sam, qui approchent du Mont du Destin avec l\'Anneau Unique.',
                'duree' => 201,
                'note' => 4.9,
            ],
            [
                'titre' => 'Intouchables',
                'realisateur' => 'Olivier Nakache & Éric Toledano',
                'genre' => 'Comédie dramatique',
                'date_sortie' => '2011-11-02',
                'synopsis' => 'Après un accident de parapente, un aristocrate engage un jeune homme de banlieue pour être son aide-soignant à domicile.',
                'duree' => 112,
                'note' => 4.5,
            ],
            [
                'titre' => 'Le Silence des agneaux',
                'realisateur' => 'Jonathan Demme',
                'genre' => 'Thriller',
                'date_sortie' => '1991-04-10',
                'synopsis' => 'Une jeune stagiaire du FBI doit obtenir l\'aide d\'un tueur en série cannibale, brillant et manipulateur, pour aider à arrêter un autre tueur en série qui écorche ses victimes.',
                'duree' => 118,
                'note' => 4.6,
            ],
            [
                'titre' => 'Matrix',
                'realisateur' => 'The Wachowskis',
                'genre' => 'Science-fiction',
                'date_sortie' => '1999-06-23',
                'synopsis' => 'Un pirate informatique apprend de mystérieux rebelles la vraie nature de sa réalité et son rôle dans la guerre contre ceux qui la contrôlent.',
                'duree' => 136,
                'note' => 4.7,
            ],
            [
                'titre' => 'Parasite',
                'realisateur' => 'Bong Joon-ho',
                'genre' => 'Thriller',
                'date_sortie' => '2019-06-05',
                'synopsis' => 'La cupidité et la discrimination de classe menacent la nouvelle relation symbiotique entre la riche famille Park et le clan pauvre des Kim.',
                'duree' => 132,
                'note' => 4.8,
            ],
            [
                'titre' => 'Le Voyage de Chihiro',
                'realisateur' => 'Hayao Miyazaki',
                'genre' => 'Animation',
                'date_sortie' => '2002-04-10',
                'synopsis' => 'Durant le déménagement de sa famille vers la banlieue, une fillette de 10 ans erre dans un monde gouverné par des dieux, des sorcières et des esprits, où les humains sont transformés en bêtes.',
                'duree' => 125,
                'note' => 4.7,
            ],
            [
                'titre' => 'Interstellar',
                'realisateur' => 'Christopher Nolan',
                'genre' => 'Science-fiction',
                'date_sortie' => '2014-11-05',
                'synopsis' => 'Une équipe d\'explorateurs voyage à travers un trou de ver dans l\'espace pour tenter d\'assurer la survie de l\'humanité.',
                'duree' => 169,
                'note' => 4.8,
            ],
            [
                'titre' => 'Gladiator',
                'realisateur' => 'Ridley Scott',
                'genre' => 'Historique',
                'date_sortie' => '2000-06-20',
                'synopsis' => 'Un ancien général romain cherche à se venger de l\'empereur corrompu qui a assassiné sa famille et l\'a réduit en esclavage.',
                'duree' => 155,
                'note' => 4.6,
            ],
            [
                'titre' => 'Django Unchained',
                'realisateur' => 'Quentin Tarantino',
                'genre' => 'Western',
                'date_sortie' => '2013-01-16',
                'synopsis' => 'Avec l\'aide d\'un chasseur de primes allemand, un esclave libéré se met en route pour sauver sa femme d\'un propriétaire de plantation brutal au Mississippi.',
                'duree' => 165,
                'note' => 4.5,
            ],
            [
                'titre' => 'Blade Runner 2049',
                'realisateur' => 'Denis Villeneuve',
                'genre' => 'Science-fiction',
                'date_sortie' => '2017-10-04',
                'synopsis' => 'La découverte par un jeune blade runner d\'un secret enfoui depuis longtemps le conduit à retrouver un ancien blade runner porté disparu depuis 30 ans.',
                'duree' => 164,
                'note' => 4.4,
            ],
            [
                'titre' => 'Mad Max: Fury Road',
                'realisateur' => 'George Miller',
                'genre' => 'Action',
                'date_sortie' => '2015-05-13',
                'synopsis' => 'Dans un désert post-apocalyptique, une femme se rebelle contre un tyran à la recherche de sa patrie avec l\'aide d\'un groupe de prisonnières et d\'un vagabond nommé Max.',
                'duree' => 120,
                'note' => 4.6,
            ],
            [
                'titre' => 'Joker',
                'realisateur' => 'Todd Phillips',
                'genre' => 'Drame',
                'date_sortie' => '2019-10-09',
                'synopsis' => 'À Gotham en 1981, un comédien de stand-up en difficulté bascule dans la folie et le chaos, devenant une figure de contre-culture révolutionnaire.',
                'duree' => 122,
                'note' => 4.5,
            ],
            [
                'titre' => 'La Haine',
                'realisateur' => 'Mathieu Kassovitz',
                'genre' => 'Drame',
                'date_sortie' => '1995-05-31',
                'synopsis' => 'Le film suit 24 heures de la vie de trois jeunes amis de la banlieue parisienne, le lendemain d\'une nuit d\'émeutes violentes.',
                'duree' => 98,
                'note' => 4.7,
            ],
            [
                'titre' => 'Oppenheimer',
                'realisateur' => 'Christopher Nolan',
                'genre' => 'Biopic',
                'date_sortie' => '2023-07-19',
                'synopsis' => 'L\'histoire du scientifique américain J. Robert Oppenheimer et de son rôle dans le développement de la bombe atomique.',
                'duree' => 180,
                'note' => 4.6,
            ],
        ];

        $now = now();
        foreach ($films as &$film) {
            $film['created_at'] = $now;
            $film['updated_at'] = $now;
        }

        DB::table('films')->insert($films);
    }
}
