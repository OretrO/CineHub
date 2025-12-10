<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     * Accessible aux utilisateurs authentifiés (user, gestionnaire, admin)
     */
    public function store(Request $request, Film $film)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'film_id' => $film->id,
            'content' => $request->input('content'),
        ]);

        return redirect()->route('films.show', $film)
            ->with('success', 'Commentaire ajouté avec succès.');
    }

    /**
     * Update the specified comment in storage.
     * Accessible aux gestionnaires et administrateurs
     */
    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment->update([
            'content' => $request->input('content'),
        ]);

        return redirect()->route('films.show', $comment->film_id)
            ->with('success', 'Commentaire modifié avec succès.');
    }

    /**
     * Remove the specified comment from storage.
     * Accessible aux gestionnaires et administrateurs
     */
    public function destroy(Comment $comment)
    {
        $filmId = $comment->film_id;
        $comment->delete();

        return redirect()->route('films.show', $filmId)
            ->with('success', 'Commentaire supprimé avec succès.');
    }
}
