<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StreamFlix</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('static/login.css') }}">
</head>

<body>
  <div class="login-container">
    <div class="logo-container">
      <h1 class="logo">
        <i data-lucide="play-circle" class="logo-icon"></i>
        CineMatch
      </h1>
    </div>

    <p class="welcome-text">Selamat Datang Kembali</p>
    <p class="subtitle">Silakan masuk ke akun Anda</p>

    <form id="loginForm" action="{{ route('login.action') }}" method="POST">
      @csrf
      @method('POST')

      <div class="form-group">
        <div class="input-container">
          <i data-lucide="user" class="input-icon"></i>
          <input type="text" name="email" class="form-input" id="username" placeholder="Ketik alamat Email" required>
        </div>
      </div>

      <div class="form-group">
        <div class="input-container">
          <i data-lucide="lock" class="input-icon"></i>
          <input type="password" name="password" class="form-input" id="password" placeholder="Password" required>
          <button type="button" class="password-toggle" onclick="togglePassword()">
            <i data-lucide="eye" id="toggleIcon"></i>
          </button>
        </div>
      </div>

      <div class="forgot-password">
        <a href="#" onclick="alert('Fitur lupa password akan segera hadir!')">Lupa Password?</a>
      </div>

      <button type="submit" class="login-btn">
        <i data-lucide="log-in"></i>
        Masuk
      </button>
    </form>
  </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Password toggle functionality
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                toggleIcon.setAttribute('data-lucide', 'eye');
            }

            // Refresh icons
            lucide.createIcons();
        }

        // Form submission - removed the preventDefault() to allow Laravel form processing
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (!username || !password) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: 'Mohon isi semua field yang diperlukan!',
                    confirmButtonColor: '#dc2626'
                });
            }
        });

        // Add floating animation on input focus
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // SweetAlert for Laravel session messages
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#dc2626',
                timer: 3000,
                showConfirmButton: true
            });
        @endif

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#22c55e',
                timer: 2500,
                showConfirmButton: false
            });
        @endif

        // Handle validation errors
        @if ($errors->any())
            let errorMessages = @json($errors->all());
            let errorText = errorMessages.join('\n');
            
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan!',
                text: errorText,
                confirmButtonColor: '#dc2626'
            });
        @endif
    </script>
</body>

</html>