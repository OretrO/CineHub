<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Watchlist;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request)
    {
        $sessionId = $request->session()->getId();
        
        $watchlistItems = Watchlist::where('session_id', $sessionId)
            ->with('film')
            ->latest()
            ->get();
        
        $films = $watchlistItems->pluck('film');
        
        return view('watchlist.index', compact('films'));
    }

    public function store(Request $request, $filmId)
    {
        $sessionId = $request->session()->getId();
        
        $exists = Watchlist::where('film_id', $filmId)
            ->where('session_id', $sessionId)
            ->exists();
        
        if ($exists) {
            return redirect()->back()->with('info', 'Ce film est déjà dans votre liste.');
        }
        
        Watchlist::create([
            'film_id' => $filmId,
            'session_id' => $sessionId,
        ]);
        
        return redirect()->back()->with('success', 'Film ajouté à votre liste !');
    }

    public function destroy(Request $request, $filmId)
    {
        $sessionId = $request->session()->getId();
        
        Watchlist::where('film_id', $filmId)
            ->where('session_id', $sessionId)
            ->delete();
        
        return redirect()->back()->with('success', 'Film retiré de votre liste.');
    }
}
