<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;

class SpkController extends Controller
{
    // HALAMAN USER PEMINJAM
    public function userForm()
    {
        $kategori = KategoriBuku::orderBy('kode_kategori')->get();
        $riwayatUser = Peminjaman::with('kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.form_peminjaman', compact('kategori', 'riwayatUser'));
    }

    // SIMPAN FORMULIR PEMINJAMAN USER
    public function storePeminjaman(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'no_telp' => 'required|string|max:25',
            'instansi' => 'required|string|max:255',
            'kategori_buku_id' => 'required|exists:kategori_bukus,id',
            'jumlah_pinjam' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
        ]);

        $kategori = KategoriBuku::findOrFail($request->kategori_buku_id);

        if ($request->jumlah_pinjam > $kategori->stok_tersedia) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia untuk ' . $kategori->nama_kategori . ' hanya ' . $kategori->stok_tersedia . ' eksemplar.');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'nama_peminjam' => $request->nama_peminjam,
            'no_telp' => $request->no_telp,
            'instansi' => $request->instansi,
            'kategori_buku_id' => $request->kategori_buku_id,
            'jumlah_pinjam' => $request->jumlah_pinjam,
            'tanggal_pinjam' => $request->tanggal_pinjam,
        ]);

        // Kurangi stok tersedia saat ini
        $kategori->decrement('stok_tersedia', $request->jumlah_pinjam);

        return back()->with('success', 'Formulir peminjaman berhasil dikirim dan stok buku telah diperbarui.');
    }

    // HALAMAN DASHBOARD PEMILIK PERPUSTAKAAN (ADMIN)
    public function adminDashboard()
    {
        $kategoris = KategoriBuku::with('peminjamen')->orderBy('kode_kategori')->get();
        $dataset = [];

        foreach ($kategoris as $kat) {
            $tambahanFrekuensi = $kat->peminjamen->sum('jumlah_pinjam');
            $tambahanPeminjam = $kat->peminjamen->pluck('user_id')->unique()->count();

            $k1 = $kat->frekuensi_awal + $tambahanFrekuensi; // Frekuensi Pinjam (K1)
            $k2 = $kat->peminjam_awal + $tambahanPeminjam;   // Jumlah Peminjam (K2)
            $k3 = $kat->stok_tersedia;                       // Total Stok Eksemplar (K3)

            $dataset[] = [
                'id' => $kat->id,
                'kode_kategori' => $kat->kode_kategori,
                'nama_kategori' => $kat->nama_kategori,
                'k1' => $k1,
                'k2' => $k2,
                'k3' => $k3,
            ];
        }

        // 1. TAHAP K-MEANS CLUSTERING (k = 3 dengan variabel K1, K2, K3)
        // Inisialisasi Centroid Awal: C1 (Minat Rendah - K1 min), C2 (Minat Sedang - KAT-002/median), C3 (Minat Tinggi - K1 max)
        $sortedByK1 = $dataset;
        usort($sortedByK1, fn($a, $b) => $a['k1'] <=> $b['k1']);

        $c1 = [$sortedByK1[0]['k1'], $sortedByK1[0]['k2'], $sortedByK1[0]['k3']];
        $midIdx = (int) floor(count($sortedByK1) / 2);
        $c2 = [$sortedByK1[$midIdx]['k1'], $sortedByK1[$midIdx]['k2'], $sortedByK1[$midIdx]['k3']];
        $lastIdx = count($sortedByK1) - 1;
        $c3 = [$sortedByK1[$lastIdx]['k1'], $sortedByK1[$lastIdx]['k2'], $sortedByK1[$lastIdx]['k3']];

        for ($iter = 0; $iter < 15; $iter++) {
            $groups = [1 => [], 2 => [], 3 => []];
            $changed = false;

            foreach ($dataset as $idx => $row) {
                $d1 = sqrt(pow($row['k1'] - $c1[0], 2) + pow($row['k2'] - $c1[1], 2) + pow($row['k3'] - $c1[2], 2));
                $d2 = sqrt(pow($row['k1'] - $c2[0], 2) + pow($row['k2'] - $c2[1], 2) + pow($row['k3'] - $c2[2], 2));
                $d3 = sqrt(pow($row['k1'] - $c3[0], 2) + pow($row['k2'] - $c3[1], 2) + pow($row['k3'] - $c3[2], 2));

                $minDist = min($d1, $d2, $d3);
                if ($minDist == $d1) {
                    $cluster = 1;
                } elseif ($minDist == $d2) {
                    $cluster = 2;
                } else {
                    $cluster = 3;
                }

                if (($dataset[$idx]['cluster'] ?? null) !== $cluster) {
                    $changed = true;
                }

                $dataset[$idx]['cluster'] = $cluster;
                $groups[$cluster][] = $row;
            }

            if (!$changed) {
                break;
            }

            foreach ([1 => &$c1, 2 => &$c2, 3 => &$c3] as $cl => &$centroid) {
                if (count($groups[$cl]) > 0) {
                    $centroid = [
                        array_sum(array_column($groups[$cl], 'k1')) / count($groups[$cl]),
                        array_sum(array_column($groups[$cl], 'k2')) / count($groups[$cl]),
                        array_sum(array_column($groups[$cl], 'k3')) / count($groups[$cl]),
                    ];
                }
            }
            unset($centroid);
        }

        // 2. TAHAP SIMPLE ADDITIVE WEIGHTING (SAW)
        // Bobot: K1 (0.35 Benefit), K2 (0.25 Benefit), K3 (0.20 Cost), K4 (0.20 Benefit)
        $maxK1 = max(array_column($dataset, 'k1')) ?: 1;
        $maxK2 = max(array_column($dataset, 'k2')) ?: 1;
        $minK3 = min(array_column($dataset, 'k3')) ?: 1;
        $maxK4 = max(array_column($dataset, 'cluster')) ?: 1;

        foreach ($dataset as $idx => $row) {
            $r1 = $row['k1'] / $maxK1;
            $r2 = $row['k2'] / $maxK2;
            $r3 = $row['k3'] > 0 ? ($minK3 / $row['k3']) : 1;
            $r4 = $row['cluster'] / $maxK4;

            $vi = round(($r1 * 0.35) + ($r2 * 0.25) + ($r3 * 0.20) + ($r4 * 0.20), 4);
            $dataset[$idx]['r1'] = round($r1, 4);
            $dataset[$idx]['r2'] = round($r2, 4);
            $dataset[$idx]['r3'] = round($r3, 4);
            $dataset[$idx]['r4'] = round($r4, 4);
            $dataset[$idx]['vi'] = $vi;

            // 3. THRESHOLDING SESUAI HITUNGAN MANUAL
            if ($vi <= 0.40) {
                $dataset[$idx]['prioritas'] = 'Prioritas Rendah';
                $dataset[$idx]['rekomendasi'] = 'Tidak Perlu Distok Lagi';
            } elseif ($vi <= 0.70) {
                $dataset[$idx]['prioritas'] = 'Prioritas Sedang';
                $dataset[$idx]['rekomendasi'] = 'Penambahan Terbatas';
            } else {
                $dataset[$idx]['prioritas'] = 'Prioritas Tinggi';
                $dataset[$idx]['rekomendasi'] = 'Harus Segera Distok';
            }
        }

        // Urutkan peringkat berdasarkan Vi tertinggi
        usort($dataset, fn($a, $b) => $b['vi'] <=> $a['vi']);

        $harusDistok = array_filter($dataset, fn($item) => $item['vi'] > 0.40);
        $tidakPerluDistok = array_filter($dataset, fn($item) => $item['vi'] <= 0.40);

        $totalSemuaDipinjam = array_sum(array_column($dataset, 'k1'));
        $totalSemuaTersedia = array_sum(array_column($dataset, 'k3'));

        // Daftar pemustaka yang sudah mengisi formulir peminjaman
        $daftarPengisiFormulir = Peminjaman::with(['user', 'kategori'])->latest()->get();

        return view('admin.dashboard', compact(
            'dataset',
            'harusDistok',
            'tidakPerluDistok',
            'totalSemuaDipinjam',
            'totalSemuaTersedia',
            'daftarPengisiFormulir'
        ));
    }

    // TAMBAH STOK BUKU OLEH ADMIN
    public function tambahStok(Request $request, $id)
    {
        $request->validate(['jumlah_tambah' => 'required|integer|min:1']);
        $kategori = KategoriBuku::findOrFail($id);
        $kategori->increment('stok_awal', $request->jumlah_tambah);
        $kategori->increment('stok_tersedia', $request->jumlah_tambah);

        return back()->with('success', 'Berhasil menambah ' . $request->jumlah_tambah . ' stok untuk kategori ' . $kategori->nama_kategori . '.');
    }
}