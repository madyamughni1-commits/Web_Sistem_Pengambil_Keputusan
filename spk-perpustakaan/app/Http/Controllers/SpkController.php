<?php

namespace App\Http\Controllers;

use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    // ==========================================
    // HALAMAN USER / PENGUNJUNG (Formulir Peminjaman)
    // ==========================================
    public function userForm()
    {
        $kategori = KategoriBuku::all();
        return view('user.form_peminjaman', compact('kategori'));
    }

    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string',
            'kategori_buku_id' => 'required|exists:kategori_bukus,id',
            'jumlah_pinjam' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        Peminjaman::create($request->all());

        // Update otomatis frekuensi peminjaman pada kategori terkait
        $kategori = KategoriBuku::find($request->kategori_buku_id);
        $kategori->increment('frekuensi_peminjaman', $request->jumlah_pinjam);

        return redirect()->back()->with('success', 'Formulir peminjaman berhasil dikirim!');
    }

    // ==========================================
    // HALAMAN PEMILIK PERPUSTAKAAN (Dashboard SPK)
    // ==========================================
    public function adminDashboard()
    {
        $data = KategoriBuku::orderBy('skor_saw', 'desc')->get();
        return view('admin.dashboard', compact('data'));
    }

    public function prosesSpk()
    {
        $kategori = KategoriBuku::all();
        if ($kategori->count() < 3) {
            return redirect()->back()->with('error', 'Minimal harus ada 3 data kategori buku untuk menghitung K-Means & SAW!');
        }

        // 1. K-Means Clustering (k = 3)
        $k = 3;
        $centroids = [];
        for ($i = 0; $i < $k; $i++) {
            $centroids[$i] = [
                'c1' => $kategori[$i]->frekuensi_peminjaman,
                'c2' => $kategori[$i]->jumlah_stok,
                'c3' => $kategori[$i]->jumlah_keterlambatan,
            ];
        }

        $maxIterasi = 100;
        for ($iter = 0; $iter < $maxIterasi; $iter++) {
            $clusters = [[], [], []];

            foreach ($kategori as $item) {
                $distances = [];
                for ($i = 0; $i < $k; $i++) {
                    $dist = sqrt(
                        pow($item->frekuensi_peminjaman - $centroids[$i]['c1'], 2) +
                        pow($item->jumlah_stok - $centroids[$i]['c2'], 2) +
                        pow($item->jumlah_keterlambatan - $centroids[$i]['c3'], 2)
                    );
                    $distances[$i] = $dist;
                }
                $clusterAssigned = array_search(min($distances), $distances);
                $clusters[$clusterAssigned][] = $item;
                $item->cluster = $clusterAssigned;
            }

            $newCentroids = [];
            for ($i = 0; $i < $k; $i++) {
                if (count($clusters[$i]) > 0) {
                    $newCentroids[$i] = [
                        'c1' => array_sum(array_column(array_map(fn($x) => $x->toArray(), $clusters[$i]), 'frekuensi_peminjaman')) / count($clusters[$i]),
                        'c2' => array_sum(array_column(array_map(fn($x) => $x->toArray(), $clusters[$i]), 'jumlah_stok')) / count($clusters[$i]),
                        'c3' => array_sum(array_column(array_map(fn($x) => $x->toArray(), $clusters[$i]), 'jumlah_keterlambatan')) / count($clusters[$i]),
                    ];
                } else {
                    $newCentroids[$i] = $centroids[$i];
                }
            }

            if ($newCentroids === $centroids) {
                break;
            }
            $centroids = $newCentroids;
        }

        // 2. Simple Additive Weighting (SAW)
        $w1 = 0.5; $w2 = 0.3; $w3 = 0.2;
        $maxC1 = $kategori->max('frekuensi_peminjaman') ?: 1;
        $minC2 = $kategori->min('jumlah_stok') ?: 1;
        $maxC3 = $kategori->max('jumlah_keterlambatan') ?: 1;

        foreach ($kategori as $item) {
            $r1 = $item->frekuensi_peminjaman / $maxC1;
            $r2 = $minC2 / ($item->jumlah_stok ?: 1);
            $r3 = $item->jumlah_keterlambatan / $maxC3;

            $skor = ($r1 * $w1) + ($r2 * $w2) + ($r3 * $w3);
            $item->skor_saw = round($skor, 4);
            $item->save();
        }

        return redirect()->back()->with('success', 'Analisis Rekomendasi Stok Berhasil Diperbarui!');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
            'frekuensi_peminjaman' => 'required|numeric',
            'jumlah_stok' => 'required|numeric',
            'jumlah_keterlambatan' => 'required|numeric',
        ]);

        KategoriBuku::create($request->all());
        return redirect()->back()->with('success', 'Kategori Buku Baru Berhasil Ditambahkan!');
    }
}