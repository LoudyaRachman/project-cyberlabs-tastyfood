<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pesan; 

class AdminDashboardController extends Controller
{
    public function redirectToDashboard()
    {
        return redirect()->route('admin.dashboard');
    }

    public function index()
    {
        // Total normal
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalPesan = Pesan::count(); 

        // Total sampah (misal yang soft deleted)
        $trashBerita = Berita::onlyTrashed()->count();
        $trashGaleri = Galeri::onlyTrashed()->count();
        $trashPesan = Pesan::onlyTrashed()->count();

        // Data Terbaru
        $latestBerita = Berita::latest()->take(5)->get();
        $latestGaleri = Galeri::latest()->take(5)->get();
        $latestPesan = Pesan::latest()->take(5)->get(); 

        return view('admin.dashboard', compact(
            'totalBerita',
            'totalGaleri',
            'totalPesan',
            'latestBerita',
            'latestGaleri',
            'latestPesan',
            'trashBerita',
            'trashGaleri',
            'trashPesan'
        ));
    }
}
