@extends('admin.layouts.app')

@section('title', 'Kelola Berita - Tasty Food')

@section('content')
<div class="container-fluid pt-5 pb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h3 class="mb-0"><i class="fas fa-newspaper me-2"></i> Kelola Berita </h3>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.berita.create') }}" class="btn btn-warning fw-bold"><i class="fas fa-plus"></i> Tambah Berita</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary fw-bold"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><i class="fas fa-list"></i> Daftar Berita</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered m-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th style="max-width:150px;">Judul</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($beritas as $index => $berita)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-truncate" style="max-width:150px;" title="{{ $berita->judul }}">{{ $berita->judul }}</td>
                                <td>
                                    @if($berita->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($berita->gambar))
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($berita->gambar) }}" class="img-fluid img-thumbnail rounded" style="max-width:70px;">
                                    @else
                                        <small class="text-muted">Tidak ada</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-sm btn-outline-warning mb-1">Edit</a>

                                        <!-- Form Hapus dengan SweetAlert2 -->
                                        <form action="{{ route('admin.berita.destroy', $berita->id) }}" method="POST" class="d-inline mb-1 form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data berita</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Berita ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if(result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endsection
