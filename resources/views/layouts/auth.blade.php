<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login Admin')</title>
    <!-- Favicon pakai emoji makanan -->
    <link rel="icon" 
          href="data:image/svg+xml,
          <svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22>
            <text y=%22.9em%22 font-size=%2290%22>🔑</text>
          </svg>">
    

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
        }
        .login-card {
            max-width: 380px;
            width: 100%;
            padding: 2rem;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .login-card h3 {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border-radius: 6px 0 0 6px;
        }
        .input-group-text {
            cursor: pointer;
            border-radius: 0 6px 6px 0;
            background: #fff;
        }
        .btn-warning {
            font-weight: 600;
        }

        /* ================= RESPONSIVE ================= */

        /* HP kecil (≤430px) */
@media (min-width:320px) and (max-width:430px) {
    body {
        padding: 35px !important;   /* kasih jarak biar lega */
    }
    .login-card {
        padding: 1rem !important;
        max-width: 100% !important;
        margin: 0 auto;             /* center */
    }
    h3 {
        font-size: 16px !important;
    }
    .form-label {
        font-size: 12px !important;
    }
    .form-control, .input-group-text {
        font-size: 12px !important;
        padding: 6px 8px !important;
    }
    .btn {
        font-size: 12px !important;
        padding: 8px !important;
    }
}

/* 431-767px*/
@media (min-width:431px) and (max-width:767px) {
    body {
        padding: 35px !important;   /* kasih jarak biar lega */
    }
    .login-card {
        padding: 1rem !important;
        max-width: 100% !important;
        margin: 0 auto;             /* center */
    }
    h3 {
        font-size: 16px !important;
    }
    .form-label {
        font-size: 12px !important;
    }
    .form-control, .input-group-text {
        font-size: 12px !important;
        padding: 6px 8px !important;
    }
    .btn {
        font-size: 12px !important;
        padding: 8px !important;
    }
}


        /* Tablet (431px–768px) */
        @media (min-width: 431px) and (max-width: 768px) {
            .login-card {
                max-width: 450px !important;
                padding: 1.5rem !important;
            }
            h3 {
                font-size: 18px !important;
            }
        }

        /* Laptop kecil (769px–1024px) */
        @media (min-width: 769px) and (max-width: 1024px) {
            .login-card {
                max-width: 420px !important;
            }
        }

        /* Desktop besar (≥1440px) */
        @media (min-width: 1440px) {
            .login-card {
                max-width: 400px !important;
            }
        }
    </style>
</head>
<body>
    <main class="d-flex align-items-center justify-content-center min-vh-100">
        <div class="login-card">
            <div class="text-center mb-4">
                <i class="fas fa-user-shield fa-2x text-warning mb-2"></i>
                <h3>Login Admin</h3>
                <p class="text-muted">Masuk untuk mengelola website</p>
            </div>

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           placeholder="Email"
                           required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Password" 
                               required>
                        <span class="input-group-text" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </span>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </div>

                {{-- Tombol kembali ke home --}}
                <div class="d-grid">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Kembali ke Home
                    </a>
                </div>
            </form>
        </div>
    </main>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script toggle password --}}
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', () => {
            const type = passwordField.type === 'password' ? 'text' : 'password';
            passwordField.type = type;

            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>
