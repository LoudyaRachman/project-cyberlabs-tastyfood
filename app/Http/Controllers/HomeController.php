<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Galeri;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil 5 berita terbaru
    $beritaLainnya = Berita::latest()->take(5)->get();

        // Ambil 6 gambar galeri terbaru untuk tampil di Home
        $galeris = Galeri::latest()->take(6)->get();

        // Kirim data ke view home.blade.php
        return view('pages.home', compact('beritaLainnya', 'galeris'));

    }
}
