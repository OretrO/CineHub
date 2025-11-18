<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{
    // --------------------------
    //      LISTE DES FILMS
    // --------------------------
    public function index(Request $request)
    {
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

    // --------------------------
    //        AFFICHAGE FILM
    // --------------------------
    public function show($id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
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
}
