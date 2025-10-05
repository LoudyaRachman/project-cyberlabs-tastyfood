@extends('layouts.app')

@section('title', 'Tasty Food - Home')

@section('content')
<style>
/* === HERO SECTION === */
.hero-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
    position: relative;
    background-color: #f8f8f8;
}

.hero-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.hero-left {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding-right: 40px;
    z-index: 2;
    position: relative;
    padding-top: 75px;
}
.hero-right {
    position: absolute;
    top: 0;
    right: 0;
    height: 100vh;
    width: 50vw;
    overflow: hidden;
    z-index: 1;
}
.hero-right img {
    position: absolute;
    top: 39%;
    right: -14%;
    transform: translateY(-50%) scale(1.1);
    width: 100%;
    height: auto;
    min-height: 110vh;
    object-fit: cover;
    object-position: center left;
}
.hero-line { width: 120px; height: 3px; background: black; margin-bottom: 1.5rem; }
.hero-subtitle { font-size: 4.9rem; font-weight: 250; color: #111; line-height: 1.1; }
.hero-title { font-size: 4.5rem; font-weight: 1000; color: #000; margin-bottom: 1rem; line-height: 1.1; }
.hero-paragraph { font-size: 1.4rem; color: #111; line-height: 1.6; margin-bottom: 2rem; }
.btn-black {
    background: #000; color: #fff; padding: 15px 100px; font-weight: 600;
    text-transform: uppercase; border: none; border-radius: 0;
    transition: background 0.3s ease; display: inline-block; width: auto !important; max-width: fit-content;
    font-size: 1.35rem; letter-spacing: 1px; text-decoration: none;
}
.btn-black:hover { background: #333; color: #fff; }

/* === SECTION TITLES === */
.section-title { font-size: 2rem; font-weight: 700; text-align: center; margin-bottom: 0.5rem; }
.section-desc { font-size: 1.4rem; color: #111; text-align: center; max-width: 720px; margin: auto auto 2.5rem; line-height: 1.7; }

/* === TENTANG SECTION === */
.tentang-section {
    background: rgba(255,255,255,0.8);
    padding: 100px 0;
}

.tentang-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

/* === KARTU MAKANAN === */
.bg-makanan-section {
    background: url('{{ asset('images/Group 70.png') }}') center/cover;
    padding: 80px 0;
}

.bg-makanan-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.food-card {
    position: relative; background: #fff; border-radius: 20px;
    padding: 80px 20px 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    text-align: center; width: 100%; min-height: 400px;
    display: flex; flex-direction: column; justify-content: flex-start;
    margin: 4px;
}
.food-card img {
    width: 260px; height: 260px; object-fit: cover;
    position: absolute; top: -130px; left: 50%; transform: translateX(-50%);
}
.food-card .card-title { margin-top: 68px; font-weight: 700; font-size: 2.1rem; }
.food-card .card-desc { margin-top: 10px; font-size: 1.5rem; line-height: 1.5; }

/* === BERITA KAMI === */
.berita-section {
    background: #f9f9f8;
    padding: 80px 0;
}

.berita-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.berita-card-1, .berita-card-2 {
    background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    border: 1px solid #eee; overflow: hidden; display: flex; flex-direction: column;
    height: 100%; min-height: 460px;
}
.berita-img-landscape-1 { width: 100%; height: 465px; object-fit: cover; border-bottom: 1px solid #eee; }
.berita-img-landscape { width: 100%; height: 225px; object-fit: cover; border-bottom: 1px solid #eee; }
.berita-content { padding: 1.2rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
.berita-title { font-weight: 700; font-size: 1.8rem; margin-bottom: 0.5rem; }
.berita-desc { font-size: 0.95rem; color: #555; }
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
.berita-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 0.75rem; }

/* === GALERI === */
.galeri-section {
    background: #fff;
    padding: 80px 0;
}

.galeri-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.galeri-img {
    width: 100%;
    aspect-ratio: 1 / 1;
    object-fit: cover;
    border-radius: 12px;
}

/* === RESPONSIVE === */
@media (min-width:769px) and (max-width:1280px) {
    .hero-section .container,
    .tentang-section .container,
    .bg-makanan-section .container,
    .berita-section .container,
    .galeri-section .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }

    .hero-left {
        padding-top: 75px;
        padding-right: 20px;
    }
    .hero-subtitle { font-size: 3.6rem; }
    .hero-title { font-size: 3.2rem; }
    .hero-paragraph { font-size: 1.1rem; max-width: 520px; }
    .btn-black { padding: 12px 40px; font-size: 1rem; }
    .hero-right img {
        top: 65%;
        right: -8%;
        width: 112%;
        min-height: 100vh;
        transform: translateY(-50%) scale(1.05);
    }

    /* Food Card */
    .food-card {
        min-height: 360px;
        padding: 70px 15px 15px;
    }
    .food-card img {
        width: 180px;
        height: 180px;
        top: -90px;
    }
    .food-card .card-title {
        font-size: 1.2rem;
        margin-top: 70px;
    }
    .food-card .card-desc { font-size: 0.95rem; }

    /* Berita */
    .berita-card-1, .berita-card-2 { min-height: 420px; }
    .berita-title { font-size: 1.4rem; }
    .berita-desc { font-size: 0.9rem; }

    /* Galeri */
    .galeri-img {
        width: 100%;
        max-width: 100%;
        border-radius: 10px;
    }
}

/* Tablet */
@media (max-width: 768px) {
    .hero-section .container,
    .tentang-section .container,
    .bg-makanan-section .container,
    .berita-section .container,
    .galeri-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* === HERO SECTION === */
    .hero-section { padding: 40px 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; position: relative; }
    .hero-left { padding: 0; transform: translateX(-27px); padding-top: 25px; }
    .hero-subtitle { font-size: 1.6rem; transform: translateX(-74px); }
    .hero-title { font-size: 2rem; font-weight: bold; transform: translateX(-26px); }
    .hero-paragraph { font-size: 0.95rem; margin-bottom: 1.2rem; text-align: left; margin-left: 0; transform: translateX(-15px); }
    .hero-right img { position: absolute; top: 55%; right: 5%; transform: translateY(-50%) scale(1.1); width: 100%; height: auto; min-height: 90vh; object-fit: cover; object-position: center left; }

    /* === TENTANG KAMI SECTION === */
    .section-title { font-size: 1.8rem; }
    .section-desc { font-size: 0.95rem; }

    /* === FOOD CARD === */
    .food-card { position: relative; background: #fff; border-radius: 20px; padding: 80px 20px 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); text-align: center; width: 100%; min-height: 400px; display: flex; flex-direction: column; justify-content: center; align-items: center; margin: 4px; }
    .food-card img { width: 150px; height: 150px; object-fit: cover; position: absolute; top: 40px; left: 50%; transform: translateX(-50%); }
    .food-card .card-title { margin-top: 150px; font-weight: 700; }
    .food-card .card-desc { margin-top: 20px; font-size: 1rem; line-height: 1.5; max-width: 90%; }

    /* === BERITA KAMI === */
    .berita-section .row {
        display: flex;
        flex-direction: column !important;
        gap: 20px;
    }
    .berita-section [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
    }
    .berita-card-1, .berita-card-2 {
        width: 100% !important;
        min-height: auto;
    }
    .berita-img-landscape-1, .berita-img-landscape {
        height: auto !important;
        aspect-ratio: 1/1;
        object-fit: cover;
    }

    /* === GALERI KAMI === */
    .galeri-img { aspect-ratio: 1/1; width: 100%; }
    .btn-black { font-size: 0.75rem; padding: 8px 20px; }

    /* === ROW & COLUMN ADJUSTMENTS === */
    .row.justify-content-center > .col-6 { margin-bottom: 20px; }
    .berita-card-2 { width: 100%; }
}

/* 431-767px */
@media (min-width:431px) and (max-width:767px){
    .hero-section .container,
    .tentang-section .container,
    .bg-makanan-section .container,
    .berita-section .container,
    .galeri-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* === HERO SECTION === */
    .hero-section {
        padding: 120px 20px 40px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }
    .hero-left { padding: 0; transform: none; padding-top: 25px; }
    .hero-line { margin: 0 auto 15px auto; }
    .hero-subtitle { font-size: 1.6rem; transform: none; }
    .hero-title { font-size: 2rem; font-weight: bold; transform: none; }
    .hero-paragraph { font-size: 0.95rem; margin: 1rem auto; text-align: center; transform: none; }
    .btn-black {
        font-size: 0.8rem;
        padding: 10px 20px;
        display: block;
        margin: 0 auto;
    }
    .hero-right, .hero-right img { display: none; }

    /* === FOOD CARD === */
    .food-card { min-height: 300px; padding: 60px 10px 10px; }
    .food-card img { width: 100px; height: 100px; top: 14px; }
    .food-card .card-title { font-size: 1rem; margin-top: 60px; }
    .food-card .card-desc { font-size: 0.8rem; margin-top: 1px; }

    /* === BERITA & ABOUT === */
    .berita-section .row {
        display: flex;
        flex-direction: column !important;
        gap: 20px;
    }
    .berita-section [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
    }
    .berita-card-1, .berita-card-2 {
        width: 100% !important;
        min-height: auto;
    }
    .berita-img-landscape-1, .berita-img-landscape {
        height: auto !important;
        aspect-ratio: 1/1;
        object-fit: cover;
    }
}

/* 320-430px */
@media (min-width:320px) and (max-width:430px){
    .hero-section .container,
    .tentang-section .container,
    .bg-makanan-section .container,
    .berita-section .container,
    .galeri-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* === HERO SECTION === */
    .hero-section {
        padding: 120px 20px 40px 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        position: relative;
    }
    .hero-left { padding: 0; transform: none; padding-top: 25px; }
    .hero-line { margin: 0 auto 15px auto; }
    .hero-subtitle { font-size: 1.6rem; transform: none; }
    .hero-title { font-size: 2rem; font-weight: bold; transform: none; }
    .hero-paragraph { font-size: 0.95rem; margin: 1rem auto; text-align: center; transform: none; }
    .btn-black {
        font-size: 0.8rem;
        padding: 10px 20px;
        display: block;
        margin: 0 auto;
    }
    .hero-right, .hero-right img { display: none; }

    /* === FOOD CARD === */
    .food-card { min-height: 300px; padding: 60px 10px 10px; }
    .food-card img { width: 100px; height: 100px; top: 14px; }
    .food-card .card-title { font-size: 1rem; margin-top: 60px; }
    .food-card .card-desc { font-size: 0.8rem; margin-top: 1px; }

    /* === BERITA & ABOUT === */
    .berita-section .row {
        display: flex;
        flex-direction: column !important;
        gap: 20px;
    }
    .berita-section [class*="col-"] {
        width: 100% !important;
        max-width: 100% !important;
    }
    .berita-card-1, .berita-card-2 {
        width: 100% !important;
        min-height: auto;
    }
    .berita-img-landscape-1, .berita-img-landscape {
        height: auto !important;
        aspect-ratio: 1/1;
        object-fit: cover;
    }
}
</style>

{{-- HERO --}}
<div class="container-fluid hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 hero-left">
                <div class="hero-line"></div>
                <div class="hero-subtitle">HEALTHY</div>
                <div class="hero-title">TASTY FOOD</div>
                <p class="hero-paragraph">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.</p>
                <a href="{{ route('tentang') }}" class="btn-black">TENTANG KAMI</a>
            </div>
            <div class="col-md-6 hero-right text-center">
                <img src="{{ asset('images/home-section.png') }}" alt="Hero Image">
            </div>
        </div>
    </div>
</div>

{{-- TENTANG --}}
<div class="container-fluid tentang-section">
    <div class="container text-black text-center">
        <div class="section-title">TENTANG KAMI</div>
        <div class="section-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.</div>
        <div style="width:150px; height:3px; background:black; margin:0 auto 1.5rem;"></div>
    </div>
</div>

{{-- KARTU MAKANAN --}}
<div class="bg-makanan-section">
    <div class="container px-2">
        <div class="row justify-content-center mt-5 pt-4 gx-1 gy-4">
            @for($i=0; $i<4; $i++)
                <div class="col-6 col-md-3 d-flex justify-content-center">
                    <div class="food-card">
                        <img src="{{ asset('images/tentang'.$i.'.png') }}" alt="Makanan">
                        <div class="card-title">LOREM IPSUM</div>
                        <div class="card-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellusornare, augue eu rutrum commodo,</div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>

{{-- BERITA --}}
<div class="container-fluid berita-section">
    <div class="container">
        <div class="section-title">BERITA KAMI</div>
        <div class="row mt-4">
    @if($beritaLainnya->count())
        @php $first = $beritaLainnya[0]; @endphp
        <div class="col-md-6 mb-4">
            <div class="berita-card-1">
                <img src="{{ asset('storage/'.$first->gambar) }}" class="berita-img-landscape-1">
                <div class="berita-content">
                    <div>
                        <div class="berita-title">{{ $first->judul }}</div>
                        <div class="berita-desc">{{ \Illuminate\Support\Str::limit($first->isi, 250) }}</div>
                    </div>
                    <div class="berita-footer">
                        <a href="{{ route('berita.show', $first->id) }}" class="berita-link">Baca selengkapnya</a>
                        <a href="{{ route('berita.show', $first->id) }}" class="ellipsis-link">&hellip;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="row">
                @foreach($beritaLainnya->slice(1, 4) as $berita) {{-- slice dari index 1, ambil 4 --}}
                    <div class="col-6 mb-4">
                        <div class="berita-card-2">
                            <img src="{{ asset('storage/'.$berita->gambar) }}" class="berita-img-landscape">
                            <div class="berita-content p-2">
                                <div>
                                    <div class="berita-title">{{ $berita->judul }}</div>
                                    <div class="berita-desc">{{ \Illuminate\Support\Str::limit($berita->isi, 100) }}</div>
                                </div>
                                <div class="berita-footer">
                                    <a href="{{ route('berita.show', $berita->id) }}" class="berita-link">Baca selengkapnya</a>
                                    <a href="{{ route('berita.show', $berita->id) }}" class="ellipsis-link">&hellip;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <p class="text-center">Belum ada berita.</p>
    @endif
</div>

    </div>
</div>

{{-- GALERI --}}
<div class="galeri-section">
    <div class="container px-3">
        <div class="section-title">GALERI KAMI</div>
        <div class="row mt-4 gx-3">
            @forelse($galeris as $galeri)
                <div class="col-6 col-md-4 mb-3 d-flex justify-content-center">
                    <img src="{{ asset('storage/'.$galeri->gambar) }}" class="galeri-img">
                </div>
            @empty
                <p class="text-center">Belum ada galeri.</p>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('galeri.index') }}" class="btn-black">LIHAT LEBIH BANYAK</a>
        </div>
    </div>
</div>
@endsection
