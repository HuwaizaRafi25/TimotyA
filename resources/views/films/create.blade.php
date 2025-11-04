@extends('layouts.app')

@section('title', 'Tambah Film')

@section('content')
<div class="header">
    <div>
        <h1>Premium Collection</h1>
        <div class="header-subtitle">Curate your exclusive movie experience</div>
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
            <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-film" style="color: #dc2626;"></i>
                        Movie Title
                    </label>
                    <input type="text" name="nama_film" class="form-control" 
                           placeholder="Enter the cinematic masterpiece title..." 
                           value="{{ old('nama_film') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-tie" style="color: #dc2626;"></i>
                        Director
                    </label>
                    <input type="text" name="director" class="form-control" 
                           placeholder="Visionary director's name..." 
                           value="{{ old('director') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-theater-masks" style="color: #dc2626;"></i>
                        Genre
                    </label>
                    <select name="genre" class="form-select" required>
                        <option value="">Select cinematic genre...</option>
                        @foreach(\App\Models\Film::getGenreOptions() as $genre)
                            <option value="{{ $genre }}" {{ old('genre') == $genre ? 'selected' : '' }}>
                                {{ ucfirst($genre) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-star" style="color: #dc2626;"></i>
                        Content Rating
                    </label>
                    <select name="usia" class="form-select" required>
                        <option value="">Choose audience rating...</option>
                        @foreach(\App\Models\Film::getUsiaOptions() as $usia)
                            <option value="{{ $usia }}" {{ old('usia') == $usia ? 'selected' : '' }}>
                                {{ $usia }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-tv" style="color: #dc2626;"></i>
                        Content Type
                    </label>
                    <select name="movie_or_series" class="form-select" required>
                        <option value="">Select content format...</option>
                        @foreach(\App\Models\Film::getTypeOptions() as $type)
                            <option value="{{ $type }}" {{ old('movie_or_series') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-clock" style="color: #dc2626;"></i>
                        Duration
                    </label>
                    <select name="duration" class="form-select" required>
                        <option value="">Select runtime...</option>
                        @foreach(\App\Models\Film::getDurationOptions() as $duration)
                            <option value="{{ $duration }}" {{ old('duration') == $duration ? 'selected' : '' }}>
                                {{ $duration }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left" style="color: #dc2626;"></i>
                        Synopsis
                    </label>
                    <textarea name="sinopsis" class="form-control" 
                              placeholder="Craft a compelling story description that captivates audiences..." 
                              required>{{ old('sinopsis') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-image" style="color: #dc2626;"></i>
                        Premium Poster
                    </label>
                    <div class="file-upload" onclick="document.getElementById('gambar').click()">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Upload High-Quality Artwork</h4>
                        <p>Drag & drop or click to browse</p>
                        <small>Max 5MB • JPG, PNG, WebP • Minimum 800x1200px</small>
                        <input type="file" id="gambar" name="gambar" accept="image/*" style="display: none;" onchange="previewImage(this)">
                    </div>
                    <div id="image-preview" style="margin-top: 15px; display: none;">
                        <img id="preview-img" style="max-width: 200px; border-radius: 8px; border: 2px solid #444;">
                    </div>
                </div>

                <div style="display: flex; gap: 15px; justify-content: flex-end; margin-top: 30px;">
                    <a href="{{ route('films.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus"></i>
                        ADD TO COLLECTION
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