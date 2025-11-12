<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Watchlist extends Model
{
    protected $fillable = ['film_id', 'session_id'];

    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}
