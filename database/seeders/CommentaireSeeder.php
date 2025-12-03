<?php

namespace Database\Seeders;

use App\Models\Commentaire;
use App\Models\Film;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommentaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supprimer les commentaires existants
        Commentaire::truncate();

        $films = Film::all();
        $users = User::where('role', 'user')->get();

        if ($films->isEmpty() || $users->isEmpty()) {
            $this->command->warn('⚠️ Aucun film ou utilisateur trouvé. Veuillez d\'abord exécuter FilmSeeder et UserSeeder.');
            return;
        }

        $commentairesData = [
            // Commentaires pour Inception
            [
                'film_titre' => 'Inception',
                'user_email' => 'marie.dupont@example.com',
                'titre' => 'Un chef-d\'œuvre de science-fiction',
                'content' => 'Inception est un film absolument brillant ! La complexité de l\'intrigue et les effets visuels sont époustouflants. Christopher Nolan a créé un univers fascinant qui nous fait réfléchir sur la nature de la réalité.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'Inception',
                'user_email' => 'pierre.martin@example.com',
                'titre' => 'Complexe mais captivant',
                'content' => 'J\'ai dû regarder le film deux fois pour tout comprendre, mais ça valait le coup. Les scènes d\'action dans les rêves sont incroyables.',
                'note' => 4.5,
                'statut' => 'validé',
            ],
            // Commentaires pour Le Parrain
            [
                'film_titre' => 'Le Parrain',
                'user_email' => 'sophie.bernard@example.com',
                'titre' => 'Le meilleur film de tous les temps',
                'content' => 'Un classique absolu. Les performances d\'acteur, la mise en scène, la musique... tout est parfait. Marlon Brando est légendaire dans ce rôle.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'Le Parrain',
                'user_email' => 'lucas.petit@example.com',
                'titre' => 'Une œuvre intemporelle',
                'content' => 'Même après toutes ces années, Le Parrain reste une référence du cinéma. L\'histoire de la famille Corleone est captivante du début à la fin.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            // Commentaires pour The Dark Knight
            [
                'film_titre' => 'The Dark Knight',
                'user_email' => 'emma.dubois@example.com',
                'titre' => 'Heath Ledger est incroyable',
                'content' => 'La performance de Heath Ledger en tant que Joker est légendaire. Ce film transcende le genre des films de super-héros.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'The Dark Knight',
                'user_email' => 'thomas.moreau@example.com',
                'titre' => 'Le meilleur film Batman',
                'content' => 'Christopher Nolan a su donner une profondeur et une noirceur au personnage de Batman. Les scènes d\'action sont spectaculaires.',
                'note' => 4.8,
                'statut' => 'validé',
            ],
            // Commentaires pour Pulp Fiction
            [
                'film_titre' => 'Pulp Fiction',
                'user_email' => 'marie.dupont@example.com',
                'titre' => 'Le style Tarantino à son meilleur',
                'content' => 'Les dialogues sont géniaux, la narration non linéaire est brillante. Un film culte qui a marqué le cinéma des années 90.',
                'note' => 4.7,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'Pulp Fiction',
                'user_email' => 'pierre.martin@example.com',
                'titre' => 'Trop violent pour moi',
                'content' => 'J\'apprécie le style et les dialogues, mais la violence gratuite m\'a un peu gêné. Cela dit, je comprends pourquoi ce film est culte.',
                'note' => 3.5,
                'statut' => 'validé',
            ],
            // Commentaires pour Forrest Gump
            [
                'film_titre' => 'Forrest Gump',
                'user_email' => 'sophie.bernard@example.com',
                'titre' => 'Émouvant et inspirant',
                'content' => 'Un film magnifique qui fait rire et pleurer. Tom Hanks livre une performance exceptionnelle. Un message d\'espoir universel.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'Forrest Gump',
                'user_email' => 'lucas.petit@example.com',
                'titre' => 'Un classique familial',
                'content' => 'Ce film est parfait pour toute la famille. L\'histoire de Forrest est touchante et pleine de leçons de vie.',
                'note' => 4.5,
                'statut' => 'validé',
            ],
            // Commentaires pour Intouchables
            [
                'film_titre' => 'Intouchables',
                'user_email' => 'emma.dubois@example.com',
                'titre' => 'Hilarant et touchant',
                'content' => 'Ce film français est un vrai bijou ! Le duo Omar Sy et François Cluzet est parfait. Un mélange réussi d\'humour et d\'émotion.',
                'note' => 5.0,
                'statut' => 'validé',
            ],
            [
                'film_titre' => 'Intouchables',
                'user_email' => 'thomas.moreau@example.com',
                'titre' => 'Une belle leçon d\'humanité',
                'content' => 'Au-delà de la comédie, c\'est un film qui parle de différence, d\'amitié et de dépassement de soi. Magnifique.',
                'note' => 4.8,
                'statut' => 'validé',
            ],
            // Commentaire en attente de modération
            [
                'film_titre' => 'Matrix',
                'user_email' => 'marie.dupont@example.com',
                'titre' => 'Révolutionnaire pour son époque',
                'content' => 'Les effets spéciaux étaient incroyables pour 1999. Le concept de la Matrix reste fascinant.',
                'note' => 4.7,
                'statut' => 'en_attente',
            ],
            // Commentaire supprimé
            [
                'film_titre' => 'Le Silence des agneaux',
                'user_email' => 'pierre.martin@example.com',
                'titre' => 'Commentaire inapproprié',
                'content' => 'Ce commentaire a été supprimé car il contenait du contenu inapproprié.',
                'note' => 1.0,
                'statut' => 'supprimé',
            ],
        ];

        $count = 0;
        foreach ($commentairesData as $commentaireData) {
            $film = $films->where('titre', $commentaireData['film_titre'])->first();
            $user = $users->where('email', $commentaireData['user_email'])->first();

            if ($film && $user) {
                Commentaire::create([
                    'titre' => $commentaireData['titre'],
                    'content' => $commentaireData['content'],
                    'note' => $commentaireData['note'],
                    'statut' => $commentaireData['statut'],
                    'user_id' => $user->id,
                    'film_id' => $film->id,
                ]);
                $count++;
            }
        }

        $this->command->info("✅ {$count} commentaires créés avec succès");
        $this->command->info("   - Validés: " . Commentaire::where('statut', 'validé')->count());
        $this->command->info("   - En attente: " . Commentaire::where('statut', 'en_attente')->count());
        $this->command->info("   - Supprimés: " . Commentaire::where('statut', 'supprimé')->count());
    }
}

