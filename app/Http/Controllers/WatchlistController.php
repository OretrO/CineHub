<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Watchlist;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        
        $watchlistItems = Watchlist::where('user_id', $userId)
            ->with('film')
            ->latest()
            ->get();
        
        $films = $watchlistItems->pluck('film');
        
        return view('watchlist.index', compact('films'));
    }

    public function store(Request $request, $filmId)
    {
        $userId = auth()->id();
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour ajouter un film à votre liste.');
        }
        
        $exists = Watchlist::where('film_id', $filmId)
            ->where('user_id', $userId)
            ->exists();
        
        if ($exists) {
            return redirect()->back()->with('info', 'Ce film est déjà dans votre liste.');
        }
        
        Watchlist::create([
            'film_id' => $filmId,
            'user_id' => $userId,
            'session_id' => $request->session()->getId(),
        ]);
        
        return redirect()->back()->with('success', 'Film ajouté à votre liste !');
    }

    public function destroy(Request $request, $filmId)
    {
        $userId = auth()->id();
        
        Watchlist::where('film_id', $filmId)
            ->where('user_id', $userId)
            ->delete();
        
        return redirect()->back()->with('success', 'Film retiré de votre liste.');
    }
}
