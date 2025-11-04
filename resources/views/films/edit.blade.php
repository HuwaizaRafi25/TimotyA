@extends('layouts.app')

@section('title', 'Edit Film')

@section('content')
<div class="header">
    <div>
        <h1>Edit Film</h1>
        <div class="header-subtitle">Perbarui informasi film dalam koleksi</div>
    </div>
    <div class="header-actions">
        <a href="{{ route('films.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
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
    @if($errors->any())
        <div class="alert" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444;">
            <strong>Terdapat kesalahan:</strong>
            <ul style="margin: 10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-film" style="color: #dc2626;"></i>
                        Nama Film
                    </label>
                    <input type="text" name="nama_film" class="form-control" 
                           value="{{ old('nama_film', $film->nama_film) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-tie" style="color: #dc2626;"></i>
                        Director
                    </label>
                    <input type="text" name="director" class="form-control" 
                           value="{{ old('director', $film->director) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-theater-masks" style="color: #dc2626;"></i>
                        Genre
                    </label>
                    <select name="genre" class="form-select" required>
                        @foreach(\App\Models\Film::getGenreOptions() as $genre)
                            <option value="{{ $genre }}" {{ old('genre', $film->genre) == $genre ? 'selected' : '' }}>
                                {{ ucfirst($genre) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-star" style="color: #dc2626;"></i>
                        Rating Usia
                    </label>
                    <select name="usia" class="form-select" required>
                        @foreach(\App\Models\Film::getUsiaOptions() as $usia)
                            <option value="{{ $usia }}" {{ old('usia', $film->usia) == $usia ? 'selected' : '' }}>
                                {{ $usia }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tv" style="color: #dc2626;"></i>
                        Tipe Konten
                    </label>
                    <select name="movie_or_series" class="form-select" required>
                        @foreach(\App\Models\Film::getTypeOptions() as $type)
                            <option value="{{ $type }}" {{ old('movie_or_series', $film->movie_or_series) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-clock" style="color: #dc2626;"></i>
                        Durasi
                    </label>
                    <select name="duration" class="form-select" required>
                        @foreach(\App\Models\Film::getDurationOptions() as $duration)
                            <option value="{{ $duration }}" {{ old('duration', $film->duration) == $duration ? 'selected' : '' }}>
                                {{ $duration }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left" style="color: #dc2626;"></i>
                        Sinopsis
                    </label>
                    <textarea name="sinopsis" class="form-control" required>{{ old('sinopsis', $film->sinopsis) }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image" style="color: #dc2626;"></i>
                        Gambar Film
                    </label>
                    
                    @if($film->gambar)
                        <div style="margin-bottom: 15px;">
                            <img src="{{ asset('storage/' . $film->gambar) }}" 
                                 style="max-width: 200px; border-radius: 8px; border: 2px solid #444;">
                            <p style="color: #999; font-size: 12px; margin-top: 5px;">Gambar saat ini</p>
                        </div>
                    @endif

                    <div class="file-upload" onclick="document.getElementById('gambar').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Upload Gambar Baru</h4>
                        <p>Drag & drop atau klik untuk browse</p>
                        <small>Max 5MB • JPG, PNG, WebP</small>
                        <input type="file" id="gambar" name="gambar" accept="image/*" style="display: none;" onchange="previewImage(this)">
                    </div>
                    <div id="image-preview" style="margin-top: 15px; display: none;">
                        <img id="preview-img" style="max-width: 200px; border-radius: 8px; border: 2px solid #444;">
                        <p style="color: #999; font-size: 12px; margin-top: 5px;">Preview gambar baru</p>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 30px;">
                    <a href="{{ route('films.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        const preview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection