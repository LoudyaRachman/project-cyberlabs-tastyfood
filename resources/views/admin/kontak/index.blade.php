@extends('admin.layouts.app')

@section('title', 'Kelola Kontak - Tasty Food')

@section('content')
<div class="container-fluid mt-5 d-flex justify-content-center">
    <div class="card responsive-card">
        <div class="card-header">
            <i class="fas fa-address-book me-2"></i> Kelola Kontak
        </div>
        <div class="card-body">

            {{-- Alert sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('admin.kontak.update') }}" method="POST">
                @csrf

                <div class="mb-3">
    <label class="form-label fw-semibold">Email</label>
    <input 
        type="email" 
        name="email" 
        value="{{ $kontak->email ?? '' }}" 
        class="form-control form-control-responsive" 
        placeholder="Masukkan email"
        required
    >
    <div class="form-text text-muted">Wajib berisi email yang valid, contoh: nama@email.com</div>
</div>


                <div class="mb-3">
    <label class="form-label fw-semibold">Telepon</label>
    <input 
        type="text" 
        name="telepon" 
        value="{{ $kontak->telepon ?? '' }}" 
        class="form-control form-control-responsive" 
        placeholder="Masukkan nomor telepon"
        oninput="this.value = this.value.replace(/[^0-9+\s]/g, '')"
        required
    >
    <div class="form-text text-muted">Hanya angka, spasi, dan tanda + yang diperbolehkan.</div>
</div>



                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat</label>
                    <input type="text" name="alamat" value="{{ $kontak->alamat ?? '' }}" 
                           class="form-control form-control-responsive" placeholder="Masukkan alamat">
                </div>

                {{-- MAPS --}}
                @if(!empty($kontak->alamat))
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Lokasi Peta</label>
                        <div class="map-responsive">
                            <iframe 
                                src="https://www.google.com/maps?q={{ urlencode($kontak->alamat) }}&output=embed" 
                                style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                @endif

                {{-- Tombol Simpan & Kembali --}}
                <div class="d-flex flex-column flex-md-row justify-content-center gap-2 mt-3 btn-container">
                    <button type="submit" class="btn btn-warning fw-bold btn-responsive">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary fw-bold btn-responsive">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<style>
/* === CARD & FORM === */
.responsive-card { max-width: 700px; width: 100%; }
.form-control-responsive { width: 100%; }
.btn-responsive { min-width: 150px; }

/* === MAPS === */
.map-responsive { position: relative; width: 100%; padding-bottom: 56.25%; height: 0; }
.map-responsive iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border:0; }
</style>
@endsection
