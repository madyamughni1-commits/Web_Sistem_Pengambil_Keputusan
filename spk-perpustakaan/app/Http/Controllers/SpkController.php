<?php

namespace App\Http\Controllers;

use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SpkController extends Controller
{
    private function getKolomStok(): string
    {
        if (Schema::hasColumn('kategori_bukus', 'stok')) {
            return 'stok';
        }
        if (Schema::hasColumn('kategori_bukus', 'stok_tersedia')) {
            return 'stok_tersedia';
        }
        return 'jumlah_stok';
    }

    // ==========================================
    // HALAMAN USER / PEMINJAM (Formulir Peminjaman)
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
            'no_telp' => 'required|string|max:20',
            'instansi' => 'required|string|max:255',
            'kategori_buku_id' => 'required|exists:kategori_bukus,id',
            'jumlah_pinjam' => 'required|numeric|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $kolomStok = $this->getKolomStok();
        $kategori = KategoriBuku::findOrFail($request->kategori_buku_id);
        $stokSaatIni = (int) ($kategori->{$kolomStok} ?? 0);

        if ($request->jumlah_pinjam > $stokSaatIni) {
            return redirect()->back()
                ->withErrors(['jumlah_pinjam' => "Stok buku kategori {$kategori->nama_kategori} tidak mencukupi (Tersedia: {$stokSaatIni})."])
                ->withInput();
        }

        $dataSimpan = [
            'user_id' => Auth::id(),
            'nama_peminjam' => $request->nama_peminjam,
            'no_telp' => $request->no_telp,
            'instansi' => $request->instansi,
            'kategori_buku_id' => $request->kategori_buku_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
        ];

        $columns = DB::select('SHOW COLUMNS FROM peminjamen');
        foreach ($columns as $col) {
            $field = $col->Field;
            if (!array_key_exists($field, $dataSimpan) && !in_array($field, ['id', 'created_at', 'updated_at']) && $col->Null === 'NO' && $col->Default === null) {
                $type = strtolower($col->Type);
                if (str_contains($type, 'date')) {
                    $dataSimpan[$field] = date('Y-m-d', strtotime($request->tanggal_pinjam . ' +7 days'));
                } elseif (str_contains($type, 'int') || str_contains($type, 'decimal') || str_contains($type, 'float')) {
                    $dataSimpan[$field] = 0;
                } else {
                    $dataSimpan[$field] = '-';
                }
            }
        }

        Peminjaman::create($dataSimpan);

        if (Schema::hasColumn('kategori_bukus', 'frekuensi_peminjaman')) {
            $kategori->increment('frekuensi_peminjaman', $request->jumlah_pinjam);
        }
        if ($stokSaatIni >= $request->jumlah_pinjam) {
            $kategori->decrement($kolomStok, $request->jumlah_pinjam);
        }

        return redirect()->back()->with('success', 'Formulir peminjaman berhasil dikirim!');
    }

    // ==========================================
    // HALAMAN PEMILIK PERPUSTAKAAN (Dashboard SPK)
    // ==========================================
    public function adminDashboard()
    {
        $query = KategoriBuku::query();
        if (Schema::hasColumn('kategori_bukus', 'skor_saw')) {
            $query->orderBy('skor_saw', 'desc');
        }
        $data = $query->get();

        $users = User::orderBy('updated_at', 'desc')->get();
        $riwayatPeminjaman = Peminjaman::with('kategoriBuku')->latest()->take(20)->get();
        $kolomStok = $this->getKolomStok();

        return view('admin.dashboard', compact('data', 'users', 'riwayatPeminjaman', 'kolomStok'));
    }

    public function prosesSpk()
    {
        $kategori = KategoriBuku::all();
        if ($kategori->count() < 3) {
            return redirect()->back()->with('error', 'Minimal harus ada 3 data kategori buku untuk menghitung K-Means & SAW!');
        }

        $kolomStok = $this->getKolomStok();

        // 1. K-Means Clustering (k = 3)
        $k = 3;
        $centroids = [];
        for ($i = 0; $i < $k; $i++) {
            $centroids[$i] = [
                'c1' => (float) ($kategori[$i]->frekuensi_peminjaman ?? 0),
                'c2' => (float) ($kategori[$i]->{$kolomStok} ?? 0),
                'c3' => (float) ($kategori[$i]->jumlah_keterlambatan ?? 0),
            ];
        }

        $maxIterasi = 100;
        for ($iter = 0; $iter < $maxIterasi; $iter++) {
            $clusters = [[], [], []];

            foreach ($kategori as $item) {
                $c1 = (float) ($item->frekuensi_peminjaman ?? 0);
                $c2 = (float) ($item->{$kolomStok} ?? 0);
                $c3 = (float) ($item->jumlah_keterlambatan ?? 0);

                $distances = [];
                for ($i = 0; $i < $k; $i++) {
                    $dist = sqrt(
                        pow($c1 - $centroids[$i]['c1'], 2) +
                        pow($c2 - $centroids[$i]['c2'], 2) +
                        pow($c3 - $centroids[$i]['c3'], 2)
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
                    $sumC1 = 0; $sumC2 = 0; $sumC3 = 0;
                    foreach ($clusters[$i] as $member) {
                        $sumC1 += (float) ($member->frekuensi_peminjaman ?? 0);
                        $sumC2 += (float) ($member->{$kolomStok} ?? 0);
                        $sumC3 += (float) ($member->jumlah_keterlambatan ?? 0);
                    }
                    $count = count($clusters[$i]);
                    $newCentroids[$i] = [
                        'c1' => $sumC1 / $count,
                        'c2' => $sumC2 / $count,
                        'c3' => $sumC3 / $count,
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
        $minC2 = $kategori->filter(fn($x) => ($x->{$kolomStok} ?? 0) > 0)->min($kolomStok) ?: 1;
        $maxC3 = $kategori->max('jumlah_keterlambatan') ?: 1;

        foreach ($kategori as $item) {
            $stokVal = max((float) ($item->{$kolomStok} ?? 1), 1);
            $r1 = ($item->frekuensi_peminjaman ?? 0) / $maxC1;
            $r2 = $minC2 / $stokVal;
            $r3 = ($item->jumlah_keterlambatan ?? 0) / $maxC3;

            $skor = ($r1 * $w1) + ($r2 * $w2) + ($r3 * $w3);
            $item->skor_saw = round($skor, 4);
            $item->save();
        }

        return redirect()->back()->with('success', 'Analisis K-Means & SAW Berhasil Diperbarui!');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string',
            'frekuensi_peminjaman' => 'required|numeric|min:0',
            'jumlah_stok' => 'required|numeric|min:0',
            'jumlah_keterlambatan' => 'required|numeric|min:0',
        ]);

        $kolomStok = $this->getKolomStok();

        KategoriBuku::create([
            'nama_kategori' => $request->nama_kategori,
            'frekuensi_peminjaman' => $request->frekuensi_peminjaman,
            $kolomStok => $request->jumlah_stok,
            'jumlah_keterlambatan' => $request->jumlah_keterlambatan,
        ]);

        return redirect()->back()->with('success', 'Kategori Buku Baru Berhasil Ditambahkan!');
    }
}
