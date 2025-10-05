@extends('admin.layouts.app')

@section('title', 'Detail Pesan - Tasty Food')

@section('content')
<div class="container-fluid pt-5 pb-5 d-flex justify-content-center">
    <div class="card shadow-sm border-0 w-100" style="max-width: 700px;">
        <div class="card-body bg-dark text-white rounded">

            <h3 class="text-warning fw-bold text-center mb-4">
                <i class="fas fa-envelope me-2"></i> Detail Pesan
            </h3>

            <div class="mb-3">
                <p><strong>Subject:</strong> {{ $pesan->subject }}</p>
                <p><strong>Nama:</strong> {{ $pesan->nama }}</p>
                <p><strong>Email:</strong> {{ $pesan->email }}</p>
                <p><strong>Pesan:</strong> {{ $pesan->pesan }}</p>
                <p><strong>Dikirim:</strong> {{ $pesan->created_at->format('d M Y H:i') }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                <a href="{{ route('admin.pesan.index') }}" class="btn btn-secondary fw-bold flex-fill" style="min-width:150px;">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Responsive CSS disamakan dengan halaman CRUD lainnya --}}
<style>
/* === MOBILE 320-767px === */
@media (max-width: 767px) {
    .card h3 { font-size: 16px; }
    p { font-size: 12px; }
    .btn { font-size: 12px; padding: 4px 6px; }
}

/* === TABLET 768px-1024px === */
@media (min-width: 768px) and (max-width: 1024px) {
    .card h3 { font-size: 18px; }
    p { font-size: 13px; }
    .btn { font-size: 13px; padding: 5px 8px; }
}

/* === LAPTOP 1025px+ === */
@media (min-width: 1025px) {
    .card h3 { font-size: 20px; }
    p { font-size: 14px; }
    .btn { font-size: 14px; padding: 6px 12px; }
}
</style>
@endsection
