@extends('layouts.app')

@section('title', 'Tasty Food - Berita')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp

<style>
/* === HERO === */
.news-hero {
    background: url('{{ asset('images/Group 70.png') }}') center/cover no-repeat;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 83px;
    position: relative;
}
.news-title {
    font-size: 4rem;
    font-weight: 1000;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    margin: 0;
    position: relative;
    z-index: 2;
    margin-top: 40px;
}

/* Full-bleed bg */
.section-bleed {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
}

/* Highlight */
.highlight-section { 
    padding: 60px 0; 
    background: #f7f7f7; 
}

.highlight-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.highlight-img {
    border-radius: 16px;
    width: 100%;
    max-width: 520px;
    aspect-ratio: 1/1;
    object-fit: cover;
    box-shadow: 0 8px 24px rgba(0,0,0,.08);
}
.highlight-text { padding-left: 24px; }
.highlight-text .highlight-title {
    font-size: 2.25rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .3px;
    line-height: 1.25;
    margin: .25rem 0 1rem 0;
    color: #111;
}
.highlight-text .highlight-desc {
    font-size: 1rem;
    line-height: 1.8;
    color: #555;
    margin-bottom: 1rem;
    max-width: 48ch;
}

/* Button Kotak */
.btn-black {
    background: #111;
    color: #fff;
    padding: 12px 28px;
    font-weight: 700;
    border: none;
    margin-top: 0.5rem;
    text-transform: uppercase;
    font-size: 0.9rem;
    border-radius: 0;
}
.btn-black:hover { background: #333; }

/* Berita Lainnya */
.berita-lainnya { 
    background: #fff; 
    padding: 60px 0; 
}

.berita-lainnya .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.berita-title { font-size: 1.3rem; font-weight: 700; margin-top: .75rem; }
.berita-desc { font-size: 0.95rem; color: #555; margin-top: .5rem; }
.d-flex.justify-content-between {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.berita-link {
    color: #fbbf24;
    font-weight: 600;
    text-decoration: none;
    line-height: 1.2;
}
.ellipsis-link {
    color: #888;
    font-weight: 600;
    font-size: 1.3rem;
    text-decoration: none;
    line-height: 1.2;
    display: inline-flex;
    align-items: center;
}

.berita-card {
    background: white; 
    border: 1px solid #eee; 
    border-radius: 16px;
    overflow: hidden; 
    padding-bottom: 1rem;
    box-shadow: 0 2px 12px rgba(0,0,0,0.03); 
    height: 100%;
}
.berita-card img { width: 100%; height: 160px; object-fit: cover; }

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

/* === RESPONSIVE === */
/* === LAPTOP 769-1280px === */
@media (min-width: 769px) and (max-width: 1280px) {
    /* Hero */
    .news-hero {
        padding-left: 95px;
        padding-right: 95px;
    }
    .news-title {
        font-size: 3rem;
        text-align: left;
    }

    /* Highlight Section */
    .highlight-section .container,
    .berita-lainnya .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }
    .highlight-section .col-md-5 {
        flex: 0 0 45%;
        max-width: 45%;
    }
    .highlight-section .col-md-6.offset-md-1 {
        flex: 0 0 50%;
        max-width: 50%;
        margin-left: 5%;
    }
    .highlight-section .col-md-5,
    .highlight-section .col-md-6 {
        text-align: left;
    }
    .highlight-title { font-size: 1.8rem; }
    .highlight-desc { font-size: 0.95rem; }
    .berita-title { font-size: 1.2rem; }
    .berita-desc { font-size: 0.9rem; }
}

/* === RESPONSIVE TABLET ≤768px === */
@media (max-width: 768px) {
    .highlight-section .container,
    .berita-lainnya .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* HERO */
    .news-hero {
        padding-left: 87px;
        padding-right: 20px;
        padding-top: 30px;
        justify-content: center;
    }
    .news-title {
        font-size: 2.5rem;
        text-align: left;
        width: 100%;
        margin-bottom: 1rem;
    }

    /* HIGHLIGHT SECTION */
    .highlight-section .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .highlight-section .col-md-5,
    .highlight-section .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
        text-align: center;
    }
    .highlight-section .col-md-6.offset-md-1 {
        margin-left: 0;
    }
    .highlight-img {
        width: 80% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
    .highlight-title {
        font-size: 1.6rem;
    }
    .highlight-desc {
        font-size: 0.9rem;
    }

    /* BERITA LAINNYA */
    .berita-lainnya .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .berita-lainnya .col-md-4 {
        flex: 0 0 100%;
        max-width: 100%;
        text-align: center;
    }
    .berita-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
    .berita-title {
        font-size: 1.25rem;
    }
    .berita-desc {
        font-size: 0.9rem;
    }
}

/* 431-767px*/
@media (min-width: 431px) and (max-width: 767px){
    .highlight-section .container,
    .berita-lainnya .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .news-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }

    .news-title {
        font-size: 2rem;
        text-align: center;
        width: 100%;
        margin: 0 auto;
    }

    .highlight-section .col-md-5,
    .highlight-section .col-md-6,
    .berita-lainnya .col-md-4 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .highlight-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .berita-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .highlight-title {
        font-size: 1.5rem;
        text-align: center;
    }

    .highlight-desc {
        font-size: 0.85rem;
        text-align: center;
    }

    .berita-title {
        font-size: 1.1rem;
        text-align: center;
    }

    .berita-desc {
        font-size: 0.8rem;
        text-align: center;
    }
}

/* === RESPONSIVE MOBILE === */
@media (min-width: 320px) and (max-width: 430px){
    .highlight-section .container,
    .berita-lainnya .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .news-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }

    .news-title {
        font-size: 2rem;
        text-align: center;
        width: 100%;
        margin: 0 auto;
    }

    .highlight-section .col-md-5,
    .highlight-section .col-md-6,
    .berita-lainnya .col-md-4 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .highlight-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .berita-card img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .highlight-title {
        font-size: 1.5rem;
        text-align: center;
    }

    .highlight-desc {
        font-size: 0.85rem;
        text-align: center;
    }

    .berita-title {
        font-size: 1.1rem;
        text-align: center;
    }

    .berita-desc {
        font-size: 0.8rem;
        text-align: center;
    }
}
</style>

