<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Watchlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{
    // --------------------------
    //      LISTE DES FILMS
    // --------------------------
    public function index(Request $request)
    {
        // Vérifier si c'est une réinitialisation (paramètre reset=1)
        if ($request->has('reset')) {
            // Supprimer le cookie de recherche
            return redirect()->route('films.index')
                ->withCookie(cookie()->forget('film_search'));
        }

        // Logique de recherche (identique à la vôtre)
        if ($request->exists('search')){
            $search = $request->input('search');
        } else {
            $search = $request->cookie('film_search');
        }

        $query = Film::orderBy('date_sortie', 'desc');

        if ($search) {
            $query->where('titre', 'like', "%{$search}%")
                ->orWhere('realisateur', 'like', "%{$search}%")
                ->orWhere('genre', 'like', "%{$search}%");
        }

        $films = $query->get();

        $response = response()->view('films.index', [
            'films' => $films,
            'search' => $search,
        ]);

        if ($search) {
            $response->cookie('film_search', $search, 60 * 24 * 30); // 30 jours
        }

        return $response;
    }

    /**
     * Affiche le formulaire de création d'un film.
     */
    public function create()
    {
        return view('films.create');
    }

    /**
     * Enregistre un nouveau film en base de données.
     */
    public function store(Request $request)
    {
        // 1. Validation (utilise les règles du modèle, y compris la nouvelle règle 'image')
        $validated = $request->validate(Film::$rules);

        // 2. Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // On crée un nom de fichier unique pour éviter les conflits
            $filename = time() . '_' . $file->getClientOriginalName();

            // On déplace le fichier vers public/images/posters
            // (Assurez-vous que ce dossier existe et est inscriptible !)
            $file->move(public_path('images/posters'), $filename);

            // On ajoute le nom du fichier au tableau $validated pour l'enregistrement
            $validated['image'] = $filename;
        }

        // 3. Création du film en base de données
        // $validated contient maintenant : titre, synopsis, ... ET le nom de l'image
        Film::create($validated);

        // 4. Redirection avec message de succès
        return redirect()->route('films.index')
            ->with('success', 'Le film a été ajouté avec succès.');
    }


    /**
     * Affiche les détails d'un film (exemple)
     * Vous en aurez besoin si vous cliquez sur une carte de film
     */
    public function show( Request $request, $id)
    {
        $film = Film::findOrFail($id);

        // Vérifier si le film est dans la watchlist
        $sessionId = $request->session()->getId();
        $isInWatchlist = Watchlist::where('film_id', $id)
            ->where('session_id', $sessionId)
            ->exists();

        return view('films.show', compact('film', 'isInWatchlist'));
    }

    // --------------------------
    //        SUPPRESSION FILM
    // --------------------------
    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }

    // --------------------------
    //   FORMULAIRE DE MODIFICATION
    // --------------------------
    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', compact('film'));
    }

    // --------------------------
    //        MISE À JOUR FILM
    // --------------------------
    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        // Validation
        $request->validate([
            'titre'       => 'required|string|max:255',
            'date_sortie' => 'required|date',
            'synopsis'    => 'nullable|string',
        ]);

        // Mise à jour
        $film->update([
            'titre'       => $request->titre,
            'date_sortie' => $request->date_sortie,
            'synopsis'    => $request->synopsis,
        ]);

        return redirect()
            ->route('films.show', $film->id)
            ->with('success', 'Film modifié avec succès.');
    }

    // --------------------------
    //        LECTEUR VIDEO
    // --------------------------
    public function player(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        // Vérifier si le film est dans la watchlist
        $sessionId = $request->session()->getId();
        $isInWatchlist = Watchlist::where('film_id', $id)
            ->where('session_id', $sessionId)
            ->exists();

        // Résoudre l'URL de la vidéo en cherchant dans plusieurs dossiers publics
        $videoUrl = null;
        if (!empty($film->video)) {
            $candidates = ['videos', 'video', 'assets/videos'];
            foreach ($candidates as $dir) {
                $path = public_path($dir . DIRECTORY_SEPARATOR . $film->video);
                if (file_exists($path)) {
                    $videoUrl = asset($dir . '/' . $film->video);
                    break;
                }
            }

            // Si le fichier n'existe pas physiquement, on tente quand même l'URL dans 'videos'
            if (!$videoUrl) {
                $videoUrl = asset('videos/' . $film->video);
            }
        }

        return view('films.player', compact('film', 'isInWatchlist', 'videoUrl'));
    }
}
