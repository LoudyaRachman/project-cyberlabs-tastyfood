@php
    $current = Request::path();
    $isHome = $current == '/' || $current == 'home' || $current == 'login' || $current == 'dashboard';
@endphp

<style>
/* LINK EFFECT */
.navbar-wrapper nav a {
    transition: transform 0.3s ease;
    display: inline-block;
    padding: 4px 8px;
    border-radius: 6px;
}

.navbar-wrapper nav a:hover { transform: scale(1.05); }
.navbar-wrapper nav a:active { transform: scale(0.95); }

.navbar-wrapper .brand-link { text-decoration: none; }
.navbar-wrapper .brand-link:hover h1 { text-decoration: underline; }

/* HAMBURGER DEFAULT */
.navbar .navbar-toggler {
    display: none;
    align-items: center;
    height: auto;
}

/* MOBILE & TABLET (≤991px) */
@media (max-width: 991px) {
    .navbar .navbar-toggler { display: flex; }

    .navbar-wrapper .container-fluid {
        justify-content: space-between;
        align-items: center;
    }

    /* Collapse menu */
    .navbar-collapse {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: {{ $isHome ? '#fff' : '#000' }};
        padding: 1rem;
        border-radius: 0 0 8px 8px;
        z-index: 999;
        text-align: center;
    }

    /* Menu item block */
    .navbar-collapse nav {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .navbar-collapse nav a {
        display: block;
        width: 100%;
        margin: 0.25rem 0;
        font-size: 0.95rem;
    }

    /* Brand font size mobile/tablet */
    .navbar-wrapper .brand-link h1 { font-size: 1.8rem; }

    /* ✅ Turunkan navbar mobile juga */
    .navbar-wrapper {
        margin-top: 20px;
    }

    /* ✅ Turunkan hero teks */
    .hero-left {
        padding-top: 30px;
    }
}

/* MOBILE SMALL S-320px */
@media (min-width: 320px) and (max-width: 344px) {
    .navbar-wrapper .brand-link h1 { 
        font-size: 1.1rem;  
        margin: 0; 
        text-align: center;
    }

    .navbar-toggler {
        width: 50px;         
        height: 50px;
        margin: 0 auto;
        display: block;
    }

    .navbar-wrapper {
        text-align: center;
    }
}

/* MOBILE MEDIUM M-375px */
@media (min-width: 320px) and (max-width: 375px) {
    .navbar-wrapper .brand-link h1 { font-size: 1.6rem; }
    .navbar-collapse nav a { font-size: 0.9rem; }
}

/* MOBILE LARGE L-425px */
@media (min-width: 376px) and (max-width: 430px) {
    .navbar-wrapper .brand-link h1 { font-size: 1.7rem; }
    .navbar-collapse nav a { font-size: 0.95rem; }
}

/* 431-767px*/
@media (min-width:431px) and (max-width:767px){
    .navbar-wrapper .brand-link h1 { font-size: 1.7rem; }
    .navbar-collapse nav a { font-size: 0.95rem; }
}

/* TABLET 426–991px */
@media (min-width: 426px) and (max-width: 991px) {
    .navbar-wrapper .brand-link h1 { font-size: 1.85rem; }
    .navbar-collapse nav a { font-size: 0.95rem; }

    /* ✅ Turunkan navbar tablet juga */
    .navbar-wrapper {
        margin-top: 30px;
    }

    /* ✅ Turunkan hero teks tablet */
    .hero-left {
        padding-top: 40px;
    }
}

/* LAPTOP (≥992px) */
@media (min-width: 992px) {
    .navbar-collapse {
        display: flex !important;
        justify-content: {{ $isHome ? 'flex-start' : 'flex-end' }};
        position: static;
        width: auto;
        background: none;
        padding: 0;
        border-radius: 0;
        text-align: unset;
    }

    .navbar-collapse nav {
        flex-direction: row;
        align-items: center;
    }

    .navbar-collapse nav a {
        display: inline-block;
        margin: 0 12px;
        font-size: 1rem;
    }

    .navbar-wrapper .brand-link h1 { font-size: 2.5rem; }

    /* ✅ Turunkan navbar desktop */
    .navbar-wrapper {
        margin-top: 50px;
    }

    /* ✅ Turunkan hero teks desktop */
    .hero-left {
        padding-top: 60px;
    }
}
</style>

<div class="container-fluid py-4 px-5 navbar-wrapper"
     style="position: absolute; top: 0; width: 100%; z-index: 100;">
     
    <nav class="navbar navbar-expand-lg w-100 {{ $isHome ? '' : 'navbar-dark' }} p-0">
        <div class="container-fluid px-0 d-flex align-items-center">

            <!-- Brand -->
            <a href="/login" class="brand-link" style="margin-left: 30px;">
                <h1 class="fw-bold m-0" style="color: {{ $isHome ? '#000' : '#fff' }};">
                    TASTY FOOD
                </h1>
            </a>

            <!-- Hamburger -->
            <button class="navbar-toggler border-0 shadow-none ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarMenu">
                <nav class="d-flex gap-4 flex-wrap">
                    <a href="/" class="{{ $isHome ? 'text-dark' : 'text-white' }} fw-normal text-decoration-none">HOME</a>
                    <a href="/tentang" class="{{ $isHome ? 'text-dark' : 'text-white' }} fw-normal text-decoration-none">TENTANG</a>
                    <a href="/berita" class="{{ $isHome ? 'text-dark' : 'text-white' }} fw-normal text-decoration-none">BERITA</a>
                    <a href="/galeri" class="{{ $isHome ? 'text-dark' : 'text-white' }} fw-normal text-decoration-none">GALERI</a>
                    <a href="/kontak" class="{{ $isHome ? 'text-dark' : 'text-white' }} fw-normal text-decoration-none">KONTAK</a>
                </nav>
            </div>

        </div>
    </nav>
</div>