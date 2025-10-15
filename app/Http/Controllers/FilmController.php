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
    public function index()
    {
        // Récupère tous les films de la base de données.
        // On les ordonne par date de sortie la plus récente en premier pour un meilleur affichage.
        $films = Film::orderBy('date_sortie', 'desc')->get();

        // Retourne la vue 'films.index' et lui passe la variable 'films'.
        return view('films.index', [
            'films' => $films,
        ]);
    }
}
