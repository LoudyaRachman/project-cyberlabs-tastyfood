@extends('layouts.app')

@section('title', 'Tasty Food - Kontak')

@section('content')
<style>
/* === HERO === */
.contact-hero {
    background: url('{{ asset('images/Group 70.png') }}') center/cover no-repeat;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding-left: 83px;
    position: relative;
}
.contact-title {
    font-size: 4rem;
    font-weight: 1000;
    color: #fff;
    text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    margin: 0;
    position: relative;
    z-index: 2;
    margin-top: 40px;
}

/* === FORM SECTION === */
.contact-section {
    background-color: #fff;
    padding: 80px 0;
}

.contact-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.section-title {
    font-size: 1.8rem;
    font-weight: 800;
    color: #111;
    margin-bottom: 30px;
    text-align: left;
}
.form-control {
    border-radius: 12px;
    padding: 16px;
    font-size: 1rem;
    border: 1px solid #000000ff;
}
.btn-kirim {
    background: #111;
    color: #fff;
    padding: 12px 30px;
    font-weight: 600;
    border-radius: 8px;
    border: none;
    text-transform: uppercase;
    font-size: 1rem;
    width: 100%;
    margin-top: 20px;
    transition: all 0.3s ease;
}
.btn-kirim:hover {
    background: #333;
    transform: translateY(-2px);
}
.form-left, .form-right {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.form-right textarea {
    flex-grow: 1;
    min-height: 225px;
}

/* === CONTACT INFO === */
.contact-info {
    text-align: center;
    padding: 40px 0;
    background-color: #fff;
    margin-top: 80px;
}
.contact-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto 15px;
    display: block;
}
.contact-info h5 {
    font-weight: 800;
    margin-top: 1rem;
    font-size: 1.25rem;
    color: #111;
}
.contact-info p { color: #555; }

/* === MAP === */
.map-section {
    background-color: #f5f5f5;
    padding: 60px 0;
}

.map-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.map-container {
    width: 100%;
    height: 500px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

/* === LAPTOP 769-1280px === */
@media (min-width:769px) and (max-width:1280px){
    .contact-hero { padding-left: 95px; padding-right: 95px; }
    .contact-title { font-size: 3rem; text-align: left; }
    
    .contact-section .container,
    .map-section .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }
    
    .form-left, .form-right { flex-direction: column; gap: 20px; }
    .form-right textarea { min-height: 225px; }
    
    .contact-info .row {
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between;
        text-align: center;
    }
    .contact-info .col-md-4 {
        flex: 0 0 32%;
        max-width: 32%;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .map-container { height: 500px; }
}

/* === TABLET ≤768px === */
@media (max-width:768px){
    .contact-section .container,
    .map-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }
    
    .contact-hero {
        padding-left: 87px;
        padding-right: 20px;
        padding-top: 30px;
        justify-content: center;
    }
    .contact-title { font-size: 2.5rem; text-align: left; width: 100%; margin-bottom: 1rem; }
    
    .form-left, .form-right { margin-bottom: 20px; }
    .form-right textarea { min-height: 180px; }
    .btn-kirim { font-size: 0.95rem; }
    
    .contact-info .row {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
    }
    .contact-info .col-md-4 { max-width: 300px; }
    .map-container { border-radius: 12px; }
}

/* 431-767px*/
@media (min-width:431px) and (max-width:767px){
    .contact-section .container,
    .map-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }
    
    .contact-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }
    .contact-title { font-size: 2rem; text-align: center; width: 100%; }
    
    .contact-section { padding: 40px 0; }
    .section-title { font-size: 1.4rem; text-align: center; }
    .form-left, .form-right { margin-bottom: 15px; }
    .form-control { padding: 12px; font-size: 0.95rem; }
    .btn-kirim { font-size: 0.9rem; padding: 10px 20px; }
    
    .contact-info { padding: 30px 0; margin-top: 50px; }
    .contact-info .row { flex-direction: column; align-items: center; gap: 25px; }
    .contact-info .col-md-4 { max-width: 280px; }
    .contact-icon { width: 50px; height: 50px; }
    .contact-info h5 { font-size: 1.1rem; }
    .contact-info p { font-size: 0.95rem; }
    .map-container { height: 300px; border-radius: 10px; }
}

