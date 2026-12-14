<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar seluruh buku beserta nama kategorinya (JOIN tabel).
     */
    public function index(): View
    {
        $title = 'Data Buku Perpustakaan';
        $slug = 'buku';

        $dataBuku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderBy('buku.kd_buku', 'asc')
            ->get();

        return view('buku.index', compact('title', 'slug', 'dataBuku'));
    }

    /**
     * Menampilkan formulir tambah buku baru dengan dropdown kategori.
     */
    public function create(): View
    {
        $title = 'Tambah Data Buku';
        $slug = 'buku';
        $dataKategori = Kategori::orderBy('kd_kategori', 'asc')->get();

        return view('buku.create', compact('title', 'slug', 'dataKategori'));
    }

    /**
     * Menyimpan data buku baru ke database db_perpustakaan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kd_buku' => 'required|string|max:15|unique:buku,kd_buku',
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ], [
            'kd_buku.required' => 'Kode buku wajib diisi.',
            'kd_buku.unique' => 'Kode buku sudah terdaftar.',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka tahun.',
            'kd_kategori.required' => 'Kategori buku wajib dipilih.',
            'kd_kategori.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        Buku::create($validated);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku "' . $validated['judul_buku'] . '" (' . $validated['kd_buku'] . ') berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail buku (diarahkan ke daftar buku).
     */
    public function show(string $id): RedirectResponse
    {
        return redirect()->route('buku.index');
    }

    /**
     * Menampilkan formulir ubah data buku.
     */
    public function edit(string $id): View
    {
        $title = 'Edit Data Buku';
        $slug = 'buku';
        $buku = Buku::findOrFail($id);
        $dataKategori = Kategori::orderBy('kd_kategori', 'asc')->get();

        return view('buku.edit', compact('title', 'slug', 'buku', 'dataKategori'));
    }

    /**
     * Memperbarui data buku yang sudah ada.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $buku = Buku::findOrFail($id);

        $validated = $request->validate([
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ], [
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka tahun.',
            'kd_kategori.required' => 'Kategori buku wajib dipilih.',
            'kd_kategori.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        $buku->update($validated);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku "' . $validated['judul_buku'] . '" (' . $buku->kd_buku . ') berhasil diperbarui.');
    }

    /**
     * Menghapus data buku berdasarkan kd_buku.
     */
    public function destroy(string $id): RedirectResponse
    {
        $buku = Buku::findOrFail($id);
        $judul = $buku->judul_buku;
        $kode = $buku->kd_buku;
        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data buku "' . $judul . '" (' . $kode . ') berhasil dihapus.');
    }
}
