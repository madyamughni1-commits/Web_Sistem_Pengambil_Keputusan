<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Perpustakaan - SPK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-video {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            z-index: -2;
            object-fit: cover;
        }
        .bg-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.93) !important;
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline class="bg-video">
        <source src="{{ asset('bg.mp4') }}" type="video/mp4">
    </video>
    <div class="bg-overlay"></div>

    <nav class="navbar navbar-dark bg-dark px-4 shadow-sm">
        <span class="navbar-brand">Dashboard Pemilik Perpustakaan (SPK K-Means & SAW)</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <span class="text-white me-3">{{ Auth::user()->name }}</span>
            <button class="btn btn-sm btn-outline-light">Logout</button>
        </form>
    </nav>

    <div class="container my-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- RINGKASAN TOTAL DIPINJAM & TERSEDIA -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow bg-primary text-white" style="background-color: rgba(13, 110, 253, 0.92) !important;">
                    <div class="card-body">
                        <h6>Total Frekuensi Peminjaman (K1)</h6>
                        <h3 class="mb-0">{{ $totalSemuaDipinjam }} Kali</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow bg-success text-white" style="background-color: rgba(25, 135, 84, 0.92) !important;">
                    <div class="card-body">
                        <h6>Total Stok Eksemplar Tersedia (K3)</h6>
                        <h3 class="mb-0">{{ $totalSemuaTersedia }} Eksemplar</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow bg-info text-dark" style="background-color: rgba(13, 202, 240, 0.92) !important;">
                    <div class="card-body">
                        <h6>Total Pengisi Formulir Online</h6>
                        <h3 class="mb-0">{{ $daftarPengisiFormulir->count() }} Pemustaka</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- DUA KELOMPOK KEPUTUSAN STOK -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-danger shadow h-100">
                    <div class="card-header bg-danger text-white">
                        <h6 class="mb-0">Buku yang Harus Distok (Prioritas Tinggi & Sedang)</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @forelse($harusDistok as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $item['kode_kategori'] }} - {{ $item['nama_kategori'] }}</strong><br>
                                        <small class="text-muted">Dipinjam: {{ $item['k1'] }} | Stok Tersedia: {{ $item['k3'] }} | Vi: {{ number_format($item['vi'], 4) }}</small>
                                    </div>
                                    <span class="badge {{ $item['vi'] > 0.70 ? 'bg-danger' : 'bg-warning text-dark' }}">
                                        {{ $item['rekomendasi'] }}
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Tidak ada kategori yang perlu distok.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-secondary shadow h-100">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Buku yang Tidak Perlu Distok Lagi (Prioritas Rendah)</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @forelse($tidakPerluDistok as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $item['kode_kategori'] }} - {{ $item['nama_kategori'] }}</strong><br>
                                        <small class="text-muted">Dipinjam: {{ $item['k1'] }} | Stok Tersedia: {{ $item['k3'] }} | Vi: {{ number_format($item['vi'], 4) }}</small>
                                    </div>
                                    <span class="badge bg-secondary">{{ $item['rekomendasi'] }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Semua kategori membutuhkan penambahan stok.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL PERHITUNGAN SPK K-MEANS & SAW -->
        <div class="card border-0 shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0">Hasil Perhitungan K-Means Clustering & Pemeringkatan SAW</h6>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Peringkat</th>
                            <th>Kode</th>
                            <th>Kategori Buku</th>
                            <th>Frekuensi Pinjam (K1)</th>
                            <th>Jumlah Peminjam (K2)</th>
                            <th>Stok Tersedia (K3)</th>
                            <th>Cluster (K4)</th>
                            <th>Nilai Preferensi (Vi)</th>
                            <th>Tingkat Prioritas</th>
                            <th>Rekomendasi</th>
                            <th>Tambah Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataset as $index => $row)
                        <tr>
                            <td class="text-center fw-bold">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $row['kode_kategori'] }}</td>
                            <td>{{ $row['nama_kategori'] }}</td>
                            <td class="text-center">{{ $row['k1'] }}</td>
                            <td class="text-center">{{ $row['k2'] }}</td>
                            <td class="text-center">{{ $row['k3'] }}</td>
                            <td class="text-center">C{{ $row['cluster'] }} ({{ $row['cluster'] }})</td>
                            <td class="text-center fw-bold">{{ number_format($row['vi'], 4) }}</td>
                            <td class="text-center">{{ $row['prioritas'] }}</td>
                            <td class="text-center">
                                @if($row['vi'] > 0.70)
                                    <span class="badge bg-danger">{{ $row['rekomendasi'] }}</span>
                                @elseif($row['vi'] > 0.40)
                                    <span class="badge bg-warning text-dark">{{ $row['rekomendasi'] }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $row['rekomendasi'] }}</span>
                                @endif
                            </td>
                            <td>
                                <form action="/admin/tambah-stok/{{ $row['id'] }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    <input type="number" name="jumlah_tambah" class="form-control form-control-sm" style="width: 70px;" min="1" placeholder="+Stok" required>
                                    <button class="btn btn-sm btn-success">Tambah</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TABEL DAFTAR PEMUSTAKA YANG SUDAH MENGISI FORMULIR -->
        <div class="card border-0 shadow">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0">Daftar Pemustaka yang Sudah Mengisi Formulir Peminjaman</h6>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Instansi / Perguruan Tinggi</th>
                            <th>Kategori Buku</th>
                            <th>Jumlah Pinjam</th>
                            <th>Tanggal Pinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarPengisiFormulir as $i => $p)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td>{{ $p->nama_peminjam }}</td>
                            <td>{{ $p->user->email ?? '-' }}</td>
                            <td>{{ $p->no_telp }}</td>
                            <td>{{ $p->instansi }}</td>
                            <td>{{ $p->kategori->kode_kategori }} - {{ $p->kategori->nama_kategori }}</td>
                            <td class="text-center">{{ $p->jumlah_pinjam }}</td>
                            <td class="text-center">{{ $p->tanggal_pinjam }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Belum ada pemustaka yang mengisi formulir peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>