/* === MOBILE ≤430px === */
@media (min-width:320px) and (max-width:430px){
    .contact-section .container,
    .map-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }
    
    .contact-hero {
        padding-left: 15px;
        padding-right: 15px;
        padding-top: 20px;
        text-align: center;
    }
    .contact-title { font-size: 2rem; text-align: center; width: 100%; }
    
    .contact-section { padding: 40px 0; }
    .section-title { font-size: 1.4rem; text-align: center; }
    .form-left, .form-right { margin-bottom: 15px; }
    .form-control { padding: 12px; font-size: 0.95rem; }
    .btn-kirim { font-size: 0.9rem; padding: 10px 20px; }
    
    .contact-info { padding: 30px 0; margin-top: 50px; }
    .contact-info .row { flex-direction: column; align-items: center; gap: 25px; }
    .contact-info .col-md-4 { max-width: 280px; }
    .contact-icon { width: 50px; height: 50px; }
    .contact-info h5 { font-size: 1.1rem; }
    .contact-info p { font-size: 0.95rem; }
    .map-container { height: 300px; border-radius: 10px; }
}
</style>

{{-- HERO --}}
<div class="contact-hero">
    <div class="contact-title">KONTAK KAMI</div>
</div>

{{-- FORM SECTION --}}
<div class="contact-section">
    <div class="container">
        <h4 class="section-title">KONTAK KAMI</h4>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('pesan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 form-left">
                    <input 
    type="text" 
    class="form-control" 
    name="subject" 
    placeholder="Subject"
    required 
    autocomplete="off"
    pattern="[A-Za-z0-9\s]+"
    title="Hanya huruf, angka, dan spasi yang diperbolehkan">


<input type="text" class="form-control" name="nama" placeholder="Nama"
       required autocomplete="name"
       pattern="[A-Za-z\s]+"
       title="Hanya huruf dan spasi yang diperbolehkan">


<input 
    type="email" 
    class="form-control" 
    name="email" 
    placeholder="Email"
    required 
    autocomplete="email"
    pattern="^[^\s@]+@[^\s@]+\.[^\s@]+$"
    title="Masukkan email valid, contoh: nama@email.com">

                </div>
                <div class="col-md-6 form-right">
                    <textarea class="form-control" name="pesan" placeholder="Pesan"
                        required autocomplete="off"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn-kirim">KIRIM</button>
                </div>
            </div>
        </form>

        {{-- CONTACT INFO --}}
        <div class="contact-info">
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('images/email-icon.png') }}" class="contact-icon" alt="Email Icon">
                    <h5>EMAIL</h5>
                    <p>{{ $kontak->email ?? '-' }}</p>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kontak->telepon ?? '') }}?text=Halo%20Tasty%20Food"
                        target="_blank" style="text-decoration: none; color: inherit;">
                        <img src="{{ asset('images/phone-icon.png') }}" class="contact-icon" alt="Phone Icon">
                        <h5>PHONE</h5>
                        <p>{{ $kontak->telepon ?? '-' }}</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <img src="{{ asset('images/location-icon.png') }}" class="contact-icon" alt="Location Icon">
                    <h5>LOCATION</h5>
                    <p>{{ $kontak->alamat ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MAP SECTION --}}
<div class="map-section">
    <div class="container">
        <div class="map-container">
            @if(!empty($kontak->alamat))
                <iframe
                    src="https://www.google.com/maps?q={{ urlencode($kontak->alamat) }}&output=embed"
                    width="100%" height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            @endif
        </div>
    </div>
</div>
@endsection