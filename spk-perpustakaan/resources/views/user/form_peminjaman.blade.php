<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Peminjaman Buku</title>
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

    <nav class="navbar navbar-dark bg-primary px-4 shadow-sm">
        <span class="navbar-brand">Perpustakaan Digital — Portal Peminjam</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <span class="text-white me-3">{{ Auth::user()->name }} ({{ Auth::user()->instansi }})</span>
            <button class="btn btn-sm btn-light">Logout</button>
        </form>
    </nav>

    <div class="container my-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4">
            <!-- KETERSEDIAAN BUKU -->
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">Jumlah Buku Tersedia Saat Ini</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Kategori Buku</th>
                                    <th class="text-center">Tersedia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategori as $k)
                                <tr>
                                    <td>{{ $k->kode_kategori }}</td>
                                    <td>{{ $k->nama_kategori }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $k->stok_tersedia > 25 ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $k->stok_tersedia }} Eksemplar
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- FORMULIR PEMINJAMAN -->
            <div class="col-md-7">
                <div class="card shadow border-0 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Formulir Peminjaman Buku</h6>
                    </div>
                    <div class="card-body">
                        <form action="/kirim-peminjaman" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap Peminjam</label>
                                    <input type="text" name="nama_peminjam" class="form-control" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon</label>
                                    <input type="text" name="no_telp" class="form-control" value="{{ Auth::user()->no_telp }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Instansi / Perguruan Tinggi</label>
                                <input type="text" name="instansi" class="form-control" value="{{ Auth::user()->instansi }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pilih Kategori Buku</label>
                                <select name="kategori_buku_id" class="form-select" required>
                                    <option value="">-- Pilih Kategori Buku --</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}">{{ $k->kode_kategori }} - {{ $k->nama_kategori }} (Tersedia: {{ $k->stok_tersedia }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jumlah Pinjam</label>
                                    <input type="number" name="jumlah_pinjam" class="form-control" min="1" value="1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tanggal Pinjam</label>
                                    <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Kirim Formulir Peminjaman</button>
                        </form>
                    </div>
                </div>

                <!-- RIWAYAT PENGISIAN USER -->
                <div class="card shadow border-0">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">Riwayat Formulir Peminjaman Anda</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori Buku</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Tanggal Pinjam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatUser as $r)
                                    <tr>
                                        <td>{{ $r->kategori->nama_kategori }}</td>
                                        <td class="text-center">{{ $r->jumlah_pinjam }}</td>
                                        <td class="text-center">{{ $r->tanggal_pinjam }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada riwayat peminjaman.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>