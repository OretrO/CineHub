<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule; // Importation nécessaire pour les règles avancées

class Film extends Model
{
    /** @use HasFactory<\Database\Factories\FilmFactory> */
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titre',
        'date_sortie',
        'synopsis',
        'duree',
        'note',
        'image',
        'video',
    ];

    /**
     * Les attributs qui doivent être convertis en types natifs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'note' => 'float',
        'date_sortie' => 'date', // Important pour que Laravel traite la date comme un objet Carbon
    ];

    /**
     * Règles de validation pour la création et la mise à jour d'un film.
     * C'est une bonne pratique de les garder avec le modèle.
     *
     * @var array<string, mixed>
     */
    public static array $rules = [
        'titre' => 'required|string|max:255',
        'date_sortie' => 'required|date',
        'synopsis' => 'nullable|string',
        'duree' => 'required|integer|min:1',
        'note' => 'nullable|numeric|between:0,5',
        'video' => 'nullable|string|max:255',
    ];

    /**
     * Get the film's comments.
     */
    public function commentaires()
    {
        return $this->hasMany(Commentaire::class);
    }
}