{{-- HERO --}}
<div class="news-hero">
    <div class="news-title">BERITA KAMI</div>
</div>

{{-- HIGHLIGHT --}}
@if(!empty($highlight))
<section class="section-bleed highlight-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-5 d-flex justify-content-start">
                @php
                    $highlightGambar = $highlight->gambar && Storage::disk('public')->exists($highlight->gambar)
                        ? Storage::url($highlight->gambar)
                        : asset('images/placeholder-berita.jpg');
                @endphp
                <img src="{{ $highlightGambar }}" alt="{{ $highlight->judul ?? 'Highlight' }}" class="highlight-img">
            </div>
            <div class="col-md-6 offset-md-1 highlight-text">
                <h3 class="highlight-title">{{ $highlight->judul ?? 'Judul kosong' }}</h3>
                <p class="highlight-desc">{{ $highlight->isi ?? $highlight->konten ?? '-' }}</p>
                <a href="{{ route('berita.show', $highlight->id ?? '') }}" class="btn btn-black">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- BERITA LAINNYA --}}
@if(!empty($beritaLainnya) && $beritaLainnya->count())
<section class="section-bleed berita-lainnya">
    <div class="container">
        <h3 class="mb-4" style="font-weight:800; font-size:1.9rem; transform: translateY(-20px);">BERITA LAINNYA</h3>

        <div class="row g-4">
            @foreach($beritaLainnya as $berita)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="berita-card">
                        @php
                            $gambarBerita = $berita->gambar && Storage::disk('public')->exists($berita->gambar)
                                ? Storage::url($berita->gambar)
                                : asset('images/placeholder-berita-sm.jpg');
                        @endphp
                        <img src="{{ $gambarBerita }}" alt="{{ $berita->judul }}">

                        <div class="px-3">
                            <h5 class="berita-title">{{ Str::limit($berita->judul, 40, '...') }}</h5>
                            <div class="berita-desc">
                                {{ Str::limit($berita->isi ?? $berita->konten ?? '-', 99, '...') }}
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <a href="{{ route('berita.show', $berita->id) }}" class="berita-link">Baca Selengkapnya</a>
                                <a href="{{ route('berita.show', $berita->id) }}" class="ellipsis-link">&hellip;</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if ($beritaLainnya->hasPages())
            <ul class="pagination">
                @if ($beritaLainnya->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $beritaLainnya->previousPageUrl() }}">Previous</a></li>
                @endif

                @foreach ($beritaLainnya->getUrlRange(1, $beritaLainnya->lastPage()) as $page => $url)
                    <li class="page-item {{ $beritaLainnya->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                @if ($beritaLainnya->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $beritaLainnya->nextPageUrl() }}">Next</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                @endif
            </ul>
        @endif
    </div>
</section>
@else
<section class="section-bleed">
    <div class="container" style="padding-left: 83px !important; padding-right: 83px !important; max-width: 100% !important;">
        <p class="mt-4">Belum ada berita dipublikasikan.</p>
    </div>
</section>
@endif
@endsection
