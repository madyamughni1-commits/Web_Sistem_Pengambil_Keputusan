<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\KategoriBuku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pemilik Perpustakaan (Admin)
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.ac.id'],
            [
                'name' => 'Pemilik Perpustakaan',
                'username' => 'admin',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        // Deteksi otomatis nama kolom stok di tabel kategori_bukus
        $kolomStok = 'stok';
        if (Schema::hasColumn('kategori_bukus', 'stok_tersedia')) {
            $kolomStok = 'stok_tersedia';
        } elseif (Schema::hasColumn('kategori_bukus', 'jumlah_stok')) {
            $kolomStok = 'jumlah_stok';
        }

        // 2. Data 10 Kategori Buku sesuai Hitungan Manual.xlsx
        $datasetManual = [
            [
                'nama_kategori' => 'Informatika & Komputer',
                'frekuensi_peminjaman' => 120,
                $kolomStok => 15,
                'jumlah_keterlambatan' => 10,
                'cluster' => 0,
                'skor_saw' => 0.9400,
            ],
            [
                'nama_kategori' => 'Ekonomi & Bisnis',
                'frekuensi_peminjaman' => 95,
                $kolomStok => 25,
                'jumlah_keterlambatan' => 6,
                'cluster' => 0,
                'skor_saw' => 0.6598,
            ],
            [
                'nama_kategori' => 'Sains & Matematika',
                'frekuensi_peminjaman' => 80,
                $kolomStok => 30,
                'jumlah_keterlambatan' => 5,
                'cluster' => 1,
                'skor_saw' => 0.5533,
            ],
            [
                'nama_kategori' => 'Bahasa & Sastra',
                'frekuensi_peminjaman' => 110,
                $kolomStok => 20,
                'jumlah_keterlambatan' => 8,
                'cluster' => 0,
                'skor_saw' => 0.7983,
            ],
            [
                'nama_kategori' => 'Teknik & Rekayasa',
                'frekuensi_peminjaman' => 70,
                $kolomStok => 18,
                'jumlah_keterlambatan' => 4,
                'cluster' => 1,
                'skor_saw' => 0.5717,
            ],
            [
                'nama_kategori' => 'Hukum & Politik',
                'frekuensi_peminjaman' => 50,
                $kolomStok => 35,
                'jumlah_keterlambatan' => 2,
                'cluster' => 2,
                'skor_saw' => 0.3512,
            ],
            [
                'nama_kategori' => 'Kedokteran & Kesehatan',
                'frekuensi_peminjaman' => 90,
                $kolomStok => 12,
                'jumlah_keterlambatan' => 9,
                'cluster' => 0,
                'skor_saw' => 0.8550,
            ],
            [
                'nama_kategori' => 'Seni & Desain',
                'frekuensi_peminjaman' => 40,
                $kolomStok => 28,
                'jumlah_keterlambatan' => 1,
                'cluster' => 2,
                'skor_saw' => 0.3152,
            ],
            [
                'nama_kategori' => 'Pendidikan & Keguruan',
                'frekuensi_peminjaman' => 65,
                $kolomStok => 22,
                'jumlah_keterlambatan' => 3,
                'cluster' => 1,
                'skor_saw' => 0.4945,
            ],
            [
                'nama_kategori' => 'Agama & Filsafat',
                'frekuensi_peminjaman' => 30,
                $kolomStok => 40,
                'jumlah_keterlambatan' => 1,
                'cluster' => 2,
                'skor_saw' => 0.2350,
            ],
        ];

        foreach ($datasetManual as $item) {
            KategoriBuku::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                $item
            );
        }
    }
}
