@extends('layouts.app')

@section('title', $film->nama_film)

@section('content')
<div class="header">
    <div>
        <h1>{{ $film->nama_film }}</h1>
        <div class="header-subtitle">Detail informasi film</div>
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
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
        <!-- Film Poster -->
        <div class="card">
            <div class="card-body" style="padding: 0;">
                @if($film->gambar)
                    <img src="{{ asset('storage/' . $film->gambar) }}" 
                         alt="{{ $film->nama_film }}"
                         style="width: 100%; height: auto; border-radius: 12px;">
                @else
                    <div style="aspect-ratio: 2/3; background: #444; display: flex; align-items: center; justify-content: center; border-radius: 12px;">
                        <i class="fas fa-image" style="font-size: 64px; color: #666;"></i>
                    </div>
                @endif
            </div>
        </div>

        <!-- Film Details -->
        <div class="card">
            <div class="card-body">
                <div style="margin-bottom: 25px;">
                    <h2 style="color: #dc2626; margin-bottom: 10px;">{{ $film->nama_film }}</h2>
                    <p style="color: #999; font-size: 16px;">Directed by {{ $film->director }}</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Genre</label>
                        <div style="margin-top: 5px;">
                            <span class="badge badge-genre" style="font-size: 14px; padding: 6px 12px;">
                                {{ ucfirst($film->genre) }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Rating</label>
                        <div style="margin-top: 5px;">
                            <span class="badge badge-rating" style="font-size: 14px; padding: 6px 12px;">
                                {{ $film->usia }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Duration</label>
                        <div style="margin-top: 5px;">
                            <span class="badge" style="background: rgba(34, 197, 94, 0.2); color: #22c55e; font-size: 14px; padding: 6px 12px;">
                                {{ $film->duration }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Type</label>
                        <div style="margin-top: 5px;">
                            <span class="badge" style="background: rgba(168, 85, 247, 0.2); color: #a855f7; font-size: 14px; padding: 6px 12px;">
                                {{ $film->movie_or_series }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid #444; padding-top: 25px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: block;">Synopsis</label>
                    <p style="line-height: 1.6; color: #ccc;">{{ $film->sinopsis }}</p>
                </div>

                <div style="border-top: 1px solid #444; padding-top: 25px; margin-top: 25px;">
                    <label style="color: #999; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; display: block;">Additional Info</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <div>
                            <strong style="color: #fff;">Added:</strong>
                            <span style="color: #999;">
                                {{ $film->created_at ? $film->created_at->format('M d, Y') : 'N/A' }}
                            </span>
                        </div>
                        <div>
                            <strong style="color: #fff;">Last Updated:</strong>
                            <span style="color: #999;">
                                {{ $film->updated_at ? $film->updated_at->format('M d, Y') : 'N/A' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <a href="{{ route('films.edit', $film) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i>
                        Edit Film
                    </a>
                    <form action="{{ route('films.destroy', $film) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger" onclick="confirmDelete(this)">
                            <i class="fas fa-trash"></i>
                            Hapus Film
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .content > div {
        grid-template-columns: 1fr !important;
    }
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(button) {
        Swal.fire({
            title: 'Apakah Anda yakin ingin menghapus?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>
@endpush

@endsection