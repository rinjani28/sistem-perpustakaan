<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $title = 'Dashboard Perpustakaan';
        $slug = 'dashboard';
        $totalBuku = Buku::count();
        $totalKategori = Kategori::count();
        $tahunTerbaru = Buku::max('tahun_terbit') ?? '-';
        $bukuTerbaru = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderBy('buku.updated_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('title', 'slug', 'totalBuku', 'totalKategori', 'tahunTerbaru', 'bukuTerbaru'));
    }
}
