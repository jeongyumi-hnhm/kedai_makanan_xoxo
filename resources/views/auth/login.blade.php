<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Sistem — Kedai Makanan XOXO</title>

    <!-- Google Fonts: Space Grotesk & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --xoxo-bg: #F9FAFF;
            --xoxo-surface: #FFFFFF;
            --xoxo-ink: #14162E;
            --xoxo-muted: #646A8A;
            --xoxo-pink: #FF4D8D;
            --xoxo-pink-dark: #E12D70;
            --xoxo-pink-soft: #FFE6F0;
            --xoxo-blue: #2563EB;
            --xoxo-blue-soft: #E0F2FE;
            --xoxo-border: #14162E;
            --shadow-pop: 6px 6px 0px #14162E;
            --shadow-pop-sm: 3px 3px 0px #14162E;
        }

        body {
            background-color: var(--xoxo-bg);
            background-image:
                radial-gradient(at 10% 10%, rgba(255, 77, 141, 0.22) 0px, transparent 50%),
                radial-gradient(at 90% 90%, rgba(56, 189, 248, 0.25) 0px, transparent 50%),
                radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 22px 22px;
            color: var(--xoxo-ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        h1, h2, h3, .brand-font {
            font-family: 'Space Grotesk', sans-serif;
            letter-spacing: -0.03em;
        }

        .login-bento {
            width: 100%;
            max-width: 920px;
            background: var(--xoxo-surface);
            border: 2.5px solid var(--xoxo-border);
            border-radius: 28px;
            box-shadow: var(--shadow-pop);
            overflow: hidden;
        }

        .login-visual-side {
            background: linear-gradient(145deg, #FF4D8D 0%, #A855F7 50%, #2563EB 100%);
            color: #FFFFFF;
            padding: 40px 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-visual-side::after {
            content: "XOXO";
            position: absolute;
            right: -18px;
            bottom: -24px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 7rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.14);
            pointer-events: none;
            line-height: 1;
        }

        .brand-pill {
            background: #FFFFFF;
            color: var(--xoxo-ink);
            border: 2px solid var(--xoxo-border);
            box-shadow: var(--shadow-pop-sm);
            border-radius: 999px;
            padding: 6px 16px;
            font-weight: 800;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
        }

        .feature-chip {
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            border-radius: 16px;
            padding: 12px 14px;
            font-size: 0.84rem;
            font-weight: 600;
        }

        .login-form-side {
            padding: 40px 36px;
            background: #FFFFFF;
        }

        @media (max-width: 767px) {
            .login-form-side {
                padding: 28px 22px;
            }
        }

        .xoxo-input {
            border: 2px solid var(--xoxo-border);
            border-radius: 14px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.15s ease;
        }

        .xoxo-input:focus {
            border-color: var(--xoxo-pink);
            box-shadow: 3px 3px 0px var(--xoxo-pink);
            outline: none;
        }

        .btn-login-xoxo {
            background: linear-gradient(135deg, var(--xoxo-pink) 0%, var(--xoxo-blue) 100%);
            color: #FFFFFF;
            border: 2.5px solid var(--xoxo-border);
            border-radius: 999px;
            box-shadow: var(--shadow-pop-sm);
            font-weight: 800;
            font-size: 1rem;
            padding: 13px 24px;
            width: 100%;
            transition: all 0.15s ease;
        }

        .btn-login-xoxo:hover {
            color: #FFFFFF;
            opacity: 0.95;
            transform: translate(-1px, -1px);
        }

        .btn-login-xoxo:active {
            transform: translate(2px, 2px);
            box-shadow: none;
        }
    </style>
</head>
<body>

<div class="login-bento">
    <div class="row g-0">
        <!-- Kolom Kiri: Branding Pink-Biru -->
        <div class="col-md-5 login-visual-side">
            <div>
                <div class="brand-pill brand-font mb-4">
                    <i class="bi bi-heart-fill text-danger"></i> KEDAI XOXO
                </div>
                <h2 class="fw-bolder mb-3">Kelola Order & Kasir Jadi Sat-Set! ⚡</h2>
                <p class="small opacity-95 mb-4">
                    Sistem pemesanan QR Meja, verifikasi pembayaran DANA & Tunai, serta rekap laporan harian Kedai Makanan XOXO.
                </p>
            </div>

            <div class="d-flex flex-column gap-2 position-relative z-1">
                <div class="feature-chip">
                    <i class="bi bi-qr-code-scan me-2"></i> Self-Order Pelanggan via QR Meja
                </div>
                <div class="feature-chip">
                    <i class="bi bi-wallet2 me-2"></i> Verifikasi Tunai & DANA Instan
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="col-md-7 login-form-side d-flex flex-column justify-content-center">
            <div class="mb-4">
                <span class="badge rounded-pill px-3 py-2 fw-bold mb-2 border border-dark" style="background: var(--xoxo-blue-soft); color: var(--xoxo-blue);">
                    👋 Staff & Admin Portal
                </span>
                <h3 class="fw-bolder mb-1">Selamat Datang Kembali!</h3>
                <p class="text-muted small mb-0">Masuk menggunakan akun Admin atau Kasir yang terdaftar.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger border-2 border-dark rounded-4 small fw-bold mb-3">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-2 border-dark rounded-4 small fw-bold mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Alamat Email *</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control xoxo-input"
                           placeholder="admin@kedaixoxo.com"
                           required
                           autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-bold">Kata Sandi *</label>
                    <div class="position-relative">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control xoxo-input pe-5"
                               placeholder="••••••••"
                               required>
                        <button type="button"
                                onclick="togglePassword()"
                                class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-dark text-decoration-none pe-3"
                                title="Lihat/Sembunyikan Password">
                            <i class="bi bi-eye-fill" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input border-2 border-dark" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small fw-semibold" for="remember">
                            Ingat sesi saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-login-xoxo">
                    Masuk ke Dashboard <i class="bi bi-arrow-right-circle-fill ms-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('bi-eye-fill', 'bi-eye-slash-fill');
        } else {
            pwd.type = 'password';
            icon.classList.replace('bi-eye-slash-fill', 'bi-eye-fill');
        }
    }
</script>
</body>
</html>