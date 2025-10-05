@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Tasty Food')

@section('content')
<div class="container-fluid pt-5 pb-5">
    <p class="text-muted">Selamat datang, <b>{{ Auth::user()->name ?? 'Admin' }}</b> 👋</p>
    <h3 class="mb-2">Dashboard Admin</h3>

    {{-- CARD TOTAL DATA --}}
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6 col-12 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Total Berita</h6>
                    <h3>{{ $totalBerita ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-12 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Total Galeri</h6>
                    <h3>{{ $totalGaleri ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 col-12 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Total Pesan</h6>
                    <h3>{{ $totalPesan ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- LIST BERITA --}}
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-newspaper"></i> Berita Terbaru</div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped table-bordered m-0">
                <thead class="table-dark">
                    <tr><th>No</th><th>Judul</th><th>Gambar</th><th>Status</th><th>Tanggal & Waktu</th></tr>
                </thead>
                <tbody>
                    @forelse($latestBerita as $i => $b)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $b->judul }}</td>
                            <td>
                                @if(!empty($b->gambar) && file_exists(storage_path('app/public/' . $b->gambar)))
                                    <img src="{{ asset('storage/'.$b->gambar) }}" class="img-fluid img-thumbnail" style="max-width:70px;">
                                @else
                                    <small class="text-muted">Tidak ada</small>
                                @endif
                            </td>
                            <td>{{ ucfirst($b->status ?? '-') }}</td>
                            <td>
                                @if($b->created_at != $b->updated_at)
                                    <span class="badge bg-warning text-dark">Diedit</span> {{ $b->updated_at->format('d M Y H:i') }}
                                @else
                                    <span class="badge bg-secondary">Dibuat</span> {{ $b->created_at->format('d M Y H:i') }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- LIST GALERI --}}
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-images"></i> Galeri Terbaru</div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped table-bordered m-0">
                <thead class="table-dark">
                    <tr><th>No</th><th>Gambar</th><th>Status</th><th>Tanggal & Waktu</th></tr>
                </thead>
                <tbody>
                    @forelse($latestGaleri as $i => $g)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if(!empty($g->gambar) && file_exists(storage_path('app/public/' . $g->gambar)))
                                    <img src="{{ asset('storage/'.$g->gambar) }}" class="img-fluid img-thumbnail" style="max-width:70px;">
                                @else
                                    <small class="text-muted">Tidak ada</small>
                                @endif
                            </td>
                            <td>{{ ucfirst($g->status ?? '-') }}</td>
                            <td>
                                @if($g->created_at != $g->updated_at)
                                    <span class="badge bg-warning text-dark">Diedit</span> {{ $g->updated_at->format('d M Y H:i') }}
                                @else
                                    <span class="badge bg-secondary">Dibuat</span> {{ $g->created_at->format('d M Y H:i') }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- LIST PESAN --}}
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-envelope"></i> Pesan Terbaru</div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped table-bordered m-0">
                <thead class="table-dark">
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Tanggal & Waktu</th></tr>
                </thead>
                <tbody>
                    @forelse($latestPesan as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->pesan }}</td>
                            <td>{{ $p->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('login_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil',
        text: '{{ session('login_success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif
@endpush
