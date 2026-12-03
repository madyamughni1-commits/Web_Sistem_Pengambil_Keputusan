<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriBuku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        KategoriBuku::create(['nama_kategori' => 'Pemrograman & Komputer', 'frekuensi_peminjaman' => 120, 'jumlah_stok' => 15, 'jumlah_keterlambatan' => 25]);
        KategoriBuku::create(['nama_kategori' => 'Sastra & Fiksi', 'frekuensi_peminjaman' => 85, 'jumlah_stok' => 40, 'jumlah_keterlambatan' => 10]);
        KategoriBuku::create(['nama_kategori' => 'Sains & Teknologi', 'frekuensi_peminjaman' => 45, 'jumlah_stok' => 25, 'jumlah_keterlambatan' => 5]);
        KategoriBuku::create(['nama_kategori' => 'Ekonomi & Bisnis', 'frekuensi_peminjaman' => 95, 'jumlah_stok' => 18, 'jumlah_keterlambatan' => 18]);
        KategoriBuku::create(['nama_kategori' => 'Sejarah & Budaya', 'frekuensi_peminjaman' => 30, 'jumlah_stok' => 50, 'jumlah_keterlambatan' => 2]);
    }
}