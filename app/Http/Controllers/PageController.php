<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;
use App\Models\Pesan;


class PageController extends Controller
{
    public function home() 
    {
        return view('pages.home');
    }

    public function tentang() 
    {
        return view('pages.tentang');
    }

    public function berita() 
    {
        return view('pages.berita');
    }

    public function galeri() 
    {
        return view('pages.galeri');
    }

    public function kontak()
    {
        $kontak = Kontak::first(); // ambil data pertama
        return view('pages.kontak', compact('kontak'));
    }

    public function storePesan(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'message' => 'required|string',
    ]);

    Pesan::create($request->all());

    return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
}

    public function dashboard()
    {
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalPesan  = Pesan::count();

        $latestBerita = Berita::latest()->take(5)->get();
        $latestGaleri = Galeri::latest()->take(5)->get();
        $latestPesan  = Pesan::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBerita',
            'totalGaleri',
            'totalPesan',
            'latestBerita',
            'latestGaleri',
            'latestPesan'
        ));
    }

}
