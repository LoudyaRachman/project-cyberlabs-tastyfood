<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    // ===========================
    // FRONTEND
    // ===========================

    // Halaman daftar berita publik
    public function indexFrontend()
{
    $baseQuery = Berita::query();

    if (Schema::hasColumn('beritas', 'status') && Schema::hasColumn('beritas', 'published_at')) {
        $baseQuery = $baseQuery->whereIn('status', ['published','highlight'])
                               ->whereNotNull('published_at')
                               ->where('published_at', '<=', now());
    }

    // Ambil berita highlight (jika ada)
    $highlight = (clone $baseQuery)->where('status', 'highlight')->latest()->first();

    // Ambil berita lainnya (pakai pagination, bukan take/get)
    $beritaLainnya = (clone $baseQuery)
        ->where('status', 'published')
        ->latest()
        ->when($highlight, fn($q) => $q->where('id', '!=', $highlight->id))
        ->paginate(8); // ✅ otomatis 8 per halaman

    return view('pages.berita', compact('highlight', 'beritaLainnya'));
}


    // Detail berita publik
    public function detail($id)
    {
        $berita = Berita::findOrFail($id);

        if (Schema::hasColumn('beritas', 'status') && Schema::hasColumn('beritas', 'published_at')) {
            if (!(
                in_array($berita->status, ['published','highlight']) &&
                $berita->published_at &&
                $berita->published_at <= now()
            )) {
                abort(404);
            }
        }

        return view('pages.berita_detail', compact('berita'));
    }

    // ===========================
    // BACKEND (ADMIN)
    // ===========================

    public function index()
    {
        $beritas = Berita::latest()->get();
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|image|max:2048',
            'status'  => 'required|in:draft,published,highlight',
        ]);

        $data = $request->only(['judul', 'isi', 'status']);
        $data['slug'] = Str::slug($data['judul']) . '-' . time();
        $data['published_at'] = in_array($data['status'], ['published','highlight']) ? now() : null;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|image|max:2048',
            'status'  => 'required|in:draft,published,highlight',
        ]);

        $berita = Berita::findOrFail($id);
        $data = $request->only(['judul', 'isi', 'status']);

        // Update slug jika judul berubah
        if ($berita->judul !== $data['judul']) {
            $data['slug'] = Str::slug($data['judul']) . '-' . time();
        }

        // Published / Draft / Highlight handling
        if (in_array($data['status'], ['published','highlight']) && !$berita->published_at) {
            $data['published_at'] = now();
        } elseif ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        // Ganti gambar
        if ($request->hasFile('gambar')) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil diupdate');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete(); // soft delete

        return redirect()->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus (masuk ke sampah)');
    }

    // ===========================
    // KELOLA SAMPAH (SOFT DELETE)
    // ===========================

    public function trash()
    {
        $beritas = Berita::onlyTrashed()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.berita.trash', compact('beritas'));
    }

    public function restore($id)
    {
        $berita = Berita::onlyTrashed()->findOrFail($id);
        $berita->restore();

        return redirect()->route('admin.berita.trash')
            ->with('success', 'Berita berhasil dipulihkan');
    }

    public function forceDelete($id)
    {
        $berita = Berita::onlyTrashed()->findOrFail($id);

        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->forceDelete();

        return redirect()->route('admin.berita.trash')
            ->with('success', 'Berita berhasil dihapus permanen');
    }

    // ===========================
    // RESTORE & FORCE DELETE ALL
    // ===========================

    public function restoreAll()
    {
        Berita::onlyTrashed()->restore();

        return redirect()->route('admin.berita.trash')
            ->with('success', 'Semua berita berhasil dipulihkan');
    }

    public function forceDeleteAll()
    {
        $beritas = Berita::onlyTrashed()->get();

        foreach ($beritas as $berita) {
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $berita->forceDelete();
        }

        return redirect()->route('admin.berita.trash')
            ->with('success', 'Semua berita berhasil dihapus permanen');
    }
}
