<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KategoriBuku;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Pemilik Perpustakaan (Admin)
        User::create([
            'name' => 'Pemilik Perpustakaan',
            'email' => 'admin@perpustakaan.ac.id',
            'no_telp' => '081234567890',
            'instansi' => 'Perpustakaan Pusat',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
        ]);

        // 10 Kategori Buku sesuai Hitungan Manual.xlsx
        $datasetManual = [
            ['kode' => 'KAT-001', 'nama' => 'Informatika & Komputer', 'k1' => 145, 'k2' => 88, 'k3' => 25],
            ['kode' => 'KAT-002', 'nama' => 'Ekonomi & Bisnis',       'k1' => 92,  'k2' => 60, 'k3' => 40],
            ['kode' => 'KAT-003', 'nama' => 'Sains & Matematika',     'k1' => 40,  'k2' => 28, 'k3' => 45],
            ['kode' => 'KAT-004', 'nama' => 'Bahasa & Sastra',        'k1' => 35,  'k2' => 22, 'k3' => 50],
            ['kode' => 'KAT-005', 'nama' => 'Teknik & Rekayasa',      'k1' => 118, 'k2' => 75, 'k3' => 30],
            ['kode' => 'KAT-006', 'nama' => 'Hukum & Politik',        'k1' => 65,  'k2' => 42, 'k3' => 35],
            ['kode' => 'KAT-007', 'nama' => 'Kedokteran & Kesehatan', 'k1' => 110, 'k2' => 70, 'k3' => 20],
            ['kode' => 'KAT-008', 'nama' => 'Seni & Desain',          'k1' => 28,  'k2' => 18, 'k3' => 60],
            ['kode' => 'KAT-009', 'nama' => 'Pendidikan & Keguruan',  'k1' => 85,  'k2' => 55, 'k3' => 38],
            ['kode' => 'KAT-010', 'nama' => 'Agama & Filsafat',       'k1' => 50,  'k2' => 32, 'k3' => 48],
        ];

        foreach ($datasetManual as $item) {
            KategoriBuku::create([
                'kode_kategori' => $item['kode'],
                'nama_kategori' => $item['nama'],
                'frekuensi_awal' => $item['k1'],
                'peminjam_awal' => $item['k2'],
                'stok_awal' => $item['k3'],
                'stok_tersedia' => $item['k3'],
            ]);
        }
    }
}