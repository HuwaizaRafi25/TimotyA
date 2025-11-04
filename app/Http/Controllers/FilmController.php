<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::latest();
        
        // Jika ada parameter search, tambahkan kondisi pencarian
        if ($request->filled('search')) {
            $searchTerm = $request->get('search');
            $query->where('nama_film', 'LIKE', '%' . $searchTerm . '%');
        }
        
        $films = $query->paginate(30)->appends($request->query());
        
        $totalFilms = Film::count();
        $popularFilms = Film::latest()->take(5)->count();
        $recentFilms = Film::whereDate('created_at', '>=', now()->subDays(30))->count();
        
        return view('films.index', compact('films', 'totalFilms', 'popularFilms', 'recentFilms'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_film' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'usia' => 'required|in:SU,13+,17+,21+',
            'genre' => 'required|in:comedy,romance,action,thriller,horror,sci-fi',
            'duration' => 'required|in:60+,90+,100+,120+,40-60,30-40',
            'movie_or_series' => 'required|in:Movie,Series',
            'sinopsis' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        Film::create($data);

        return redirect()->route('films.index')->with('success', 'Film berhasil ditambahkan!');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $request->validate([
            'nama_film' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'usia' => 'required|in:SU,13+,17+,21+',
            'genre' => 'required|in:comedy,romance,action,thriller,horror,sci-fi',
            'duration' => 'required|in:60+,90+,100+,120+,40-60,30-40',
            'movie_or_series' => 'required|in:Movie,Series',
            'sinopsis' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($film->gambar) {
                Storage::disk('public')->delete($film->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        $film->update($data);

        return redirect()->route('films.index')->with('success', 'Film berhasil diperbarui!');
    }

    public function destroy(Film $film)
    {
        if ($film->gambar) {
            Storage::disk('public')->delete($film->gambar);
        }

        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film berhasil dihapus!');
    }

    public function welcome(){
        return view('welcome');
    }

    public function showForUser($id)
{
    $film = Film::findOrFail($id);
    
    // Format data untuk user
    $filmData = [
        'id' => $film->id,
        'nama_film' => $film->nama_film,
        'director' => $film->director,
        'usia' => $film->usia,
        'genre' => ucfirst($film->genre),
        'duration' => $film->duration,
        'movie_or_series' => $film->movie_or_series,
        'sinopsis' => $film->sinopsis,
        'gambar' => $film->gambar,
        'year' => $film->created_at ? $film->created_at->format('Y') : date('Y')
    ];
    
    return view('films.detail', compact('filmData'));
}
}

