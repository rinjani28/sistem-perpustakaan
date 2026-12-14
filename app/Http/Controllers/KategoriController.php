<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $title = 'Data Kategori Buku';
        $slug = 'kategori';
        $dataKategori = Kategori::withCount('buku')->orderBy('kd_kategori', 'asc')->get();

        return view('kategori.index', compact('title', 'slug', 'dataKategori'));
    }

    public function create(): View
    {
        $title = 'Tambah Kategori Buku';
        $slug = 'kategori';

        return view('kategori.create', compact('title', 'slug'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kd_kategori' => 'required|string|max:10|unique:kategori,kd_kategori',
            'nama_kategori' => 'required|string|max:100',
        ]);

        Kategori::create($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "' . $validated['nama_kategori'] . '" berhasil ditambahkan.');
    }

    public function edit(string $id): View
    {
        $title = 'Edit Kategori Buku';
        $slug = 'kategori';
        $kategori = Kategori::findOrFail($id);

        return view('kategori.edit', compact('title', 'slug', 'kategori'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "' . $validated['nama_kategori'] . '" berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);
        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }
}
