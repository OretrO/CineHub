<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class FilmController extends Controller
{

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

    public function show($id)
    {
        $film = Film::findOrFail($id);
        return view('films.show', compact('film'));
    }

    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès.');
    }
}
