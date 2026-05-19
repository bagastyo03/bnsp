<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Kursus</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f0f4f8;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Left panel ── */
        .login-panel-left {
            flex: 1;
            background: linear-gradient(145deg, #0d1b2a 0%, #1e3a5f 60%, #1d4ed8 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 64px;
            position: relative;
            overflow: hidden;
        }

        .login-panel-left::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(37, 99, 235, .15);
            border-radius: 50%;
            top: -120px;
            right: -120px;
            pointer-events: none;
        }

        .login-panel-left::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(255, 255, 255, .04);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
            pointer-events: none;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 56px;
            position: relative;
            z-index: 1;
        }

        .left-brand-emblem {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: #fff;
            backdrop-filter: blur(8px);
        }

        .left-brand-text strong {
            display: block;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .left-brand-text span {
            color: rgba(255, 255, 255, .5);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .left-headline {
            position: relative;
            z-index: 1;
        }

        .left-headline h1 {
            color: #fff;
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.03em;
            margin-bottom: 16px;
        }

        .left-headline p {
            color: rgba(255, 255, 255, .6);
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 380px;
        }

        .left-features {
            margin-top: 48px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .left-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, .75);
            font-size: 0.875rem;
        }

        .left-feature-item .fi-icon {
            width: 32px;
            height: 32px;
            background: rgba(255, 255, 255, .1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            color: #93c5fd;
            flex-shrink: 0;
        }

        /* ── Right panel (form) ── */
        .login-panel-right {
            width: 480px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 52px;
            box-shadow: -8px 0 40px rgba(0, 0, 0, .08);
        }

        .login-header {
            margin-bottom: 36px;
        }

        .login-header h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.03em;
            margin-bottom: 6px;
        }

        .login-header p {
            color: #64748b;
            font-size: 0.875rem;
        }

        /* Alert */
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.83rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success-msg {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.83rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.95rem;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 10px 13px 10px 38px;
            font-size: 0.875rem;
            font-family: inherit;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-wrap input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .input-wrap input.is-invalid {
            border-color: #dc2626;
        }

        .error-msg {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 4px;
        }

        /* Remember & forgot */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-wrap input[type="checkbox"] {
            accent-color: #2563eb;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .remember-wrap span {
            font-size: 0.82rem;
            color: #475569;
        }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, box-shadow .2s, transform .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .35);
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Footer */
        .login-footer {
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            color: #94a3b8;
            font-size: 0.75rem;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-panel-left {
                display: none;
            }

            .login-panel-right {
                width: 100%;
                padding: 40px 32px;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    <!-- Left decorative panel -->
    <div class="login-panel-left">
        <div class="left-brand">
            <div class="left-brand-emblem">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="left-brand-text">
                <strong>Ujikom Kursus</strong>
                <span>Management System</span>
            </div>
        </div>

        <div class="left-headline">
            <h1>Sistem Manajemen<br>Kursus Terpadu</h1>
            <p>Platform digital untuk mengelola data peserta, jurusan, dan pendaftaran kursus secara efisien dan
                terstruktur.</p>
        </div>

        <div class="left-features">
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-people-fill"></i></div>
                <span>Manajemen data peserta terintegrasi</span>
            </div>
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-book-fill"></i></div>
                <span>Kelola jurusan dan biaya kursus</span>
            </div>
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-shield-check-fill"></i></div>
                <span>Akses berbasis peran (Admin & Peserta)</span>
            </div>
        </div>
    </div>

    <!-- Right form panel -->
    <div class="login-panel-right">
        <div class="login-header">
            <h2>Selamat Datang</h2>
            <p>Silakan masuk dengan akun Anda untuk melanjutkan.</p>
        </div>

        @if(session('success'))
            <div class="alert-success-msg">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->has('email'))
            <div class="alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ $errors->first('email') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-wrap">
                    <input type="checkbox" name="remember" value="1">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk ke Sistem
            </button>

            <div class="form-options" style="margin-top: 20px; justify-content: center; font-size: 0.85rem;">
                Belum memiliki akun? <a href="{{ route('register') }}"
                    style="color: #2563eb; font-weight: 600; text-decoration: none; margin-left: 5px;">Daftar di
                    sini</a>
            </div>
        </form>

        <div class="login-footer">
            &copy; {{ date('Y') }} Ujikom Kursus
        </div>
    </div>
</body>

</html>