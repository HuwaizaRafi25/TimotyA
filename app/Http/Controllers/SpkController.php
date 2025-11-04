<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Film;

class SpkController extends Controller 
{
    public function index() 
    {
        return view('films.index'); 
    }

    public function searchRecommendations(Request $request) 
    {
        try {
            // VALIDASI KETAT - TYPE DAN DURATION WAJIB
            $validator = \Validator::make($request->all(), [
                'type' => 'required|string|in:movie,series',
                'duration' => 'required|string',
                'genre' => 'nullable|string|max:50',
                'age' => 'nullable|string|in:SU,13+,17+,21+'
            ], [
                'type.required' => 'Tipe konten wajib dipilih',
                'type.in' => 'Tipe konten harus movie atau series',
                'duration.required' => 'Durasi wajib dipilih',
                'genre.max' => 'Genre maksimal 50 karakter',
                'age.in' => 'Rating usia tidak valid'
            ]);

            // Jika validasi gagal, return error
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();
            
            // Log untuk debugging
            \Log::info('Search request validated', $validated);

            $genre = $validated['genre'] ?? null;
            $type = $validated['type'];
            $duration = $validated['duration'];
            $age = $validated['age'] ?? null;

            // Validasi duration sesuai type
            if (!$this->isValidDuration($duration, $type)) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'message' => 'Durasi tidak valid untuk tipe konten yang dipilih'
                ], 422);
            }

            $query = DB::table('films');

            // Filter by genre (opsional)
            if (!empty($genre)) {
                $query->where('genre', 'LIKE', "%{$genre}%");
            }

            // Filter by type (WAJIB)
            if ($type === 'movie') {
                $query->where('movie_or_series', 'Movie');
            } else if ($type === 'series') {
                $query->where('movie_or_series', 'Series');
            }

            // Filter by duration 
            $this->applyDurationFilter($query, $duration, $type);

            // Filter by age rating dengan logic inklusif
            if (!empty($age)) {
                $this->applyAgeFilter($query, $age);
            }

            // Ambil hasil
            $films = $query->orderBy('created_at', 'desc')->limit(20)->get();

            // Log query untuk debugging
            \Log::info('Search query executed', [
                'filters' => compact('genre', 'type', 'duration', 'age'),
                'results_count' => $films->count(),
                'sql' => $query->toSql()
            ]);

            // Format hasil
            $formattedFilms = $films->map(function ($film) {
                return [
                    'id' => $film->id,
                    'title' => $film->nama_film,
                    'director' => $film->director ?? 'Unknown',
                    'year' => $this->extractYear($film->created_at),
                    'genre' => $film->genre ?? 'Unknown',
                    'duration' => $film->duration,
                    'age' => $film->usia ?? 'Not Rated',
                    'type' => $film->movie_or_series,
                    'description' => $film->sinopsis ?? 'Deskripsi tidak tersedia.',
                    'poster' => $this->getImageUrl($film->gambar, $film->nama_film)
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedFilms,
                'message' => 'Pencarian berhasil',
                'total' => $formattedFilms->count(),
                'filters_applied' => [
                    'genre' => $genre,
                    'type' => $type,
                    'duration' => $duration,
                    'age' => $age
                ]
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Search error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * UPDATED: Duration filtering logic dengan opsi "all"
     */
    private function applyDurationFilter($query, $duration, $type)
    {
        \Log::info('Applying duration filter', ['duration' => $duration, 'type' => $type]);

        // Jika memilih "all", skip filter durasi (tampilkan semua durasi)
        if ($duration === 'all') {
            return;
        }

        if ($type === 'movie') {
            // Untuk movie: exact match durasi
            switch ($duration) {
                case '90+':
                    $query->where('duration', '90+');
                    break;
                case '100+':
                    $query->where('duration', '100+');
                    break;
                case '120+':
                    $query->where('duration', '120+');
                    break;
                case 'medium':
                    $query->where('duration', '90+');
                    break;
                case 'long':
                    $query->where('duration', '100+');
                    break;
                case 'very long':
                    $query->where('duration', '120+');
                    break;
            }
        } else if ($type === 'series') {
            // Untuk series: exact match durasi episode
            if ($duration === 'series') {
                $query->whereIn('duration', ['40-60', '30-40']);
            } else {
                $query->where('duration', $duration);
            }
        }
    }

    /**
     * NEW: Age filtering logic dengan sistem inklusif
     * Jika user pilih rating tertentu, tampilkan juga rating yang lebih rendah
     */
    private function applyAgeFilter($query, $selectedAge)
    {
        \Log::info('Applying age filter', ['selected_age' => $selectedAge]);

        // Definisikan hierarki rating usia (dari rendah ke tinggi)
        $ageHierarchy = ['SU', '13+', '17+', '21+'];
        
        // Cari posisi rating yang dipilih dalam hierarki
        $selectedIndex = array_search($selectedAge, $ageHierarchy);
        
        if ($selectedIndex !== false) {
            // Ambil semua rating dari awal hingga rating yang dipilih (inklusif)
            $allowedAges = array_slice($ageHierarchy, 0, $selectedIndex + 1);
            
            \Log::info('Allowed ages for search', ['allowed_ages' => $allowedAges]);
            
            // Filter query dengan rating yang diperbolehkan
            $query->whereIn('usia', $allowedAges);
        } else {
            // Fallback: jika tidak ditemukan, gunakan exact match
            $query->where('usia', $selectedAge);
        }
    }

    /**
     * UPDATED: Validasi dengan opsi "all"
     */
    private function isValidDuration($duration, $type)
    {
        $validDurations = [
            'movie' => ['90+', '100+', '120+', 'medium', 'long', 'very long', 'all'],
            'series' => ['30-40', '40-60', 'series', 'all']
        ];

        return in_array($duration, $validDurations[$type] ?? []);
    }

    public function getTrendingFilms() 
    {
        try {
            $trendingFilms = DB::table('films')
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();

            $formattedFilms = $trendingFilms->map(function ($film) {
                return [
                    'id' => $film->id,
                    'title' => $film->nama_film,
                    'director' => $film->director ?? 'Unknown',
                    'year' => $this->extractYear($film->created_at),
                    'genre' => $film->genre ?? 'Unknown',
                    'duration' => $film->duration,
                    'age' => $film->usia ?? 'Not Rated',
                    'type' => $film->movie_or_series,
                    'description' => $film->sinopsis ?? 'Deskripsi tidak tersedia.',
                    'poster' => $this->getImageUrl($film->gambar, $film->nama_film)
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedFilms,
                'message' => 'Trending films loaded successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Trending films error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Error loading trending films: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAllFilms() 
    {
        try {
            $films = DB::table('films')->get();
            return response()->json([
                'success' => true,
                'data' => $films,
                'total' => $films->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function advancedRecommendations(Request $request) 
    {
        try {
            $preferences = $request->all();
            $allFilms = DB::table('films')->get();

            $scoredFilms = $allFilms->map(function ($film) use ($preferences) {
                $score = 0;

                // Genre scoring
                if (!empty($preferences['genre']) && stripos($film->genre, $preferences['genre']) !== false) {
                    $score += 40;
                }

                // Type scoring
                if (!empty($preferences['type'])) {
                    $userType = $preferences['type'] === 'movie' ? 'Movie' : 'Series';
                    if ($film->movie_or_series === $userType) {
                        $score += 30;
                    }
                }

                // Age scoring dengan logic inklusif
                if (!empty($preferences['age'])) {
                    $ageHierarchy = ['SU', '13+', '17+', '21+'];
                    $selectedIndex = array_search($preferences['age'], $ageHierarchy);
                    $filmAgeIndex = array_search($film->usia, $ageHierarchy);
                    
                    // Jika film memiliki rating yang sesuai dengan preferensi inklusif
                    if ($filmAgeIndex !== false && $selectedIndex !== false && $filmAgeIndex <= $selectedIndex) {
                        // Berikan skor lebih tinggi untuk exact match
                        if ($film->usia === $preferences['age']) {
                            $score += 20;
                        } else {
                            $score += 15; // Skor sedikit lebih rendah untuk rating yang lebih rendah
                        }
                    }
                }

                // Duration scoring - skip jika "all"
                if (!empty($preferences['duration']) && $preferences['duration'] !== 'all' && $film->duration === $preferences['duration']) {
                    $score += 10;
                } else if (!empty($preferences['duration']) && $preferences['duration'] === 'all') {
                    // Berikan skor kecil untuk semua durasi jika user pilih "all"
                    $score += 5;
                }

                return [
                    'film' => $film,
                    'score' => $score
                ];
            });

            $recommendations = $scoredFilms
                ->where('score', '>', 0)
                ->sortByDesc('score')
                ->take(12)
                ->map(function ($item) {
                    $film = $item['film'];
                    return [
                        'id' => $film->id,
                        'title' => $film->nama_film,
                        'director' => $film->director ?? 'Unknown',
                        'year' => $this->extractYear($film->created_at),
                        'genre' => $film->genre ?? 'Unknown',
                        'duration' => $film->duration,
                        'age' => $film->usia ?? 'Not Rated',
                        'type' => $film->movie_or_series,
                        'description' => $film->sinopsis ?? 'Deskripsi tidak tersedia.',
                        'poster' => $this->getImageUrl($film->gambar, $film->nama_film),
                        'match_score' => $item['score'] . '%'
                    ];
                })
                ->values();

            return response()->json([
                'success' => true,
                'data' => $recommendations,
                'message' => 'Advanced recommendations generated',
                'algorithm' => 'weighted_scoring_with_inclusive_age_and_all_duration'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper functions
     */
    private function extractYear($timestamp) 
    {
        try {
            return date('Y', strtotime($timestamp));
        } catch (\Exception $e) {
            return date('Y');
        }
    }

    private function getImageUrl($gambar, $namaFilm) 
    {
        if (empty($gambar)) {
            return 'https://via.placeholder.com/300x400/333/fff?text=' . urlencode($namaFilm);
        }

        if (filter_var($gambar, FILTER_VALIDATE_URL)) {
            return $gambar;
        }

        $possiblePaths = [
            'storage/' . $gambar,
            'storage/films/' . $gambar,
            'storage/images/' . $gambar,
            'images/' . $gambar,
            'uploads/' . $gambar,
            $gambar
        ];

        foreach ($possiblePaths as $path) {
            $fullPath = public_path($path);
            if (file_exists($fullPath)) {
                return asset($path);
            }
        }

        return 'https://via.placeholder.com/300x400/333/fff?text=' . urlencode($namaFilm);
    }
}