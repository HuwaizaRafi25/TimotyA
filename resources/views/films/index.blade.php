@extends('layouts.app')

@section('title', 'Dashboard Film')

@section('content')
<div class="header">
    <div>
        <h1>Kelola Film</h1>
        <div class="header-subtitle">Tambah, edit, dan hapus film dari koleksi Anda</div>
    </div>
    <div class="header-actions">
        <a href="{{ route('films.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Film
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            @method('POST')
            <button type="button" class="logout-btn" onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>

<div class="content">
    <!-- Search Bar -->
    <div class="card" style="margin-bottom: 30px;">
        <div class="card-body" style="padding: 20px;">
            <form method="GET" action="{{ route('films.index') }}" style="display: flex; gap: 15px; align-items: center;">
                <div style="flex: 1;">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari film berdasarkan judul..." 
                           value="{{ request('search') }}"
                           style="margin-bottom: 0;">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('films.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Reset
                    </a>
                @endif
            </form>
            @if(request('search'))
                <p style="margin-top: 15px; margin-bottom: 0; color: #999;">
                    Menampilkan hasil pencarian untuk: "<strong style="color: #dc2626;">{{ request('search') }}</strong>"
                </p>
            @endif
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-film"></i>
            </div>
            <div class="stat-value">{{ number_format($totalFilms) }}</div>
            <div class="stat-label">Total Film</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-value">{{ $popularFilms }}</div>
            <div class="stat-label">Film Populer</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value">{{ $recentFilms }}</div>
            <div class="stat-label">Film Terbaru</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value">{{ number_format($totalFilms * 1250) }}</div>
            <div class="stat-label">Total Views</div>
        </div>
    </div>

    <!-- Films Grid -->
    @if($films->count() > 0)
        <div class="films-grid">
            @foreach($films as $film)
                <div class="film-card">
                    @if($film->gambar)
                    <img src="{{ $film->gambar ? asset('storage/' . $film->gambar) : asset('images/no-poster.jpg') }}" width="100"
                        alt="{{ $film->nama_film }}" 
                        class="film-image">

                    @else
                        <div class="film-image" style="display: flex; align-items: center; justify-content: center; background: #444;">
                            <i class="fas fa-image" style="font-size: 48px; color: #666;"></i>
                        </div>
                    @endif
                    
                    <div class="film-content">
                        <h3 class="film-title">{{ $film->nama_film }}</h3>
                        <div class="film-director">{{ $film->director }}</div>
                        
                        <div class="film-badges">
                            <span class="badge badge-genre">{{ ucfirst($film->genre) }}</span>
                            <span class="badge badge-rating">{{ $film->usia }}</span>
                            <span class="badge" style="background: rgba(168, 85, 247, 0.2); color: #a855f7;">
                                {{ $film->movie_or_series }}
                            </span>
                        </div>

                        <div class="film-actions">
                            <a href="{{ route('films.show', $film) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i>
                                Detail
                            </a>
                            <a href="{{ route('films.edit', $film) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i>
                                Edit
                            </a>
                            <form action="{{ route('films.destroy', $film) }}" method="POST" style="display: inline;" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">
                                    <i class="fas fa-trash"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($films->hasPages())
            <div style="margin-top: 30px; display: flex; justify-content: center;">
                <div style="display: flex; gap: 10px; align-items: center;">
                    @if($films->onFirstPage())
                        <span style="padding: 8px 12px; color: #666;">« Previous</span>
                    @else
                        <a href="{{ $films->previousPageUrl() }}" style="padding: 8px 12px; background: #374151; color: white; text-decoration: none; border-radius: 5px;">« Previous</a>
                    @endif

                    @foreach($films->getUrlRange(1, $films->lastPage()) as $page => $url)
                        @if($page == $films->currentPage())
                            <span style="padding: 8px 12px; background: #dc2626; color: white; border-radius: 5px;">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" style="padding: 8px 12px; background: #374151; color: white; text-decoration: none; border-radius: 5px;">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($films->hasMorePages())
                        <a href="{{ $films->nextPageUrl() }}" style="padding: 8px 12px; background: #374151; color: white; text-decoration: none; border-radius: 5px;">Next »</a>
                    @else
                        <span style="padding: 8px 12px; color: #666;">Next »</span>
                    @endif
                </div>
            </div>
        @endif
    @else
        <div class="card">
            <div class="card-body" style="text-align: center; padding: 60px;">
                @if(request('search'))
                    <i class="fas fa-search" style="font-size: 64px; color: #666; margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom: 10px;">Tidak ada film yang ditemukan</h3>
                    <p style="color: #999; margin-bottom: 30px;">
                        Tidak ada film dengan judul "{{ request('search') }}" dalam koleksi Anda.
                    </p>
                    <a href="{{ route('films.index') }}" class="btn btn-secondary" style="margin-right: 10px;">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Semua Film
                    </a>
                    <a href="{{ route('films.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Film Baru
                    </a>
                @else
                    <i class="fas fa-film" style="font-size: 64px; color: #666; margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom: 10px;">Belum Ada Film</h3>
                    <p style="color: #999; margin-bottom: 30px;">Mulai dengan menambahkan film pertama ke koleksi Anda.</p>
                    <a href="{{ route('films.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        Tambah Film Pertama
                    </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection