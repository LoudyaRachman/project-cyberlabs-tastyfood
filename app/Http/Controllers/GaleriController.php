<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    // ===========================
    // FRONTEND
    // ===========================
    public function indexFrontend()
    {
        // Grid galeri hanya "published" dengan pagination
        $galeris = Galeri::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest()
            ->paginate(12);

        // Carousel khusus "carousel"
        $carousel = Galeri::where('status', 'carousel')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest()
            ->take(5)
            ->get();

        return view('pages.galeri', [
            'galeris' => $galeris,
            'carousel' => $carousel
        ]);
    }

    // ===========================
    // BACKEND (ADMIN)
    // ===========================
    public function index()
    {
        $galeris = Galeri::latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|max:4096',
            'status' => 'required|in:draft,published,carousel',
        ]);

        $data = [
            'status' => $request->status,
            'slug' => Str::slug($request->status . '-' . time()),
            'published_at' => in_array($request->status, ['published', 'carousel']) ? now() : null,
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        }

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Gambar galeri berhasil ditambahkan');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar' => 'nullable|image|max:4096',
            'status' => 'required|in:draft,published,carousel',
        ]);

        $galeri = Galeri::findOrFail($id);

        $data = [
            'status' => $request->status,
            'published_at' => in_array($request->status, ['published', 'carousel'])
                ? ($galeri->published_at ?? now())
                : null,
        ];

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
                Storage::disk('public')->delete($galeri->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Gambar galeri berhasil diupdate');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->delete(); // soft delete

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Gambar galeri berhasil dipindahkan ke sampah');
    }

    // ===========================
    // KELOLA SAMPAH (SOFT DELETE)
    // ===========================
    public function trash()
    {
        $galeris = Galeri::onlyTrashed()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.galeri.trash', compact('galeris'));
    }

    public function restore($id)
    {
        $galeri = Galeri::onlyTrashed()->findOrFail($id);
        $galeri->restore();

        return redirect()->route('admin.galeri.trash')
            ->with('success', 'Galeri berhasil dipulihkan');
    }

    public function forceDelete($id)
    {
        $galeri = Galeri::onlyTrashed()->findOrFail($id);

        if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
            Storage::disk('public')->delete($galeri->gambar);
        }

        $galeri->forceDelete();

        return redirect()->route('admin.galeri.trash')
            ->with('success', 'Galeri berhasil dihapus permanen');
    }

    // ===========================
    // RESTORE & FORCE DELETE ALL
    // ===========================
    public function restoreAll()
    {
        Galeri::onlyTrashed()->restore();

        return redirect()->route('admin.galeri.trash')
            ->with('success', 'Semua galeri berhasil dipulihkan');
    }

    public function forceDeleteAll()
    {
        $galeris = Galeri::onlyTrashed()->get();

        foreach ($galeris as $galeri) {
            if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
                Storage::disk('public')->delete($galeri->gambar);
            }
            $galeri->forceDelete();
        }

        return redirect()->route('admin.galeri.trash')
            ->with('success', 'Semua galeri berhasil dihapus permanen');
    }
}
