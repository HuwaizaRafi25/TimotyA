<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cinematch - Sistem Rekomendasi Film Cerdas</title>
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
}

,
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
        
        .poster-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .poster-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        }
        
        .loading-spinner {
    border-top: 4px solid #dc2626;
}
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-dark-bg text-white">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-dark-bg/80">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('welcome') }}" class="flex items-center space-x-3 hover:opacity-80 transition-opacity">
                    <div class="w-10 h-10 bg-gradient-to-r from-accent to-accent-light rounded-lg flex items-center justify-center">
                        <i class="fas fa-film text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">CineMatch</h1>
                </a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="hover:text-accent transition-colors">Beranda</a>
                    <a href="#search" class="hover:text-accent transition-colors">Pencarian</a>
                    <a href="#trending" class="hover:text-accent transition-colors">Trending</a>
                </div>
                
                <!-- Removed search and user buttons from navbar -->
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
        <div class="absolute inset-0 bg-gradient-to-br from-dark-bg via-gray-900 to-dark-bg"></div>
        <div class="absolute inset-0 opacity-10">
            <div class="w-96 h-96 bg-accent rounded-full blur-3xl absolute top-20 left-20 animate-pulse"></div>
            <div class="w-80 h-80 bg-accent-light rounded-full blur-3xl absolute bottom-20 right-20 animate-pulse"></div>
        </div>
        
        <div class="container mx-auto px-6 text-center relative z-10">
            <div class="fade-in">
                <h1 class="text-6xl md:text-8xl font-black mb-6">
                    <span class="gradient-text">Temukan Film</span><br>
                    <span class="text-white">Impianmu</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto font-light leading-relaxed">
                    Sistem rekomendasi film cerdas dengan teknologi AI terdepan untuk menemukan tontonan sempurna sesuai selera Anda
                </p>
                <button onclick="scrollToSearch()" class="bg-gradient-to-r from-accent to-accent-light px-12 py-4 rounded-2xl text-xl font-semibold hover:shadow-2xl hover:scale-105 transition-all duration-300 glow-effect">
                    <i class="fas fa-magic mr-3"></i>Mulai Pencarian
                </button>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section id="search" class="py-20 relative">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold mb-4 gradient-text">Cari Film Ideal Anda</h2>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">Isi preferensi Anda dan biarkan AI kami menemukan rekomendasi terbaik</p>
            </div>

            <div class="max-w-6xl mx-auto glass-effect rounded-3xl p-8">
                <form id="searchForm" class="space-y-8">
                    @csrf
                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Genre -->
                        <div class="space-y-3">
                            <label class="flex items-center text-lg font-semibold text-accent mb-4">
                                <i class="fas fa-tags mr-3"></i>Genre Favorit
                            </label>
                            <select id="genre" name="genre" class="w-full bg-dark-card border border-gray-600 rounded-xl px-4 py-4 text-white focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                                <option value="">Pilih Genre</option>
                                <option value="action">Action</option>
                                <option value="comedy">Comedy</option>
                                <option value="horror">Horror</option>
                                <option value="romance">Romance</option>
                                <option value="sci-fi">Sci-Fi</option>
                                <option value="thriller">Thriller</option>
                            </select>
                        </div>

                        <!-- Type -->
                        <div class="space-y-3">
                            <label class="flex items-center text-lg font-semibold text-accent mb-4">
                                <i class="fas fa-tv mr-3"></i>Tipe Konten
                            </label>
                            <select id="type" name="type" class="w-full bg-dark-card border border-gray-600 rounded-xl px-4 py-4 text-white focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                                <option value="">Pilih Tipe</option>
                                <option value="movie">Film</option>
                                <option value="series">Series</option>
                            </select>
                        </div>

                        <!-- Duration -->
                        <div class="space-y-3">
                            <label class="flex items-center text-lg font-semibold text-accent mb-4">
                                <i class="fas fa-clock mr-3"></i>Durasi Tontonan
                            </label>
                            <select id="duration" name="duration" class="w-full bg-dark-card border border-gray-600 rounded-xl px-4 py-4 text-white focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                                <option value="">Pilih Tipe Konten Terlebih Dahulu</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <!-- Age Rating -->
                        <div class="space-y-3">
                            <label class="flex items-center text-lg font-semibold text-accent mb-4">
                                <i class="fas fa-star mr-2"></i>Rating Usia
                            </label>
                            <select id="age" name="age" class="w-full bg-dark-card border border-gray-600 rounded-xl px-4 py-4 text-white focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                                <option value="">Pilih Rating</option>
                                <option value="SU">SU</option>
                                <option value="13+">13+</option>
                                <option value="17+">17+</option>
                                <option value="21+">21+</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-center pt-4">
                        <button type="submit" class="bg-gradient-to-r from-accent to-accent-light px-10 py-4 rounded-2xl font-semibold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 glow-effect">
                            <i class="fas fa-search mr-3"></i>Temukan Rekomendasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Results Section -->
    <section id="results" class="py-16 hidden">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h3 class="text-4xl font-bold mb-4 gradient-text">Rekomendasi Untuk Anda</h3>
                <div id="loading" class="hidden justify-center items-center py-12">
                    <div class="loading-spinner"></div>
                    <p class="ml-4 text-lg">Menganalisis preferensi Anda...</p>
                </div>
            </div>
            <div id="movieGrid" class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8"></div>
        </div>
    </section>

    <!-- Trending Section -->
    <section id="trending" class="py-20 bg-gradient-to-r from-dark-card to-dark-bg">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h3 class="text-5xl font-bold mb-4 gradient-text">Sedang Trending</h3>
                <p class="text-xl text-gray-300">Film dan serial paling populer saat ini</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8" id="trendingMovies">
                <!-- Trending content will be loaded here -->
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark-card py-12 border-t border-gray-800">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-accent to-accent-light rounded-xl flex items-center justify-center">
                            <i class="fas fa-film text-white text-xl"></i>
                        </div>
                        <h3 class="text-3xl font-bold gradient-text">CineMatch</h3>
                    </div>
                    <p class="text-gray-300 text-lg leading-relaxed max-w-md">
                        Platform rekomendasi film terdepan dengan teknologi AI untuk menemukan tontonan terbaik sesuai selera Anda.
                    </p>
                </div>
                
                <div>
                    <h4 class="text-xl font-semibold mb-4 text-accent">Connect</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-accent transition-colors">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-accent transition-colors">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center hover:bg-accent transition-colors">
                            <i class="fab fa-discord text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2025 CineMatch. Dibuat dengan ❤️ untuk pecinta film Indonesia.</p>
            </div>
        </div>
    </footer>

    <script>
        // UPDATED: Duration options dengan tambahan "Semua Durasi"
        const durationOptions = {
            movie: [    
                { value: "all", text: "Semua Durasi" },
                { value: "90+", text: "90+ menit" },
                { value: "100+", text: "100+ menit" },
                { value: "120+", text: "120+ menit" }
            ],
            series: [
                { value: "all", text: "Semua Durasi" },
                { value: "30-40", text: "30-40 menit per episode" },
                { value: "40-60", text: "40-60 menit per episode" }
            ]
        };

        // Update duration options based on selected type
        function updateDurationOptions() {
            const typeSelect = document.getElementById('type');
            const durationSelect = document.getElementById('duration');
            const selectedType = typeSelect.value;

            // Clear existing options and reset selection
            durationSelect.innerHTML = '<option value="">Pilih Durasi</option>';

            if (selectedType && durationOptions[selectedType]) {
                durationOptions[selectedType].forEach(option => {
                    const optionElement = document.createElement('option');
                    optionElement.value = option.value;
                    optionElement.textContent = option.text;
                    durationSelect.appendChild(optionElement);
                });
                
                // Enable duration select and update styling
                durationSelect.disabled = false;
                durationSelect.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                // Disable duration select if no type selected
                durationSelect.disabled = true;
                durationSelect.classList.add('opacity-50', 'cursor-not-allowed');
                durationSelect.innerHTML = '<option value="">Pilih Tipe Konten Terlebih Dahulu</option>';
            }
        }

        // Set up CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // VIEW MOVIE DETAIL FUNCTION - FIXED PLACEMENT
        function viewMovieDetail(movieId) {
            window.location.href = `/film/${movieId}`;
        }

        // Load trending movies dari database
        function loadTrendingMovies() {
            fetch('{{ route('api.trending') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        displayTrendingMovies(data.data);
                    } else {
                        showEmptyTrending();
                    }
                })
                .catch(error => {
                    console.error('Error loading trending movies:', error);
                    showEmptyTrending();
                });
        }

        // Display trending movies
        function displayTrendingMovies(movies) {
            const container = document.getElementById('trendingMovies');
            container.innerHTML = movies.map(movie => `
                <div class="glass-effect rounded-2xl overflow-hidden poster-hover group cursor-pointer" onclick="viewMovieDetail('${movie.id}')">
                    <div class="relative overflow-hidden">
                        <img src="${movie.poster}" alt="${movie.title}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500" onerror="this.src='https://via.placeholder.com/300x400/333/fff?text=${encodeURIComponent(movie.title)}'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="text-white font-bold text-lg mb-1">${movie.title}</h3>
                            <div class="flex items-center justify-between">
                         
                                <div class="flex items-center">
                                    <span class="text-accent text-sm capitalize">${movie.genre}</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="bg-accent hover:bg-accent-light px-6 py-3 rounded-xl font-semibold transform scale-90 group-hover:scale-100 transition-transform duration-300 glow-effect">
                                <i class="fas fa-eye mr-2"></i>Lihat Detail
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Show empty trending message
        function showEmptyTrending() {
            const container = document.getElementById('trendingMovies');
            container.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-database text-6xl text-gray-600 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-400 mb-2">Database Kosong</h3>
                    <p class="text-gray-500">Belum ada film di database. Silakan tambahkan film terlebih dahulu.</p>
                </div>
            `;
        }

        // Search form handler with improved validation
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const genre = formData.get('genre');
            const type = formData.get('type');
            const duration = formData.get('duration');
            const age = formData.get('age');
            
            // Validasi minimal satu kriteria harus dipilih
            if (!genre && !type && !duration && !age) {
                showNotification('Silakan pilih minimal satu kriteria pencarian!', 'error');
                return;
            }
            
            // Validasi durasi hanya bisa dipilih jika type sudah dipilih
            if (duration && !type) {
                showNotification('Pilih tipe konten terlebih dahulu sebelum memilih durasi!', 'error');
                return;
            }
            
            showResults(formData);
        });

        // Show search results with improved error handling
        function showResults(formData) {
            const resultsSection = document.getElementById('results');
            const loadingElement = document.getElementById('loading');
            const movieGrid = document.getElementById('movieGrid');
            
            resultsSection.classList.remove('hidden');
            loadingElement.classList.remove('hidden');
            loadingElement.classList.add('flex');
            movieGrid.innerHTML = '';
            
            // Prepare data for API request
            const requestData = {
                genre: formData.get('genre'),
                type: formData.get('type'),
                duration: formData.get('duration'),
                age: formData.get('age')
            };

            // Debug log
            console.log('Search filters:', requestData);

            // Send AJAX request ke backend
            fetch('{{ route('spk.search') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(requestData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                loadingElement.classList.add('hidden');
                loadingElement.classList.remove('flex');
                
                console.log('Search results:', data);
                
                if (data.success && data.data.length > 0) {
                    displayMovies(data.data);
                    const durationText = requestData.duration === 'all' ? 'semua durasi' : requestData.duration;
                    showNotification(`Ditemukan ${data.total} film sesuai kriteria Anda${requestData.duration === 'all' ? ' dengan semua durasi' : ''}`, 'success');
                } else {
                    showNoResults();
                    showNotification('Tidak ditemukan film yang sesuai dengan kriteria pencarian', 'info');
                }
                
                // Smooth scroll to results
                resultsSection.scrollIntoView({ behavior: 'smooth' });
            })
            .catch(error => {
                console.error('Error:', error);
                loadingElement.classList.add('hidden');
                loadingElement.classList.remove('flex');
                showNoResults();
                showNotification('Terjadi kesalahan saat mencari film. Silakan coba lagi.', 'error');
            });
        }

        // Display movies in grid with improved layout
        function displayMovies(movies) {
            const movieGrid = document.getElementById('movieGrid');
            
            movieGrid.innerHTML = movies.map(movie => `
                <div class="glass-effect rounded-2xl overflow-hidden poster-hover group fade-in cursor-pointer" onclick="viewMovieDetail('${movie.id}')">
                    <div class="relative overflow-hidden">
                        <img src="${movie.poster}" alt="${movie.title}" class="w-full h-80 object-cover group-hover:scale-110 transition-transform duration-500" onerror="this.src='https://via.placeholder.com/300x400/333/fff?text=${encodeURIComponent(movie.title)}'">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="text-center">
                                <div class="bg-accent hover:bg-accent-light px-6 py-3 rounded-xl font-semibold transform scale-90 group-hover:scale-100 transition-transform duration-300 glow-effect mb-3">
                                    <i class="fas fa-eye mr-2"></i>Lihat Detail
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-white group-hover:text-accent transition-colors">${movie.title}</h3>
                            <div class="flex items-center space-x-2">
                                <span class="bg-accent px-2 py-1 rounded text-xs font-semibold">${movie.age}</span>
                                <span class="bg-gray-700 px-2 py-1 rounded text-xs font-semibold capitalize">${movie.type}</span>
                            </div>
                        </div>
                        <div class="flex items-center text-gray-400 text-sm mb-3">
                            <i class="fas fa-user mr-2"></i>
                            <span class="mr-4">${movie.director}</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>${movie.duration}</span>
                        </div>
                        <div class="flex items-center text-gray-400 text-sm mb-3">

                            <i class="fas fa-tags mr-2"></i>
                            <span class="capitalize">${movie.genre}</span>
                        </div>
                        <p class="text-gray-300 text-sm leading-relaxed mb-4 line-clamp-3">${movie.description}</p>
                        <div class="flex space-x-3">
                            <button onclick="event.stopPropagation(); watchNow('${movie.title}')" class="flex-1 bg-accent hover:bg-accent-light px-4 py-2 rounded-xl font-semibold transition-colors">
                                <i class="fas fa-play mr-2"></i>Tonton
                            </button>
                            <button onclick="event.stopPropagation(); shareMovie('${movie.title}', '${movie.id}')" class="px-4 py-2 border border-gray-600 rounded-xl hover:border-accent hover:text-accent transition-colors">
                                <i class="fas fa-share"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Show no results message with better UX
        function showNoResults() {
            const movieGrid = document.getElementById('movieGrid');
            movieGrid.innerHTML = `
                <div class="col-span-full text-center py-12">
                    <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-400 mb-2">Tidak Ada Hasil</h3>
                    <p class="text-gray-500 mb-6">Coba kombinasi kriteria yang berbeda atau pastikan database sudah terisi film</p>
                    <button onclick="clearSearchForm()" class="bg-accent hover:bg-accent-light px-6 py-3 rounded-xl font-semibold transition-colors">
                        <i class="fas fa-refresh mr-2"></i>Reset Pencarian
                    </button>
                </div>
            `;
        }

        // Clear search form function
        function clearSearchForm() {
            const form = document.getElementById('searchForm');
            form.reset();
            
            // Reset duration options
            const durationSelect = document.getElementById('duration');
            durationSelect.disabled = true;
            durationSelect.classList.add('opacity-50', 'cursor-not-allowed');
            durationSelect.innerHTML = '<option value="">Pilih Tipe Konten Terlebih Dahulu</option>';
            
            // Hide results
            document.getElementById('results').classList.add('hidden');
            
            showNotification('Form pencarian telah direset', 'info');
        }

        // Watch now function - redirect ke platform streaming
        function watchNow(movieTitle) {
            window.open('http://mhsflix.netlify.app', '_blank');
        }

        // Share movie function
        function shareMovie(movieTitle, movieId) {
            const shareUrl = `${window.location.origin}/film/${movieId}`;
            const shareText = `Cek film keren ini: ${movieTitle}`;
            
            if (navigator.share) {
                navigator.share({
                    title: `Rekomendasi Film: ${movieTitle}`,
                    text: shareText,
                    url: shareUrl
                }).catch(console.error);
            } else {
                const fullShareText = `${shareText}\n${shareUrl}`;
                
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
            notification.className = `fixed top-20 right-4 z-50 px-6 py-3 rounded-lg text-white font-semibold transform translate-x-full transition-transform duration-300 ${type === 'success' ? 'bg-green-600' : type === 'error' ? 'bg-red-600' : 'bg-blue-600'}`;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Smooth scroll to search section
        function scrollToSearch() {
            document.getElementById('search').scrollIntoView({ behavior: 'smooth' });
        }

        // Initialize event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const durationSelect = document.getElementById('duration');
            
            // Initially disable duration select
            durationSelect.disabled = true;
            durationSelect.classList.add('opacity-50', 'cursor-not-allowed');
            
            // Add change event listener
            typeSelect.addEventListener('change', updateDurationOptions);
            
            // Load trending movies
            loadTrendingMovies();
            
            // Add form validation styling
            const formInputs = document.querySelectorAll('#searchForm select');
            formInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value) {
                        this.classList.add('border-accent');
                        this.classList.remove('border-gray-600');
                    } else {
                        this.classList.remove('border-accent');
                        this.classList.add('border-gray-600');
                    }
                });
            });
        });

        // Smooth scroll for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Add scroll effects
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.style.background = 'rgba(21, 21, 21, 0.95)';
            } else {
                nav.style.background = 'rgba(21, 21, 21, 0.8)';
            }
        });
    </script>
</body>
</html>