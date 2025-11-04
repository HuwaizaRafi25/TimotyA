<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_film',
        'director',
        'usia',
        'genre',
        'duration',
        'movie_or_series',
        'sinopsis',
        'gambar'
    ];

    public static function getUsiaOptions()
    {
        return ['SU', '13+', '17+', '21+'];
    }

    public static function getGenreOptions()
    {
        return ['comedy', 'romance', 'action', 'thriller', 'horror', 'sci-fi'];
    }

    public static function getDurationOptions()
    {
        return ['60+', '90+', '100+', '120+','40-60','30-40'];
    }

    public static function getTypeOptions()
    {
        return ['Movie', 'Series'];
    }
}