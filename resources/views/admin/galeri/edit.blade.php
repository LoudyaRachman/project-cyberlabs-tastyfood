@extends('admin.layouts.app')

@section('title', 'Edit Galeri - Tasty Food')

@section('content')
<div class="container-fluid pt-5 pb-5 d-flex justify-content-center">
    <div class="card shadow-sm border-0 w-100" style="max-width: 800px;">
        <div class="card-body bg-dark text-white rounded">

            <h3 class="text-info fw-bold text-center mb-4">
                <i class="fas fa-edit me-2"></i> Edit Gambar Galeri
            </h3>

            {{-- Tampilkan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Ada masalah:</strong>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Gambar Saat Ini --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini:</label><br>
                    @if(!empty($galeri->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($galeri->gambar))
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($galeri->gambar) }}" target="_blank">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($galeri->gambar) }}" 
                                 class="img-thumbnail rounded mt-2" style="max-width:100%; width:240px;">
                        </a>
                    @elseif(!empty($galeri->gambar))
                        <a href="{{ asset('storage/' . $galeri->gambar) }}" target="_blank">
                            <img src="{{ asset('storage/' . $galeri->gambar) }}" 
                                 class="img-thumbnail rounded mt-2" style="max-width:100%; width:240px;">
                        </a>
                    @else
                        <div class="text-muted mt-2">Tidak ada gambar</div>
                    @endif
                </div>

                {{-- Ganti Gambar --}}
                <div class="mb-3">
                    <label for="gambar" class="form-label fw-semibold">Ganti Gambar (Opsional):</label>
                    <input id="gambar" type="file" name="gambar" accept="image/*" 
                           class="form-control bg-secondary text-white border-0">
                </div>

                {{-- Status --}}
                <div class="mb-3">
                    <label for="status" class="form-label fw-semibold">Status:</label>
                    <select id="status" name="status" class="form-select bg-secondary text-white border-0" required>
                        <option value="draft" {{ old('status', $galeri->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $galeri->status) == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="carousel" {{ old('status', $galeri->status) == 'carousel' ? 'selected' : '' }}>Carousel</option>
                    </select>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                    <button type="submit" class="btn btn-info fw-bold flex-fill" style="min-width:150px;">
                        <i class="fas fa-save me-1"></i> Update
                    </button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary fw-bold flex-fill" style="min-width:150px;">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Responsive CSS disamakan dengan halaman lain --}}
<style>
/* === MOBILE 320-767px === */
@media (max-width: 767px) {
    .card h3 { font-size: 16px; }
    .form-label { font-size: 12px; }
    .form-control, .form-select { font-size: 12px; padding: 4px 6px; }
    .btn { font-size: 12px; padding: 4px 6px; }
}

/* === TABLET 768px-1024px === */
@media (min-width: 768px) and (max-width: 1024px) {
    .card h3 { font-size: 18px; }
    .form-label { font-size: 13px; }
    .form-control, .form-select { font-size: 13px; padding: 5px 8px; }
    .btn { font-size: 13px; padding: 5px 8px; }
}

/* === LAPTOP 1025px+ === */
@media (min-width: 1025px) {
    .card h3 { font-size: 20px; }
    .form-label { font-size: 14px; }
    .form-control, .form-select { font-size: 14px; padding: 6px 12px; }
    .btn { font-size: 14px; padding: 6px 12px; }
}
</style>
@endsection
