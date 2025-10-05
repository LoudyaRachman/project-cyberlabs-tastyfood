@extends('layouts.app')

@section('title', 'Tasty Food - Galeri')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

<style>
/* === HERO === */
.galeri-hero {
    background: url('{{ asset('images/Group 70.png') }}') center/cover no-repeat;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 83px;
    position: relative;
}
.galeri-title {
    font-size: 4rem;
    font-weight: 1000;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    margin: 0;
    position: relative;
    z-index: 2;
    margin-top: 40px;
}

/* Full-bleed background */
.section-bleed {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
}

/* === CAROUSEL === */
.galeri-carousel {
    background: #fafafa;
    padding: 60px 0;
    position: relative;
}

.galeri-carousel .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.carousel-img {
    width: 100%;
    height: 450px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
}
.carousel-control-prev,
.carousel-control-next {
    width: 48px; height: 48px;
    background: #fff; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    top: 50%; transform: translateY(-50%);
    position: absolute; z-index: 10;
    opacity: 1 !important;
}
.carousel-control-prev { left: -22px; }
.carousel-control-next { right: -22px; }
.carousel-control-prev span,
.carousel-control-next span {
    font-size: 2.1rem;
    font-weight: 700;
    color: #111;
    line-height: 1;
}

/* === GRID GALERI === */
.galeri-grid {
    background: #fff;
    padding: 60px 0;
}

.galeri-grid .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.galeri-card {
    background: white;
    border: 1px solid #eee;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.03);
    transition: transform .25s ease;
    height: 100%;
}
.galeri-card img {
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: 12px;
    cursor: pointer;
    transition: transform .25s ease;
}
.galeri-card img:hover { transform: scale(1.03); }

/* Modern Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 6px;
    padding: 0;
    list-style: none;
    margin-top: 2rem;
}
.page-item {
    border-radius: 6px;
    overflow: hidden;
}
.page-link {
    display: block;
    padding: 8px 14px;
    color: #111;
    background: #f5f5f5;
    border: 1px solid #ddd;
    text-decoration: none;
    transition: all 0.2s;
    cursor: pointer;
}
.page-item.active .page-link {
    background-color: #111;
    color: #fff;
    border-color: #111;
}
.page-link:hover {
    background-color: #111;
    color: #fff;
    border-color: #111;
}
.page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

/* === LAPTOP 769-1280px === */
@media (min-width: 769px) and (max-width: 1280px) {
    /* Hero */
    .galeri-hero {
        padding-left: 95px;
        padding-right: 95px;
    }
    .galeri-title {
        font-size: 3rem;
        text-align: left;
    }

    /* Carousel and Grid */
    .galeri-carousel .container,
    .galeri-grid .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }
    .galeri-grid .col-md-4 {
        flex: 0 0 33.333%;
        max-width: 33.333%;
    }
    .carousel-img {
        width: 100%;
        height: 400px;
    }
    .galeri-card img {
        width: 100%;
        aspect-ratio: 1/1;
    }
}

/* === RESPONSIVE TABLET ≤768px === */
@media (max-width: 768px) {
    .galeri-carousel .container,
    .galeri-grid .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* HERO */
    .galeri-hero {
        padding-left: 87px;
        padding-right: 20px;
        padding-top: 30px;
        justify-content: center;
    }
    .galeri-title {
        font-size: 2.5rem;
        text-align: left;
        width: 100%;
        margin-bottom: 1rem;
    }

    /* CAROUSEL */
    .galeri-carousel .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .carousel-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto;
    }

    /* GRID */
    .galeri-grid .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .galeri-grid .col-md-4 {
        flex: 0 0 100%;
        max-width: 100%;
        text-align: center;
    }
    .galeri-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}

/* 431-767px*/
@media (min-width:431px) and (max-width:767px){
    .galeri-carousel .container,
    .galeri-grid .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .galeri-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }

    .galeri-title {
        font-size: 2rem;
        text-align: center;
        width: 100%;
        margin: 0 auto;
    }

    .galeri-grid .col-md-4 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .carousel-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto;
    }

    .galeri-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}

/* === RESPONSIVE MOBILE === */
@media (min-width: 320px) and (max-width: 430px){
    .galeri-carousel .container,
    .galeri-grid .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .galeri-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }

    .galeri-title {
        font-size: 2rem;
        text-align: center;
        width: 100%;
        margin: 0 auto;
    }

    .galeri-grid .col-md-4 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .carousel-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto;
    }

    .galeri-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}
</style>

{{-- HERO --}}
<div class="galeri-hero">
    <div class="galeri-title">GALERI KAMI</div>
</div>

{{-- CAROUSEL --}}
@if(isset($carousel) && $carousel->count())
<section class="section-bleed galeri-carousel">
    <div class="container">
        <div id="galeriCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($carousel as $i => $item)
                    @php
                        $imgUrl = !empty($item->gambar) && Storage::disk('public')->exists($item->gambar)
                            ? Storage::url($item->gambar)
                            : asset('images/placeholder-berita-sm.jpg');
                    @endphp
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <a href="{{ $imgUrl }}" class="glightbox" data-gallery="carousel">
                            <img src="{{ $imgUrl }}" class="d-block w-100 carousel-img" alt="Carousel">
                        </a>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#galeriCarousel" data-bs-slide="prev">
                <span aria-hidden="true">&lt;</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#galeriCarousel" data-bs-slide="next">
                <span aria-hidden="true">&gt;</span>
            </button>
        </div>
    </div>
</section>
@endif

{{-- GRID GALERI --}}
@if($galeris->count())
<section class="section-bleed galeri-grid">
    <div class="container">
        <div class="row g-4">
            @foreach($galeris as $item)
                @php
                    $imgUrl = !empty($item->gambar) && Storage::disk('public')->exists($item->gambar)
                        ? Storage::url($item->gambar)
                        : asset('images/placeholder-berita-sm.jpg');
                @endphp
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="galeri-card">
                        <a href="{{ $imgUrl }}" class="glightbox" data-gallery="galeri">
                            <img src="{{ $imgUrl }}" alt="Galeri">
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Modern Pagination --}}
        @if ($galeris->hasPages())
            <ul class="pagination">
                {{-- Previous --}}
                @if ($galeris->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $galeris->previousPageUrl() }}">Previous</a></li>
                @endif

                {{-- Page Numbers --}}
                @foreach ($galeris->getUrlRange(1, $galeris->lastPage()) as $page => $url)
                    <li class="page-item {{ $galeris->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- Next --}}
                @if ($galeris->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $galeris->nextPageUrl() }}">Next</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                @endif
            </ul>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Scroll to pagination if not on first page
                if (window.location.search.includes('page=') && !window.location.search.includes('page=1')) {
                    document.querySelector('.pagination').scrollIntoView({behavior: 'smooth'});
                }
            });
        </script>
    </div>
</section>
@else
<section class="section-bleed galeri-grid">
    <div class="container text-center">
        <p class="mt-4">Belum ada gambar dipublikasikan di galeri.</p>
    </div>
</section>
@endif

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        GLightbox({ selector: '.glightbox' });
    });
</script>
@endsection