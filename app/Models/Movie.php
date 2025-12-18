<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'year',
        'imdb_id',
        'type',
        'poster',
        'plot',
        'director',
        'actors',
        'genre',
        'imdb_rating',
    ];

    // Since we're fetching from API, no database table needed for now
    public $timestamps = false;
}
