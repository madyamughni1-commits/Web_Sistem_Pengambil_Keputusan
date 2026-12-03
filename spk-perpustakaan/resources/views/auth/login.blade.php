<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card shadow-sm border-0" style="max-width: 440px; width: 100%;">
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-0 fw-bold">SPK Prioritas Kategori Buku</h5>
            <small>Masuk atau Buat Akun untuk Melanjutkan</small>
        </div>
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $isRegisterError = $errors->has('email') || $errors->has('password') || old('form_type') === 'register';
            @endphp

            <ul class="nav nav-pills nav-fill mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ !$isRegisterError ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#login-pane" type="button">Masuk</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $isRegisterError ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#register-pane" type="button">Buat Akun</button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Tab Masuk -->
                <div class="tab-pane fade {{ !$isRegisterError ? 'show active' : '' }}" id="login-pane">
                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="login">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('form_type') === 'login' ? old('username') : '' }}" placeholder="Masukkan username Anda" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Masukkan password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('loginPassword', this)">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">Masuk</button>
                    </form>
                </div>

                <!-- Tab Buat Akun -->
                <div class="tab-pane fade {{ $isRegisterError ? 'show active' : '' }}" id="register-pane">
                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <input type="hidden" name="form_type" value="register">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('form_type') === 'register' ? old('username') : '' }}" placeholder="Contoh: andi_nurul" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan email aktif (misal: nama@gmail.com)" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="regPassword" class="form-control" placeholder="Minimal 6 karakter" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regPassword', this)">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="regConfirmPassword" class="form-control" placeholder="Ulangi password di atas" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('regConfirmPassword', this)">
                                    <i class="bi bi-eye-slash"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-semibold">Buat Akun</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>
</html>
