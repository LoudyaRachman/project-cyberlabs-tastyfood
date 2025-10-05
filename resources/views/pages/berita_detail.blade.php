@extends('layouts.empty') {{-- layout kosong tanpa navbar/footer --}}

@section('title', $berita->judul)

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp

<style>
body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
}

/* WRAPPER DETAIL */
.detail-wrapper {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    justify-content: center;
    min-height: 100vh;
    padding: 40px 20px;
    gap: 40px;
    flex-wrap: nowrap;
}

/* BAGIAN GAMBAR */
.detail-wrapper img {
    width: 50%;
    max-width: 520px;
    height: auto;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* BAGIAN TEKS */
.detail-text {
    width: 50%;
    max-width: 720px;
}

.detail-text h1 {
    font-size: 2.25rem;
    margin-bottom: 16px;
    color: #222;
    line-height: 1.2;
    font-weight: 800;
}

.meta {
    font-size: .9rem;
    color: #777;
    margin-bottom: 18px;
}

.detail-text p {
    font-size: 1.05rem;
    color: #444;
    line-height: 1.8;
    margin-bottom: 16px;
    white-space: pre-wrap;
    text-align: justify;
}

.back-link {
    display: inline-block;
    margin-top: 10px;
    text-decoration: none;
    font-weight: 600;
    color: #111;
    transition: all 0.3s ease;
}

.back-link:hover {
    color: #333;
    transform: translateX(-3px);
}

/* === RESPONSIVE === */

/* Tablet dan Mobile ≤ 992px */
@media (max-width: 992px) {
    .detail-wrapper {
        flex-direction: column;
        align-items: center;
        padding: 30px 20px;
        gap: 30px;
    }

    .detail-wrapper img,
    .detail-text {
        width: 100%;
        max-width: 720px;
    }

    .detail-text h1 {
        font-size: 1.9rem;
        text-align: center;
    }

    .meta {
        text-align: center;
    }

    .detail-text p {
        font-size: 1rem;
    }

    .back-link {
        display: block;
        text-align: center;
        margin-top: 20px;
    }
}

/* Mobile ≤ 425px */
@media (max-width: 425px) {
    .detail-text h1 {
        font-size: 1.6rem;
    }
    .detail-text p {
        font-size: 0.95rem;
    }
}

/* Mobile ≤ 375px */
@media (max-width: 375px) {
    .detail-text h1 {
        font-size: 1.5rem;
    }
    .detail-text p {
        font-size: 0.9rem;
    }
}

/* Mobile ≤ 320px */
@media (max-width: 320px) {
    .detail-text h1 {
        font-size: 1.4rem;
    }
    .detail-text p {
        font-size: 0.85rem;
    }
}
</style>

<div class="detail-wrapper">
    {{-- Gambar --}}
    @php
        $imgSrc = null;
        if (!empty($berita->gambar) && Storage::disk('public')->exists($berita->gambar)) {
            $imgSrc = Storage::url($berita->gambar);
        } elseif (!empty($berita->gambar)) {
            $imgSrc = asset('storage/' . ltrim($berita->gambar, '/'));
        } else {
            $imgSrc = asset('images/placeholder-berita.jpg');
        }
    @endphp

    <img src="{{ $imgSrc }}" alt="{{ $berita->judul }}">

    {{-- Teks --}}
    <div class="detail-text">
        <h1>{{ $berita->judul }}</h1>
        <div class="meta">
            @if(!empty($berita->published_at))
                Dipublikasikan: {{ \Carbon\Carbon::parse($berita->published_at)->translatedFormat('d F Y, H:i') }}
            @else
                Dipublikasikan: -
            @endif
        </div>

        {{-- Konten --}}
        <p>{!! nl2br(e($berita->isi)) !!}</p>

        {{-- Kembali ke daftar berita --}}
        <a class="back-link" href="{{ route('berita.index') }}">← Kembali ke halaman Berita</a>
    </div>
</div>
@endsection
