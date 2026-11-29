<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kedai Makanan XOXO</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @php
        // Cek gambar background yang tersedia
        $bgPath = null;
        $bgCandidates = [
            'images/bg-xoxo.jpeg',
            'images/bg-xoxo.jpg',
            'images/bg-xoxo.png',
            'bg-xoxo.jpeg',
            'bg-xoxo.jpg',
            'bg-xoxo.png'
        ];
        foreach ($bgCandidates as $candidate) {
            if (file_exists(public_path($candidate)) && filesize(public_path($candidate)) > 0) {
                $bgPath = asset($candidate);
                break;
            }
        }
        // Fallback jika file lokal belum tersalin dengan benar
        if (!$bgPath) {
            $bgPath = 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?q=80&w=1600&auto=format&fit=crop';
        }

        // Cek logo yang tersedia
        $logoPath = null;
        $logoCandidates = [
            'images/logo-xoxo.jpeg',
            'images/logo-xoxo.jpg',
            'images/logo-xoxo.png',
            'logo-xoxo.jpeg',
            'logo-xoxo.jpg',
            'logo-xoxo.png'
        ];
        foreach ($logoCandidates as $candidate) {
            if (file_exists(public_path($candidate)) && filesize(public_path($candidate)) > 0) {
                $logoPath = asset($candidate);
                break;
            }
        }
    @endphp

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            margin: 0;
            background: linear-gradient(rgba(15, 23, 42, 0.55), rgba(15, 23, 42, 0.55)),
                    url("{{ asset('images/bg-xoxo.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 28px;
            padding: 36px 32px;
            box-shadow: 0 25px 50px -10px rgba(0, 0, 0, 0.5);
        }

        .logo-wrapper {
            margin-bottom: 12px;
        }

        .logo-img {
            max-width: 130px;
            height: auto;
            object-fit: contain;
            filter: drop-shadow(0 4px 6px rgba(225, 29, 72, 0.15));
        }

        .brand-badge {
            display: inline-block;
            background: #ffe4e6;
            color: #e11d48;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #e11d48;
            box-shadow: 0 0 0 4px rgba(225, 29, 72, 0.15);
        }

        .btn-brand {
            background-color: #e11d48;
            color: white;
            font-weight: 600;
            border-radius: 12px;
            padding: 13px;
            border: none;
            transition: all 0.25s ease;
            box-shadow: 0 8px 18px rgba(225, 29, 72, 0.35);
        }

        .btn-brand:hover {
            background-color: #be123c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px rgba(225, 29, 72, 0.45);
        }

        .btn-brand:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="logo-wrapper">
            @if($logoPath)
                <img src="{{ $logoPath }}" alt="Logo Kedai Makanan XOXO" class="logo-img">
            @else
                <span class="fs-1">🍽️</span>
            @endif
        </div>

        <span class="brand-badge">KEDAI MAKANAN XOXO</span>
        <h4 class="fw-bold text-dark mt-1 mb-1">Sistem Pengelolaan</h4>
        <p class="text-muted small">Silakan masuk menggunakan akun kasir atau admin</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show small rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@xoxo.com" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
            </div>
        </div>

        <button type="submit" class="btn btn-brand w-100">Masuk ke Sistem</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>