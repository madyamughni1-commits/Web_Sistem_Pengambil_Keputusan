<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Peminjaman Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4 px-3">
    <div class="container" style="max-width: 600px;">
        <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-3 rounded shadow-sm">
            <div>
                <small class="text-muted d-block">Login sebagai Peminjam:</small>
                <strong>{{ Auth::user()->username ?? Auth::user()->name }}</strong>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Keluar (Logout)</button>
            </form>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white text-center py-3">
                <h5 class="mb-0 fw-bold">Formulir Peminjaman Buku</h5>
            </div>
            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peminjaman.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap Peminjam</label>
                        <input type="text" name="nama_peminjam" class="form-control" value="{{ old('nama_peminjam', Auth::user()->username ?? Auth::user()->name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp') }}" placeholder="Contoh: 081234567890" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asal Instansi / Fakultas</label>
                        <input type="text" name="instansi" class="form-control" value="{{ old('instansi') }}" placeholder="Contoh: Universitas Negeri Makassar" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori Buku yang Dipinjam</label>
                        <select name="kategori_buku_id" class="form-select" required>
                            <option value="">-- Pilih Kategori Buku --</option>
                            @foreach ($kategori as $item)
                                @php
                                    $stokTersedia = $item->stok ?? $item->jumlah_stok ?? $item->stok_tersedia ?? 0;
                                @endphp
                                <option value="{{ $item->id }}" {{ $stokTersedia <= 0 ? 'disabled' : '' }}>
                                    {{ $item->nama_kategori }} (Stok Tersedia: {{ $stokTersedia }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Buku Dipinjam</label>
                        <input type="number" name="jumlah_pinjam" class="form-control" value="1" min="1" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tanggal Peminjaman</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-semibold">Kirim Formulir Peminjaman</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
