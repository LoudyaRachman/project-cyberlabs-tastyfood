<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tasty Food')</title>

    <!-- Favicon pakai emoji makanan -->
    <link rel="icon" 
          href="data:image/svg+xml,
          <svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22>
            <text y=%22.9em%22 font-size=%2290%22>🍽️</text>
          </svg>">

    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- GLightbox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">

    <!-- Remove Vite directives -->

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Garis dekoratif */
        .decor-line {
            width: 100px;
            height: 3px;
            background-color: black;
            margin: 0 auto 1.5rem auto;
        }

        /* Mobile adjustments */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem !important;
                text-align: center;
            }

            .hero-subtitle {
                font-size: 1.5rem !important;
                text-align: center;
            }

            .hero-paragraph {
                text-align: center;
                padding: 0 1rem;
            }

            .hero-left {
                padding-left: 1rem !important;
                padding-right: 1rem !important;
            }

            nav.d-flex {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 0.5rem;
            }

            footer .row > div {
                text-align: center !important;
            }

            .decor-line {
                margin-left: auto !important;
                margin-right: auto !important;
            }
        }
    </style>
</head>
<body class="font-sans antialiased bg-light">

    <div class="min-vh-100 d-flex flex-column overflow-hidden">

        {{-- Navbar --}}
        @include('layouts.navigation')

        {{-- Optional Header --}}
        @hasSection('header')
            <header class="bg-white shadow">
                <div class="container py-4">
                    @yield('header')
                </div>
            </header>
        @endif

        {{-- Page Content --}}
        <main class="flex-grow-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')

    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <!-- Init GLightbox -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            GLightbox({ selector: '.glightbox' });
        });
    </script>
</body>
</html>
