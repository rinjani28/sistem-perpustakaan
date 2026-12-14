<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['kd_kategori' => 'K01', 'nama_kategori' => 'Pemrograman'],
            ['kd_kategori' => 'K02', 'nama_kategori' => 'Jaringan'],
            ['kd_kategori' => 'K03', 'nama_kategori' => 'Basis Data'],
            ['kd_kategori' => 'K04', 'nama_kategori' => 'Keamanan Siber'],
        ];

        foreach ($kategoris as $item) {
            Kategori::updateOrCreate(
                ['kd_kategori' => $item['kd_kategori']],
                ['nama_kategori' => $item['nama_kategori']]
            );
        }

        $bukus = [
            [
                'kd_buku' => 'BK001',
                'judul_buku' => 'Pemrograman Web Modern dengan Laravel',
                'tahun_terbit' => 2025,
                'kd_kategori' => 'K01',
            ],
            [
                'kd_buku' => 'BK002',
                'judul_buku' => 'Administrasi Jaringan Komputer dan Routing',
                'tahun_terbit' => 2024,
                'kd_kategori' => 'K02',
            ],
            [
                'kd_buku' => 'BK003',
                'judul_buku' => 'Perancangan Basis Data Relasional MySQL',
                'tahun_terbit' => 2023,
                'kd_kategori' => 'K03',
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::updateOrCreate(
                ['kd_buku' => $buku['kd_buku']],
                $buku
            );
        }
    }
}
