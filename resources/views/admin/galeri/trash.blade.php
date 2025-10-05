@extends('admin.layouts.app')

@section('title', 'Sampah Galeri')

@section('content')
<div class="container-fluid pt-5 pb-5">
    <h1 class="mb-4">Sampah Galeri</h1>

    @if($galeris->count() > 0)
    <!-- Tombol Aksi Massal -->
    <div class="mb-3 d-flex gap-2">
        {{-- Restore Semua --}}
        <form action="{{ route('admin.galeri.restoreAll') }}" method="POST" id="form-restore-semua">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">
                <i class="fas fa-undo"></i> Pulihkan Semua
            </button>
        </form>

        {{-- Hapus Semua --}}
        <form action="{{ route('admin.galeri.forceDeleteAll') }}" method="POST" id="form-hapus-semua">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fas fa-trash"></i> Hapus Semua
    </button>
</form>

    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($galeris as $galeri)
                <tr>
                    <td>
                        @if($galeri->gambar && Storage::disk('public')->exists($galeri->gambar))
                            <img src="{{ Storage::url($galeri->gambar) }}" width="80" class="img-thumbnail">
                        @else
                            <small class="text-muted">Tidak ada</small>
                        @endif
                    </td>
                    <td>
                        <!-- Restore -->
                        <form action="{{ route('admin.galeri.restore', $galeri->id) }}" method="POST" class="d-inline form-restore">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-undo"></i> Pulihkan
                            </button>
                        </form>

                        <!-- Hapus Permanen -->
                        <form action="{{ route('admin.galeri.forceDelete', $galeri->id) }}" method="POST" class="d-inline form-force-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger mb-1">
                                <i class="fas fa-trash-alt"></i> Hapus Permanen
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3 d-flex justify-content-center">
        {{ $galeris->links() }}
    </div>

    @else
    <p class="text-muted">Tidak ada data sampah.</p>
    @endif
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const showConfirmation = (form, title, text, confirmButton) => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmButton,
                cancelButtonText: 'Batal'
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    };

    // Single actions
    document.querySelectorAll('.form-restore').forEach(form => showConfirmation(form, 'Pulihkan?', 'Item akan dikembalikan!', 'Ya, Pulihkan!'));
    document.querySelectorAll('.form-force-delete').forEach(form => showConfirmation(form, 'Hapus Permanen?', 'Item ini akan dihapus selamanya!', 'Ya, Hapus!'));

    // Mass actions
    const restoreAllForm = document.getElementById('form-restore-semua');
    if (restoreAllForm) showConfirmation(restoreAllForm, 'Pulihkan Semua?', 'Semua item di sampah akan dipulihkan!', 'Ya, Pulihkan Semua!');

    const hapusSemuaForm = document.getElementById('form-hapus-semua');
    if (hapusSemuaForm) showConfirmation(hapusSemuaForm, 'Hapus Semua?', 'Semua item di sampah akan dihapus permanen!', 'Ya, Hapus Semua!');
});
</script>

{{-- Responsive CSS --}}
<style>
.table-responsive { overflow-x: auto; }
.text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

@media (max-width: 767px) {
    h1 { font-size: 20px; }
    .btn { font-size: 12px; padding: 4px 6px; }
    .table th, .table td { font-size: 12px; }
}
@media (min-width: 768px) and (max-width: 1024px) {
    h1 { font-size: 24px; }
    .btn { font-size: 13px; padding: 5px 8px; }
    .table th, .table td { font-size: 13px; }
}
@media (min-width: 1025px) {
    h1 { font-size: 28px; }
    .btn { font-size: 14px; padding: 6px 12px; }
    .table th, .table td { font-size: 14px; }
}
</style>
@endsection
