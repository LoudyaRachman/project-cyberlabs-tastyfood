<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use App\Mail\PesanBaruMail;
use Illuminate\Support\Facades\Mail;

class PesanController extends Controller
{
    /**
     * Simpan pesan dari form kontak (frontend)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'nama'    => 'required|string|max:255',
            'email'   => 'required|email',
            'pesan'   => 'required|string',
        ]);

        // Simpan ke database
        $pesan = Pesan::create([
            'subject' => $validated['subject'],
            'nama'    => $validated['nama'],
            'email'   => $validated['email'],
            'pesan'   => $validated['pesan'],
            'status'  => 'unread', // default unread
        ]);

        // Kirim email ke admin
        if (env('ADMIN_EMAIL')) {
            Mail::to(env('ADMIN_EMAIL'))->send(new PesanBaruMail($validated));
        }

        return redirect()->back()->with('success', 'Pesan berhasil dikirim dan email sudah masuk ke admin!');
    }

    /**
     * Halaman admin - daftar pesan
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter');

        $pesans = Pesan::when($filter === 'unread', fn($q) => $q->where('status', 'unread'))
            ->when($filter === 'read', fn($q) => $q->where('status', 'read'))
            ->latest()
            ->paginate(10);

        return view('admin.pesan.index', compact('pesans', 'filter'));
    }

    /**
     * Detail pesan
     */
    public function show($id)
    {
        $pesan = Pesan::findOrFail($id);

        // Jika masih unread → ubah jadi read
        if ($pesan->status === 'unread') {
            $pesan->update(['status' => 'read']);
        }

        return view('admin.pesan.show', compact('pesan'));
    }

    /**
     * Soft delete → masuk ke Sampah
     */
    public function destroy($id)
    {
        $pesan = Pesan::findOrFail($id);
        $pesan->delete();

        return redirect()->route('admin.pesan.index')
            ->with('success', 'Pesan berhasil dipindahkan ke Sampah!');
    }

    // ==========================
    // FITUR SAMPAH
    // ==========================

    /**
     * Halaman sampah
     */
    public function trash()
    {
        $pesans = Pesan::onlyTrashed()->latest()->paginate(10);
        return view('admin.pesan.trash', compact('pesans'));
    }

    /**
     * Restore 1 pesan
     */
    public function restore($id)
    {
        Pesan::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('admin.pesan.trash')
            ->with('success', 'Pesan berhasil direstore!');
    }

    /**
     * Restore semua pesan
     */
    public function restoreAll()
    {
        Pesan::onlyTrashed()->restore();

        return redirect()->route('admin.pesan.trash')
            ->with('success', 'Semua pesan berhasil direstore!');
    }

    /**
     * Hapus permanen 1 pesan
     */
    public function forceDelete($id)
    {
        Pesan::onlyTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('admin.pesan.trash')
            ->with('success', 'Pesan berhasil dihapus permanen!');
    }

    /**
     * Hapus permanen semua pesan
     */
    public function forceDeleteAll()
    {
        Pesan::onlyTrashed()->forceDelete();

        return redirect()->route('admin.pesan.trash')
            ->with('success', 'Semua pesan berhasil dihapus permanen!');
    }
}
