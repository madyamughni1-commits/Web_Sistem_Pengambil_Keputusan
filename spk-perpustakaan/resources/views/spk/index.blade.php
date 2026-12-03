<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Prioritas Koleksi Buku Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4 text-primary font-weight-bold">SPK Penentuan Prioritas Kategori Buku</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Form Tambah Data Dummy -->
        <div class="card mb-4">
            <div class="card-header bg-secondary text-white">Tambah Data Kategori Buku</div>
            <div class="card-body">
                <form action="{{ route('spk.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="frekuensi_peminjaman" class="form-control" placeholder="Frekuensi Peminjaman (C1)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="jumlah_stok" class="form-control" placeholder="Jumlah Stok (C2)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="jumlah_keterlambatan" class="form-control" placeholder="Keterlambatan (C3)" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Kategori & Hasil Perankingan</h4>
            <form action="{{ route('spk.proses') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg">Hitung K-Means & SAW</button>
            </form>
        </div>

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Kategori</th>
                    <th>Frekuensi Peminjaman (C1)</th>
                    <th>Jumlah Stok (C2)</th>
                    <th>Keterlambatan (C3)</th>
                    <th>Cluster (K-Means)</th>
                    <th>Skor Akhir (SAW)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td class="fw-bold text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td>{{ $item->frekuensi_peminjaman }}</td>
                        <td>{{ $item->jumlah_stok }}</td>
                        <td>{{ $item->jumlah_keterlambatan }}</td>
                        <td>
                            @if(is_null($item->cluster))
                                <span class="badge bg-light text-dark border">Belum diproses</span>
                            @else
                                <span class="badge bg-info text-dark">Cluster {{ $item->cluster }}</span>
                            @endif
                        </td>
                        <td><strong>{{ $item->skor_saw ?? '-' }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data kategori. Silakan tambahkan data di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>