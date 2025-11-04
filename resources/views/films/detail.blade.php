<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $filmData['nama_film'] }} - CineMatch</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dark-bg': '#0a0a0a',
                        'dark-card': '#151515',
                        'accent': '#dc2626',        
                        'accent-light': '#ef4444' 
                    },
                    fontFamily: {
                        'display': ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        .glass-effect {
            background: rgba(21, 21, 21, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glow-effect {
            box-shadow: 0 0 30px rgba(220, 38, 38, 0.4);
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-gradient {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.9) 0%, rgba(10, 10, 10, 0.9) 100%);
        }
    </style>
</head>
<body class="bg-dark-bg text-white">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-dark-bg/95 backdrop-blur-md">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-accent to-accent-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-film text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">CineMatch</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-2 px-4 py-2 bg-gray-800 rounded-lg hover:bg-accent transition-colors">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Film Details -->
    <section class="pt-20 min-h-screen relative overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            @if($filmData['gambar'])
                <img src="{{ asset('storage/' . $filmData['gambar']) }}" 
                     alt="{{ $filmData['nama_film'] }}" 
                     class="w-full h-full object-cover opacity-20"
                     onerror="this.style.display='none'">
            @endif
            <div class="absolute inset-0 hero-gradient"></div>
        </div>

        <div class="container mx-auto px-6 py-16 relative z-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid lg:grid-cols-3 gap-12 items-start">
                    <!-- Poster -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-24">
                            <div class="glass-effect rounded-2xl overflow-hidden">
                                @if($filmData['gambar'])
                                    <img src="{{ asset('storage/' . $filmData['gambar']) }}" 
                                         alt="{{ $filmData['nama_film'] }}" 
                                         class="w-full h-auto object-cover"
                                         onerror="this.src='https://via.placeholder.com/400x600/333/fff?text={{ urlencode($filmData['nama_film']) }}'">
                                @else
                                    <div class="w-full h-96 bg-gray-700 flex items-center justify-center">
                                        <i class="fas fa-film text-6xl text-gray-500"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-6 space-y-3">
                                <button onclick="watchNow('{{ $filmData['nama_film'] }}')" 
                                        class="w-full bg-gradient-to-r from-accent to-accent-light px-6 py-4 rounded-xl font-semibold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 glow-effect">
                                    <i class="fas fa-play mr-3"></i>Tonton Sekarang
                                </button>
                                
                                <button onclick="shareMovie('{{ $filmData['nama_film'] }}', '{{ $filmData['id'] }}')" 
                                        class="w-full bg-gray-800 hover:bg-gray-700 px-6 py-4 rounded-xl font-semibold transition-all duration-300">
                                    <i class="fas fa-share mr-3"></i>Bagikan Film
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Film Details -->
                    <div class="lg:col-span-2 space-y-8 fade-in">
                        <!-- Title and Basic Info -->
                        <div>
                            <h1 class="text-5xl font-bold mb-4 gradient-text">{{ $filmData['nama_film'] }}</h1>
                            <div class="flex flex-wrap items-center gap-4 mb-6">
                                <span class="bg-accent px-3 py-1 rounded-full text-sm font-semibold">{{ $filmData['usia'] }}</span>
                                <span class="bg-blue-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $filmData['movie_or_series'] }}</span>
                                <span class="bg-purple-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $filmData['genre'] }}</span>
                                <span class="bg-green-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $filmData['duration'] }} menit</span>
                            </div>
                        </div>

                        <!-- Film Info Cards -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="glass-effect rounded-xl p-6">
                                <h3 class="text-xl font-semibold mb-3 text-accent">
                                    <i class="fas fa-user-tie mr-2"></i>Sutradara
                                </h3>
                                <p class="text-lg text-gray-300">{{ $filmData['director'] }}</p>
                            </div>

                            <div class="glass-effect rounded-xl p-6">
                                <h3 class="text-xl font-semibold mb-3 text-accent">
                                    <i class="fas fa-calendar mr-2"></i>Tahun Rilis
                                </h3>
                                <p class="text-lg text-gray-300">{{ $filmData['year'] }}</p>
                            </div>

                            <div class="glass-effect rounded-xl p-6">
                                <h3 class="text-xl font-semibold mb-3 text-accent">
                                    <i class="fas fa-clock mr-2"></i>Durasi
                                </h3>
                                <p class="text-lg text-gray-300">{{ $filmData['duration'] }} menit</p>
                            </div>

                            <div class="glass-effect rounded-xl p-6">
                                <h3 class="text-xl font-semibold mb-3 text-accent">
                                    <i class="fas fa-star mr-2"></i>Rating Usia
                                </h3>
                                <p class="text-lg text-gray-300">{{ $filmData['usia'] }}</p>
                            </div>
                        </div>

                        <!-- Synopsis -->
                        <div class="glass-effect rounded-xl p-8">
                            <h3 class="text-2xl font-semibold mb-6 text-accent">
                                <i class="fas fa-book mr-2"></i>Sinopsis
                            </h3>
                            <p class="text-lg leading-relaxed text-gray-300">{{ $filmData['sinopsis'] }}</p>
                        </div>

                        <!-- Additional Info -->
                        <div class="glass-effect rounded-xl p-8">
                            <h3 class="text-2xl font-semibold mb-6 text-accent">
                                <i class="fas fa-info-circle mr-2"></i>Informasi Detail
                            </h3>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-tags text-accent w-5"></i>
                                        <span class="font-medium">Genre:</span>
                                        <span class="text-gray-300">{{ $filmData['genre'] }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-tv text-accent w-5"></i>
                                        <span class="font-medium">Tipe:</span>
                                        <span class="text-gray-300">{{ $filmData['movie_or_series'] }}</span>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-user-shield text-accent w-5"></i>
                                        <span class="font-medium">Rating:</span>
                                        <span class="text-gray-300">{{ $filmData['usia'] }}</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <i class="fas fa-hourglass-half text-accent w-5"></i>
                                        <span class="font-medium">Durasi:</span>
                                        <span class="text-gray-300">{{ $filmData['duration'] }} menit</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark-card py-12 border-t border-gray-800">
        <div class="container mx-auto px-6">
            <div class="text-center">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-accent to-accent-light rounded-xl flex items-center justify-center">
                        <i class="fas fa-film text-white text-xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold gradient-text">CineMatch</h3>
                </div>
                <p class="text-gray-400">&copy; 2025 CineMatch. Platform rekomendasi film terdepan.</p>
            </div>
        </div>
    </footer>

    <script>
        // Watch now function
        function watchNow(movieTitle) {
            window.open('http://mhsflix.netlify.app', '_blank');
        }

        // Enhanced share function with film ID and proper URL
        function shareMovie(movieTitle, filmId) {
            const shareUrl = `${window.location.origin}/film/${filmId}`;
            const shareText = `Cek film keren ini: ${movieTitle}`;
            
            if (navigator.share) {
                navigator.share({
                    title: `Rekomendasi Film: ${movieTitle}`,
                    text: shareText,
                    url: shareUrl
                }).catch(console.error);
            } else {
                const fullShareText = `${shareText}\n${shareUrl}`;
                
                // Try to copy to clipboard
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(fullShareText).then(() => {
                        showNotification('Link film berhasil disalin ke clipboard!', 'success');
                    }).catch(() => {
                        fallbackCopyTextToClipboard(fullShareText);
                    });
                } else {
                    fallbackCopyTextToClipboard(fullShareText);
                }
            }
        }

        // Fallback copy function
        function fallbackCopyTextToClipboard(text) {
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.top = "0";
            textArea.style.left = "0";
            textArea.style.position = "fixed";

            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();

            try {
                const successful = document.execCommand('copy');
                if (successful) {
                    showNotification('Link film berhasil disalin ke clipboard!', 'success');
                } else {
                    showNotification('Tidak bisa menyalin otomatis. Salin manual: ' + text, 'info');
                }
            } catch (err) {
                showNotification('Tidak bisa menyalin otomatis. Salin manual: ' + text, 'info');
            }

            document.body.removeChild(textArea);
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-20 right-4 z-50 px-6 py-3 rounded-lg text-white font-semibold transform translate-x-full transition-transform duration-300 max-w-sm ${type === 'success' ? 'bg-green-600' : type === 'error' ? 'bg-red-600' : 'bg-blue-600'}`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 4000);
        }

        // Smooth scroll for back to top
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Add floating back to top button
        window.addEventListener('scroll', function() {
            const scrollTop = document.createElement('button');
            if (window.scrollY > 500) {
                if (!document.getElementById('scrollToTop')) {
                    scrollTop.id = 'scrollToTop';
                    scrollTop.className = 'fixed bottom-6 right-6 z-50 w-12 h-12 bg-accent hover:bg-accent-light rounded-full flex items-center justify-center text-white shadow-lg transition-all duration-300 hover:scale-110';
                    scrollTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
                    scrollTop.onclick = scrollToTop;
                    document.body.appendChild(scrollTop);
                }
            } else {
                const existingButton = document.getElementById('scrollToTop');
                if (existingButton) {
                    existingButton.remove();
                }
            }
        });
    </script>
</body>
</html>