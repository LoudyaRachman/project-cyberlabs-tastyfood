<?php

namespace App\Http\Controllers;

use App\Models\Kontak;
use App\Models\Pesan;

use App\Models\PesanKontak;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    // FRONTEND KONTAK
    public function index()
    {
        $kontak = Kontak::first();
        return view('pages.kontak', compact('kontak'));
    }

    public function kirimPesan(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'nama' => 'required',
            'email' => 'required|email',
            'pesan' => 'required',
        ]);

        Pesan::create($request->all());

        return back()->with('success', 'Pesan berhasil dikirim');
    }

    // ADMIN KONTAK INFO
    public function adminIndex()
    {
        $kontak = Kontak::first();
        return view('admin.kontak.index', compact('kontak'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'telepon' => 'required',
            'alamat' => 'required',
        ]);

        $kontak = Kontak::first();
        if ($kontak) {
            $kontak->update($request->all());
        } else {
            Kontak::create($request->all());
        }

        return back()->with('success', 'Kontak berhasil diperbarui');
    }

    // ADMIN PESAN
    public function pesanIndex()
    {
        $pesans = Pesan::latest()->get();
        return view('admin.kontak.pesan', compact('pesans'));
    }

    public function pesanDestroy($id)
    {
        Pesan::findOrFail($id)->delete();
        return back()->with('success','Pesan berhasil dihapus');
    }
}
