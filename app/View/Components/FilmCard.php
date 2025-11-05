<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Film;

class FilmCard extends Component
{
    /**
     * L'instance du film.
     *
     * @var \App\Models\Film
     */
    public $film;

    /**
     * Crée une nouvelle instance du composant.
     *
     * @param \App\Models\Film $film
     * @return void
     */
    public function __construct(Film $film)
    {
        $this->film = $film;
    }

    /**
     * Obtenir la vue / le contenu qui représente le composant.
     */
    public function render(): View|Closure|string
    {
        return view('components.film-card');
    }
}
