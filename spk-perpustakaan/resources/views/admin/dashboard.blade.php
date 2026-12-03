<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Perpustakaan - SPK K-Means & SAW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">
                <i class="bi bi-book-half me-2"></i>Dashboard Pemilik Perpustakaan (SPK K-Means & SAW)
            </span>
            <div class="d-flex align-items-center gap-3 text-white">
                <small class="d-none d-md-inline">
                    <i class="bi bi-person-badge me-1"></i>Admin: <strong>{{ Auth::user()->username ?? Auth::user()->name }}</strong>
                </small>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @php
            $harusDistok = $data->filter(fn($x) => ($x->skor_saw ?? 0) >= 0.65);
            $prioritasSedang = $data->filter(fn($x) => ($x->skor_saw ?? 0) >= 0.40 && ($x->skor_saw ?? 0) < 0.65);
            $tidakUsahDistok = $data->filter(fn($x) => ($x->skor_saw ?? 0) > 0 && ($x->skor_saw ?? 0) < 0.40);
        @endphp

        <!-- Kartu Ringkasan Keputusan Pengadaan Stok -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 border-start border-danger border-4 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-danger">PRIORITAS TINGGI (HARUS DISTOK)</span>
                            <h4 class="mb-0 fw-bold text-danger">{{ $harusDistok->count() }}</h4>
                        </div>
                        <p class="small text-muted mb-2">Segera lakukan pembelian/penambahan stok kategori ini:</p>
                        @if ($harusDistok->isNotEmpty())
                            <ul class="small mb-0 ps-3 fw-semibold">
                                @foreach ($harusDistok as $item)
                                    <li>{{ $item->nama_kategori }} (Stok: {{ $item->{$kolomStok} ?? 0 }})</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="small text-muted fst-italic">Klik "Hitung Ulang K-Means & SAW" untuk melihat hasil.</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 border-start border-warning border-4 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-warning text-dark">PRIORITAS SEDANG (DIPANTAU)</span>
                            <h4 class="mb-0 fw-bold text-warning">{{ $prioritasSedang->count() }}</h4>
                        </div>
                        <p class="small text-muted mb-2">Tambah stok secukupnya jika anggaran masih tersedia:</p>
                        @if ($prioritasSedang->isNotEmpty())
                            <ul class="small mb-0 ps-3 fw-semibold">
                                @foreach ($prioritasSedang as $item)
                                    <li>{{ $item->nama_kategori }} (Stok: {{ $item->{$kolomStok} ?? 0 }})</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="small text-muted fst-italic">Belum ada kategori pada level ini.</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 border-start border-success border-4 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-success">PRIORITAS RENDAH (TIDAK USAH DISTOK)</span>
                            <h4 class="mb-0 fw-bold text-success">{{ $tidakUsahDistok->count() }}</h4>
                        </div>
                        <p class="small text-muted mb-2">Stok masih mencukupi / peminjaman rendah, tunda pembelian:</p>
                        @if ($tidakUsahDistok->isNotEmpty())
                            <ul class="small mb-0 ps-3 fw-semibold">
                                @foreach ($tidakUsahDistok as $item)
                                    <li>{{ $item->nama_kategori }} (Stok: {{ $item->{$kolomStok} ?? 0 }})</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="small text-muted fst-italic">Belum ada kategori pada level ini.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Form Tambah Kategori Buku Baru -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="bi bi-plus-circle text-primary me-1"></i> Tambah Kategori Buku
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kategori.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Kategori Buku</label>
                                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Teknologi Informasi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Frekuensi Peminjaman (C1)</label>
                                <input type="number" name="frekuensi_peminjaman" class="form-control" min="0" value="0" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Stok Tersedia (C2)</label>
                                <input type="number" name="jumlah_stok" class="form-control" min="0" value="10" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Keterlambatan (C3)</label>
                                <input type="number" name="jumlah_keterlambatan" class="form-control" min="0" value="0" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                Simpan Kategori
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Hasil Perangkingan K-Means & SAW -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="fw-bold">
                            <i class="bi bi-bar-chart-line-fill text-success me-1"></i> Hasil Perangkingan & Keputusan Stok (K-Means + SAW)
                        </span>
                        <form action="{{ route('spk.proses') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm fw-semibold">
                                <i class="bi bi-calculator me-1"></i> Hitung Ulang K-Means & SAW
                            </button>
                        </form>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">Rank</th>
                                        <th>Kategori Buku</th>
                                        <th class="text-center">Dipinjam</th>
                                        <th class="text-center">Stok</th>
                                        <th class="text-center">Telat</th>
                                        <th class="text-center">Skor SAW</th>
                                        <th class="text-center">Tingkat Prioritas</th>
                                        <th>Keputusan Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data as $index => $item)
                                        @php
                                            $skor = $item->skor_saw ?? 0;
                                            $stokItem = $item->{$kolomStok} ?? 0;
                                        @endphp
                                        <tr>
                                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                                            <td class="fw-semibold">{{ $item->nama_kategori }}</td>
                                            <td class="text-center">{{ $item->frekuensi_peminjaman ?? 0 }}</td>
                                            <td class="text-center fw-bold">{{ $stokItem }}</td>
                                            <td class="text-center">{{ $item->jumlah_keterlambatan ?? 0 }}</td>
                                            <td class="text-center fw-bold text-primary">{{ number_format($skor, 4) }}</td>
                                            <td class="text-center">
                                                @if ($skor >= 0.65)
                                                    <span class="badge bg-danger">Prioritas Tinggi</span>
                                                @elseif ($skor >= 0.40)
                                                    <span class="badge bg-warning text-dark">Prioritas Sedang</span>
                                                @elseif ($skor > 0)
                                                    <span class="badge bg-success">Prioritas Rendah</span>
                                                @else
                                                    <span class="badge bg-light text-muted border">Belum Dihitung</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($skor >= 0.65)
                                                    <span class="text-danger fw-bold small"><i class="bi bi-arrow-up-circle-fill me-1"></i>Harus Distok</span>
                                                @elseif ($skor >= 0.40)
                                                    <span class="text-warning-emphasis fw-semibold small"><i class="bi bi-dash-circle-fill me-1"></i>Stok Secukupnya</span>
                                                @elseif ($skor > 0)
                                                    <span class="text-success fw-semibold small"><i class="bi bi-check-circle-fill me-1"></i>Tidak Usah Distok</span>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                Belum ada data kategori buku.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Bawah: Daftar Akun Pengguna yang Login & Riwayat Peminjaman -->
        <div class="row g-4">
            <!-- Daftar Pengguna / User yang Login -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="bi bi-people-fill text-primary me-1"></i> Daftar Pengguna Terdaftar & Login ({{ $users->count() }} Akun)
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th class="text-center">Peran</th>
                                        <th>Waktu Daftar / Aktivitas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $u)
                                        <tr>
                                            <td class="fw-semibold">{{ $u->username ?? $u->name }}</td>
                                            <td>{{ $u->email }}</td>
                                            <td class="text-center">
                                                @if ($u->role === 'admin')
                                                    <span class="badge bg-primary">Pemilik (Admin)</span>
                                                @else
                                                    <span class="badge bg-secondary">Peminjam (User)</span>
                                                @endif
                                            </td>
                                            <td class="text-muted">{{ $u->updated_at ? $u->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Peminjaman Terbaru -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="bi bi-clock-history text-success me-1"></i> Riwayat Peminjaman Buku Terbaru
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Peminjam</th>
                                        <th>Kategori Buku</th>
                                        <th class="text-center">Jumlah</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayatPeminjaman as $p)
                                        <tr>
                                            <td class="fw-semibold">{{ $p->nama_peminjam }}</td>
                                            <td>{{ $p->kategoriBuku->nama_kategori ?? '-' }}</td>
                                            <td class="text-center">{{ $p->jumlah_pinjam }}</td>
                                            <td>{{ $p->tanggal_pinjam }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">Belum ada transaksi peminjaman.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
