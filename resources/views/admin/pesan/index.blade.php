@extends('admin.layouts.app')

@section('title', 'Pesan Masuk - Tasty Food')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@section('content')
<div class="container-fluid pt-5 pb-5 d-flex justify-content-center">
    <div class="w-100 responsive-wrapper">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h3 class="mb-0"><i class="fas fa-envelope-open-text me-2"></i> Pesan Masuk</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary fw-bold btn-responsive">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        {{-- Alert sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Card Tabel Pesan --}}
        <div class="card shadow-sm">
            <div class="card-header fw-bold">
                <i class="fas fa-list"></i> Daftar Pesan
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-bordered m-0 align-middle table-responsive-custom">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Subject</th>
                            <th>Dikirim</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesans as $index => $pesan)
                            {{-- Jika status sudah dibaca (read) maka baris abu, kalau unread normal --}}
                            <tr class="{{ $pesan->status === 'unread' ? '' : 'table-secondary' }}">
                                <td>{{ $index + 1 + ($pesans->currentPage()-1) * $pesans->perPage() }}</td>
                                <td>{{ $pesan->nama }}</td>
                                <td class="text-truncate {{ $pesan->status === 'unread' ? 'fw-bold' : '' }}" 
                                    style="max-width:250px;" 
                                    title="{{ $pesan->subject }}">
                                    {{ $pesan->subject }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $pesan->created_at->format('d M Y H:i') }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.pesan.show', $pesan->id) }}" 
                                       class="btn btn-sm btn-outline-info me-1 mb-1 btn-responsive">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.pesan.destroy', $pesan->id) }}" 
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
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle me-1"></i> Belum ada pesan masuk
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3 d-flex justify-content-center">
            {{ $pesans->links() }}
        </div>
    </div>
</div>

{{-- Script SweetAlert Hapus --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Hapus Pesan?',
                text: "Pesan ini akan dipindahkan ke sampah!",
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
});
</script>

{{-- CSS tambahan --}}
<style>
/* WRAPPER */
.responsive-wrapper { max-width: 900px; width: 100%; margin: 0 auto; }

/* BUTTON */
.btn-responsive { min-width: 120px; }

/* TABEL */
.table-responsive-custom { overflow-x: auto; }

/* Truncate text */
.text-truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
@endsection
