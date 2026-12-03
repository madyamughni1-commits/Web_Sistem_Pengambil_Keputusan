<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Perpustakaan</title>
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
            background-color: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(5px);
        }
    </style>
</head>
<body class="d-flex align-items-center py-4" style="min-height: 100vh;">
    <video autoplay muted loop playsinline class="bg-video">
        <source src="{{ asset('bg.mp4') }}" type="video/mp4">
    </video>
    <div class="bg-overlay"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h5 class="mb-0">Login Sistem Perpustakaan</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif

                        <form action="/login" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Masukkan alamat email">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <span class="text-muted small">Belum memiliki akun peminjam?</span><br>
                            <a href="/register" class="btn btn-outline-primary btn-sm mt-2 w-100">Daftar Akun Peminjam Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>