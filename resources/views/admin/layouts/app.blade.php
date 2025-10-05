<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - TastyFood')</title>
    <!-- Favicon pakai emoji -->
    <link rel="icon" 
          href="data:image/svg+xml,
          <svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22>
            <text y=%22.9em%22 font-size=%2290%22>👨‍💻</text>
          </svg>">

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* === GLOBAL === */
        body { 
            background: #f8f9fa; 
            font-family: 'Inter', Arial, sans-serif; 
            display: flex;
            margin: 0;
            min-height: 100vh;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 240px;
            position: fixed;
            top: 0; 
            bottom: 0; 
            left: 0;
            background: #202020ff;
            color: #fff;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            z-index: 1050;
            padding-top: 1rem;
            overflow-y: auto;
        }

        .sidebar .brand {
            font-weight: 600;
            font-size: 1.2rem;
            padding: 0 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }
        .sidebar .brand i { margin-right: 8px; }

        .sidebar a.nav-link {
            color: #ccc;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            position: relative;
            font-weight: 500;
        }
        .sidebar a.nav-link i { margin-right: 10px; }
        .sidebar a.nav-link:hover,
        .sidebar a.nav-link.active {
            background: #495057;
            color: #ffc107 !important;
        }

        .sidebar .badge {
            position: absolute;
            right: 15px;
            font-size: 0.75rem;
        }

        /* === MAIN CONTENT === */
        main {
            margin-left: 240px;
            padding: 2rem;
            flex-grow: 1;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        /* === TOGGLE BUTTON === */
        .toggle-btn {
            display: none;
            position: fixed;
            z-index: 1100;
            background: #343a40;
            color: #fff;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 1rem;
        }

        /* === DESKTOP ≥1024px === */
        @media (min-width: 1024px) {
            .sidebar { transform: translateX(0); }
            main { margin-left: 240px; }
            .toggle-btn { display: none; }
        }

        /* === TABLET 768px-1023px === */
        @media (min-width: 768px) and (max-width: 1023px){
            .sidebar { 
                width: 250px; 
                transform: translateX(-100%);
            }
            .sidebar.show { transform: translateX(0); }
            main { margin-left: 0; padding: 1.5rem; }
            .toggle-btn { display: block; top: 10px; left: 10px; }
        }

        /* === MOBILE ≤767px === */
        @media (max-width: 767px){
            .sidebar {
                width: 200px;
                transform: translateX(-100%);
            }
            .sidebar.show { transform: translateX(0); }
            main { margin-left: 0; padding: 1rem; }
            .toggle-btn { display: block; top: 10px; left: 10px; padding: 6px 10px; font-size: 0.9rem; }
        }

        /* Modal centering */
        .modal-dialog {
            display: flex;
            align-items: center;
            min-height: calc(100vh - 1rem);
            margin: 1rem auto;
        }

        @media (max-width: 767px) {
            .modal-dialog {
                margin: 0.5rem;
                min-height: calc(100vh - 1rem);
            }
        }
    </style>
</head>
<body>

    <!-- Toggle button -->
    <button class="toggle-btn"><i class="fas fa-bars"></i></button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fas fa-utensils"></i> Tasty Food Admin
        </div>

        <div class="menu-top">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">
                <i class="fas fa-newspaper"></i> Berita
            </a>
            <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
                <i class="fas fa-images"></i> Galeri
            </a>
            <a class="nav-link {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}" href="{{ route('admin.kontak.index') }}">
                <i class="fas fa-user"></i> Kontak
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}" href="{{ route('admin.pesan.index') }}">
                <i class="fas fa-envelope"></i> Pesan
                @if(isset($sidebarTotalPesan) && $sidebarTotalPesan > 0)
                    <span class="badge bg-danger">{{ $sidebarTotalPesan }}</span>
                @endif
            </a>

            <a class="nav-link" href="{{ route('home') }}" target="_blank">
                <i class="fas fa-external-link-alt"></i> Website
            </a>

            <hr style="border-color: #ffffffff; margin: 0.5rem 0;">

            <!-- Trash -->
            <a class="nav-link {{ request()->routeIs('admin.berita.trash') ? 'active' : '' }}" href="{{ route('admin.berita.trash') }}">
                <i class="fas fa-trash"></i> Sampah Berita
                @if($trashBerita > 0)
                    <span class="badge bg-warning text-dark">{{ $trashBerita }}</span>
                @endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.galeri.trash') ? 'active' : '' }}" href="{{ route('admin.galeri.trash') }}">
                <i class="fas fa-trash"></i> Sampah Galeri
                @if($trashGaleri > 0)
                    <span class="badge bg-warning text-dark">{{ $trashGaleri }}</span>
                @endif
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pesan.trash') ? 'active' : '' }}" href="{{ route('admin.pesan.trash') }}">
                <i class="fas fa-trash"></i> Sampah Pesan
                @if($trashPesan > 0)
                    <span class="badge bg-warning text-dark">{{ $trashPesan }}</span>
                @endif
            </a>

            <hr style="border-color: #ffffffff; margin: 0.5rem 0;">

            <a class="nav-link text-danger logout" href="{{ route('logout') }}" onclick="event.preventDefault(); confirmLogout();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Bootstrap Bundle JS & SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const toggleBtn = document.querySelector('.toggle-btn');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', () => {
            sidebar.classList.add('show');
            toggleBtn.style.display = 'none';
        });

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 1024) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                    toggleBtn.style.display = 'block';
                }
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                toggleBtn.style.display = 'block';
            }
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Yakin ingin logout?',
                text: "Anda akan keluar dari halaman admin.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>

</body>
</html>
