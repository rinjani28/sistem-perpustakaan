<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BukuApiController extends Controller
{
    /**
     * GET /api/buku - Menampilkan seluruh data buku beserta nama kategorinya.
     */
    public function index(): JsonResponse
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->orderBy('buku.kd_buku', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar seluruh data buku perpustakaan',
            'total' => $buku->count(),
            'data' => $buku,
        ], 200);
    }

    /**
     * POST /api/buku - Menambahkan data buku baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'kd_buku' => 'required|string|max:15|unique:buku,kd_buku',
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku = Buku::create($validator->validated());
        $dataLengkap = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->where('buku.kd_buku', $buku->kd_buku)
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data' => $dataLengkap,
        ], 201);
    }

    /**
     * GET /api/buku/{id} - Menampilkan detail satu data buku.
     */
    public function show(string $id): JsonResponse
    {
        $buku = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->where('buku.kd_buku', $id)
            ->first();

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku dengan kode ' . $id . ' tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data buku ditemukan',
            'data' => $buku,
        ], 200);
    }

    /**
     * PUT /api/buku/update/{id} - Memperbarui data buku berdasarkan kd_buku.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku dengan kode ' . $id . ' tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|integer|min:1900|max:2100',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi pembaruan data buku gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $buku->update($validator->validated());

        $dataLengkap = Buku::join('kategori', 'buku.kd_kategori', '=', 'kategori.kd_kategori')
            ->select('buku.*', 'kategori.nama_kategori')
            ->where('buku.kd_buku', $buku->kd_buku)
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil diperbarui',
            'data' => $dataLengkap,
        ], 200);
    }

    /**
     * DELETE /api/buku/destroy/{id} - Menghapus data buku berdasarkan kd_buku.
     */
    public function destroy(string $id): JsonResponse
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'success' => false,
                'message' => 'Data buku dengan kode ' . $id . ' tidak ditemukan',
            ], 404);
        }

        $deletedData = [
            'kd_buku' => $buku->kd_buku,
            'judul_buku' => $buku->judul_buku,
            'tahun_terbit' => $buku->tahun_terbit,
            'kd_kategori' => $buku->kd_kategori,
        ];

        $buku->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data buku berhasil dihapus',
            'data' => $deletedData,
        ], 200);
    }
}
