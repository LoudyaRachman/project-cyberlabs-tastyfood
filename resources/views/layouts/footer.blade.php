{{-- FOOTER --}}
<style>
/* === GENERAL FOOTER STYLES === */
.footer-section a {
    display: inline-block;
}

.footer-section a:hover { }
.footer-section a:active { }

.footer-section {
    background: #111;
    color: #fff;
    padding: 48px 0 24px 0;
}

.footer-section .container {
    padding-left: 83px !important;
    padding-right: 83px !important;
    max-width: 100% !important;
}

.footer-section .fw-bold {
    font-size: 1.2rem;
    margin-bottom: 12px;
}

.footer-section .text-break {
    color: #ddd;
    font-size: 0.95rem;
    word-wrap: break-word;
}

.footer-section .d-flex {
    gap: 0.75rem;
}

.footer-section .d-flex.align-items-start img {
    margin-bottom: 0;
}

/* === MOBILE RESPONSIVE UP TO 767px === */
@media (max-width: 767px) {
    .footer-section {
        padding: 24px 15px 16px 15px;
        text-align: center;
    }

    .footer-section .container {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .footer-section .row {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
    }

    .footer-section .col-12.col-md-3 {
        width: 100%;
        max-width: 100%;
        margin-bottom: 20px;
    }

    .footer-section .fw-bold {
        font-size: 1rem;
    }

    .footer-section a,
    .footer-section span {
        font-size: 0.85rem;
        word-break: break-word;
    }

    .footer-section img {
        width: 28px;
        height: auto;
    }

    .footer-section .d-flex {
        flex-direction: row !important;
        justify-content: center !important;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .footer-section .d-flex.align-items-start {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center;
    }

    .footer-section .d-flex.align-items-start img {
        margin-bottom: 0;
    }

    .footer-section .text-center.mt-4 {
        font-size: 0.8rem;
        margin-top: 30px;
        color: #bbb;
    }
}

/* === TABLET 768px - 1024px === */
@media (min-width: 768px) and (max-width: 1024px) {
    .footer-section {
        padding: 40px 20px 20px 20px;
        text-align: left;
    }

    .footer-section .container {
        padding-left: 60px !important;
        padding-right: 60px !important;
    }

    .footer-section .fw-bold { font-size: 1.1rem; }
    .footer-section a, .footer-section span { font-size: 0.95rem; }
    .footer-section img { width: 30px; }

    .footer-section .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .footer-section .col-12.col-md-3 {
        flex: 0 0 48%;
        max-width: 48%;
        margin-bottom: 20px;
    }

    .footer-section .d-flex.align-items-start {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
    }
}

/* === LAPTOP 769px - 1280px === */
@media (min-width: 769px) and (max-width: 1280px) {
    .footer-section {
        padding-top: 48px;
        padding-bottom: 24px;
        text-align: left;
    }

    .footer-section .container {
        padding-left: 95px !important;
        padding-right: 95px !important;
    }

    .footer-section .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 20px;
    }

    .footer-section .col-12.col-md-3 {
        flex: 0 0 23%;
        max-width: 23%;
        margin-bottom: 0;
    }

    .footer-section .fw-bold { font-size: 1.15rem; }
    .footer-section a, .footer-section span { font-size: 0.95rem; }
    .footer-section img { width: 32px; height: auto; }

    .footer-section .d-flex {
        gap: 0.75rem;
    }

    .footer-section .d-flex.align-items-start {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
    }
}

/* === DESKTOP >1280px === */
@media (min-width: 1281px) {
    .footer-section {
        padding: 48px 0 24px 0;
    }

    .footer-section .container {
        padding-left: 83px !important;
        padding-right: 83px !important;
    }

    .footer-section .row {
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .footer-section .col-12.col-md-3 {
        flex: 0 0 23%;
        max-width: 23%;
    }

    .footer-section .fw-bold { font-size: 1.15rem; }
    .footer-section a, .footer-section span { font-size: 0.95rem; }
    .footer-section img { width: 32px; height: auto; }
}
</style>

<div class="footer-section">
    <div class="container">
        <div class="row">
            <!-- kolom 1 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="fw-bold mb-3">Tasty Food</div>
                <div class="text-break">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </div>
                <div class="mt-3 d-flex justify-content-start gap-3">
                    <a href="{{ url('https://www.facebook.com/?locale=id_ID') }}">
                        <img src="{{ asset('images/facebook-icon.png') }}" alt="Facebook">
                    </a>
                    <a href="{{ url('https://x.com/') }}">
                        <img src="{{ asset('images/twitter-icon.png') }}" alt="Twitter">
                    </a>
                </div>
            </div>

            <!-- kolom 2 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="fw-bold mb-3">Useful Links</div>
                <a href="{{ url('berita') }}" class="d-block mb-2 text-white text-decoration-none">Blog</a>
                <a href="#" class="d-block mb-2 text-white text-decoration-none">Hewan</a>
                <a href="{{ url('galeri') }}" class="d-block mb-2 text-white text-decoration-none">Galeri</a>
                <a href="#" class="d-block mb-2 text-white text-decoration-none">Testimonial</a>
            </div>

            <!-- kolom 3 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="fw-bold mb-3">Privacy</div>
                <a href="#" class="d-block mb-2 text-white text-decoration-none">Karir</a>
                <a href="{{ url('tentang') }}" class="d-block mb-2 text-white text-decoration-none">Tentang Kami</a>
                <a href="{{ url('kontak') }}" class="d-block mb-2 text-white text-decoration-none">Kontak Kami</a>
                <a href="#" class="d-block mb-2 text-white text-decoration-none">Servis</a>
            </div>

            <!-- kolom 4 -->
            <div class="col-12 col-md-3 mb-4">
                <div class="fw-bold mb-3">Contact Info</div>

                <!-- Email -->
                <div class="d-flex align-items-start mb-2">
                    <img src="{{ asset('images/email-icon.png') }}" alt="Email Icon" class="me-2">
                    <span class="text-break">{{ $kontak->email ?? '-' }}</span>
                </div>

                <!-- Phone -->
                <div class="d-flex align-items-start mb-2">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kontak->telepon ?? '') }}?text=Halo%20Tasty%20Food"
                       target="_blank" style="text-decoration: none; color: inherit;">
                        <img src="{{ asset('images/phone-icon.png') }}" alt="Phone Icon" class="me-2">
                        <span class="text-break">{{ $kontak->telepon ?? '-' }}</span>
                    </a>
                </div>

                <!-- Location -->
                <div class="d-flex align-items-start mb-2">
                    <img src="{{ asset('images/location-icon.png') }}" alt="Location Icon" class="me-2">
                    <span class="text-break">{{ $kontak->alamat ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- copyright -->
        <div class="text-center mt-4" style="font-size: 0.9rem; color: #bbb;">
            Copyright &copy;2023 All rights reserved
        </div>
    </div>
</div>
