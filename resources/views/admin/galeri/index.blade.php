@extends('admin.layouts.app')

@section('title', 'Kelola Galeri - Tasty Food')

@section('content')
<div class="container-fluid pt-5 pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h3 class="mb-0"><i class="fas fa-images me-2"></i> Kelola Galeri </h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-warning fw-bold">
                <i class="fas fa-plus"></i> Tambah Gambar
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary fw-bold">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <i class="fas fa-list"></i> Daftar Galeri
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped table-bordered m-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galeris as $index => $galeri)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if(!empty($galeri->gambar) && \Illuminate\Support\Facades\Storage::disk('public')->exists($galeri->gambar))
                                    <img src="{{ \Illuminate\Support\Facades\Storage::url($galeri->gambar) }}" 
                                         class="img-thumbnail rounded img-clickable" 
                                         style="max-width:120px; cursor:pointer;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#modalGambar" 
                                         data-src="{{ \Illuminate\Support\Facades\Storage::url($galeri->gambar) }}">
                                @else
                                    <small class="text-muted">Tidak ada</small>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" 
                                   class="btn btn-sm btn-outline-warning me-2 mb-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" 
                                      method="POST" class="d-inline form-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger mb-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                <i class="fas fa-info-circle me-1"></i> Belum ada data galeri
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Lightbox --}}
<div class="modal fade" id="modalGambar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 bg-transparent">
      <div class="modal-body p-0 text-center">
        <img src="" id="modalGambarSrc" class="img-fluid rounded shadow">
      </div>
      <div class="modal-footer justify-content-center border-0">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

{{-- SweetAlert2 & Modal Script --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert2 Hapus
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Gambar ini akan dipindahkan ke sampah!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Modal gambar
    const modalImg = document.getElementById('modalGambarSrc');
    document.querySelectorAll('.img-clickable').forEach(img => {
        img.addEventListener('click', function() {
            modalImg.src = this.dataset.src;
        });
    });
});
</script>
@endsection
