@extends('layouts.app')

@section('title', 'Tasty Food - Tentang')

@section('content')
<style>
/* === HERO === */
.about-hero {
    background: url('{{ asset('images/Group 70.png') }}') center/cover no-repeat;
    height: 60vh; 
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 83px; 
    position: relative;
}

.about-title {
    font-size: 4rem;
    font-weight: 1000;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    margin: 0;
    position: relative;
    z-index: 2;
    margin-top: 40px;
}

/* === ABOUT SECTION === */
.about-section {
    background-color: #f7f7f7;
    padding: 60px 0;
}

.about-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.about-subtitle {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 1rem;
    color: #000000ff;
}

.about-desc {
    font-size: 1rem;
    line-height: 1.8;
    color: #000000ff;
    margin-bottom: 1rem;
}

.about-img {
    border-radius: 16px;
    object-fit: cover;
}

/* === VISI & MISI SECTION === */
.visi-misi-section {
    background-color: #fff;
    padding: 80px 0;
}

.visi-misi-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

/* === LAPTOP 769-1280px === */
@media (min-width: 769px) and (max-width: 1280px) {
    /* Hero */
    .about-hero {
        padding-left: 95px;
        padding-right: 95px;
    }
    .about-title {
        font-size: 3rem;
        text-align: left;
    }

    /* About Section */
    .about-section .container,
    .visi-misi-section .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }
    .about-section .col-md-6,
    .visi-misi-section .col-md-6 {
        flex: 0 0 50%;
        max-width: 50%;
        text-align: left;
    }
    .about-subtitle { font-size: 1.75rem; }
    .about-desc { font-size: 1rem; }
    .about-img,
    .visi-misi-section .col-md-6 img {
        width: 48% !important;
        height: auto !important;
        margin: 0.5rem 0;
    }
}

/* === RESPONSIVE TABLET ≤768px === */
@media (max-width: 768px) {
    .about-section .container,
    .visi-misi-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    /* HERO */
    .about-hero {
        padding-left: 87px; 
        padding-right: 20px; 
        padding-top: 30px; 
        justify-content: center;
    }
    .about-title {
        font-size: 2.5rem;
        text-align: left;
        width: 100%;
        margin-bottom: 1rem;
    }

    /* ABOUT SECTION */
    .about-section .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .about-section .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
        text-align: center;
    }
    .about-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
    .about-subtitle {
        font-size: 1.5rem;
    }
    .about-desc {
        font-size: 0.95rem;
    }

    /* VISI & MISI */
    .visi-misi-section .row {
        flex-wrap: wrap;
        gap: 20px;
    }
    .visi-misi-section .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
        text-align: center;
    }
    .visi-misi-section .col-md-6 img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}

/* 431-767px*/
@media (min-width:431px) and (max-width:767px){
    .about-section .container,
    .visi-misi-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .about-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;   
        text-align: center;   
    }

    .about-title {
        font-size: 2rem;       
        text-align: center;    
        width: 100%;           
        margin: 0 auto;  
    }

    .about-subtitle {
        font-size: 1.25rem;
        text-align: center;
    }

    .about-desc {
        font-size: 0.85rem;
        text-align: center;
    }

    .about-section .col-md-6,
    .visi-misi-section .col-md-6 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .about-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .visi-misi-section .col-md-6 img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}

/* === RESPONSIVE MOBILE === */
@media (min-width: 320px) and (max-width: 430px){
    /* Paksa container padding */
    .about-section .container,
    .visi-misi-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .about-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }

    .about-title {
        font-size: 2rem;
        text-align: center;
        width: 100%;
        margin: 0 auto;  
    }

    .about-subtitle {
        font-size: 1.25rem;
        text-align: center;
    }

    .about-desc {
        font-size: 0.85rem;
        text-align: center;
    }

    .about-section .col-md-6,
    .visi-misi-section .col-md-6 {
        text-align: center;
        flex: 0 0 100%;
        max-width: 100%;
    }

    .about-img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }

    .visi-misi-section .col-md-6 img {
        width: 90% !important;
        height: auto !important;
        margin: 0 auto 1rem auto;
    }
}
</style>

{{-- HERO --}}
<div class="about-hero">
    <div class="about-title">TENTANG KAMI</div>
</div>

{{-- ABOUT SECTION --}}
<div class="about-section">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <div class="about-subtitle">TASTY FOOD</div>
                <div class="about-desc" style="font-weight: 600;">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
                </div>
                <div class="about-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget lacus. Nullam vitae dignissim neque, vel luctus ex. Fusce sit amet viverra ante.
                </div>
            </div>
            <div class="col-md-6 d-flex gap-3 justify-content-center flex-wrap">
                <img src="{{ asset('images/Galeri0.jpg') }}" class="about-img" style="width: 42%; height: 380px;">
                <img src="{{ asset('images/sebastian-coman-photography-eBmyH7oO5wY-unsplash.jpg') }}" class="about-img" style="width: 42%; height: 380px;">
            </div>
        </div>
    </div>
</div>

{{-- VISI & MISI SECTION --}}
<div class="visi-misi-section">
    <div class="container">
        {{-- VISI --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-6 d-flex gap-3 justify-content-center flex-wrap">
                <img src="{{ asset('images/fathul-abrar-T-qI_MI2EMA-unsplash.jpg') }}" class="about-img" style="width: 48%; height: 280px; margin: 20px 0;">
                <img src="{{ asset('images/michele-blackwell-rAyCBQTH7ws-unsplash.jpg') }}" class="about-img" style="width: 48%; height: 280px; margin: 20px 0;">
            </div>
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <div class="about-subtitle">VISI</div>
                <div class="about-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque
magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. Curabitur facilisis
leclus vilae eros malesuada elelena. Mauris edel lenus oalo. rhaselus
vestiu um turos ac sem comimodo, al bosuere eros consecuet. Duis neo ex at ante volutpat posuere. Morbi vel nunc tortor. Nulla facilisi. Nulla
accumson uomcoroer ourus nec venenotis.lorem losum color sit amet
consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.
                </div>
            </div>
        </div>

        {{-- MISI --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <div class="about-subtitle">MISI</div>
                <div class="about-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce scelerisque
magna aliquet cursus tempus. Duis viverra metus et turpis elementum elementum. Aliquam rutrum placerat tellus et suscipit. Curabitur facilisis
leclus vilae eros malesuada elelena. Mauris edel lenus oalo. rhaselus
vestiu um turos ac sem comimodo, al bosuere eros consecuet. Duis neo ex at ante volutpat posuere. Morbi vel nunc tortor. Nulla facilisi. Nulla
accumson uomcoroer ourus nec venenotis.lorem losum color sit amet
consectetur adipiscing elit. Integer imperdiet erat vel leo rutrum lobortis.
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-center">
                <img src="{{ asset('images/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" class="about-img" style="width: 100%; height: 350px;">
            </div>
        </div>
    </div>
</div>
@endsection