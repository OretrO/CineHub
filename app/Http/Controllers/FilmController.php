<?php

namespace App\Http\Controllers;

use App\Models\Film; // N'oubliez pas d'importer le modèle Film
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Affiche une liste de toutes les ressources.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Film::orderBy('date_sortie', 'desc');
        if ($search) {
            $query->where('titre', 'like', "%{$search}%");
        }
        $films = $query->get();
        return view('films.index', [
            'films' => $films,
        ]);
    }
}
