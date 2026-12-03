<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Peminjaman Buku Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">Formulir Peminjaman Buku</h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('user.peminjaman.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap Peminjam</label>
                                <input type="text" name="nama_peminjam" class="form-control" placeholder="Masukkan nama kamu" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori Buku yang Dipinjam</label>
                                <select name="kategori_buku_id" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Kategori Buku --</option>
                                    @foreach($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_kategori }} (Stok Tersedia: {{ $item->jumlah_stok }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Buku Dipinjam</label>
                                <input type="number" name="jumlah_pinjam" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Peminjaman</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Kirim Formulir Peminjaman</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>