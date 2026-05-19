<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Peserta — Sistem Kursus</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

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
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: 45%;
        }

        .login-panel-left::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(37,99,235,.15);
            border-radius: 50%;
            top: -120px; right: -120px;
            pointer-events: none;
        }

        .login-panel-left::after {
            content: '';
            position: absolute;
            width: 350px; height: 350px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            bottom: -80px; left: -80px;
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
            width: 48px; height: 48px;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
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
            color: rgba(255,255,255,.5);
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
            color: rgba(255,255,255,.6);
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
            color: rgba(255,255,255,.75);
            font-size: 0.875rem;
        }

        .left-feature-item .fi-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem;
            color: #93c5fd;
            flex-shrink: 0;
        }

        /* ── Right panel (form) ── */
        .login-panel-right {
            width: 55%;
            margin-left: 45%;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 8%;
            box-shadow: -8px 0 40px rgba(0,0,0,.08);
            min-height: 100vh;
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
        }

        .alert-error ul {
            margin: 0;
            padding-left: 18px;
            margin-top: 6px;
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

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

        .form-label .required {
            color: #dc2626;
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

        .input-wrap input, .input-wrap select, .input-wrap textarea {
            width: 100%;
            font-size: 0.875rem;
            font-family: inherit;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .input-wrap input, .input-wrap select {
            padding: 10px 13px 10px 38px;
        }

        .input-wrap select {
            appearance: none;
        }

        .input-wrap textarea {
            padding: 10px 13px 10px 38px;
            resize: vertical;
            min-height: 80px;
        }

        .input-wrap input:focus, .input-wrap select:focus, .input-wrap textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }

        .input-wrap input.is-invalid { border-color: #dc2626; }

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
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 14px rgba(37,99,235,.35);
            transform: translateY(-1px);
        }

        .btn-login:active { transform: translateY(0); }

        .form-options {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: #64748b;
        }

        .form-options a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }
        
        .form-options a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-panel-left { display: none; }
            .login-panel-right { width: 100%; margin-left: 0; padding: 40px 32px; box-shadow: none; }
            .form-grid { grid-template-columns: 1fr; }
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
            <h1>Mari Bergabung<br>Bersama Kami</h1>
            <p>Tingkatkan keahlian Anda dengan mendaftar di berbagai jurusan kursus yang tersedia di platform kami.</p>
        </div>

        <div class="left-features">
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-journal-check"></i></div>
                <span>Pilih jurusan sesuai minat</span>
            </div>
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-person-badge"></i></div>
                <span>Dapatkan sertifikasi keahlian</span>
            </div>
            <div class="left-feature-item">
                <div class="fi-icon"><i class="bi bi-clock-history"></i></div>
                <span>Akses riwayat pendaftaran kapan saja</span>
            </div>
        </div>
    </div>

    <!-- Right form panel -->
    <div class="login-panel-right">
        <div class="login-header">
            <h2>Daftar Peserta Baru</h2>
            <p>Lengkapi formulir di bawah ini untuk membuat akun.</p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <div style="display:flex; align-items:center; gap:8px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Terdapat kesalahan:</strong>
                </div>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="nm_peserta">Nama Lengkap <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-person"></i>
                        <input type="text" id="nm_peserta" name="nm_peserta" value="{{ old('nm_peserta') }}" placeholder="Sesuai KTP/Ijazah" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="jekel">Jenis Kelamin <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-gender-ambiguous"></i>
                        <select id="jekel" name="jekel" required>
                            <option value="">— Pilih —</option>
                            <option value="L" {{ old('jekel') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jekel') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Gunakan email aktif" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="no_hp">Nomor HP/WA <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-telephone"></i>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 081234..." required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="alamat">Alamat Lengkap <span class="required">*</span></label>
                <div class="input-wrap">
                    <i class="bi bi-geo-alt" style="top: 20px;"></i>
                    <textarea id="alamat" name="alamat" placeholder="Alamat domisili saat ini" required>{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="kd_jurusan">Pilihan Jurusan <span class="required">*</span></label>
                <div class="input-wrap">
                    <i class="bi bi-book"></i>
                    <select id="kd_jurusan" name="kd_jurusan" required>
                        <option value="">— Pilih jurusan yang diminati —</option>
                        @foreach($jurusans as $j)
                            <option value="{{ $j->kd_jurusan }}" {{ old('kd_jurusan') == $j->kd_jurusan ? 'selected' : '' }}>
                                {{ $j->nm_jurusan }} — Rp {{ number_format($j->biaya, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="password">Password <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password <span class="required">*</span></label>
                    <div class="input-wrap">
                        <i class="bi bi-shield-lock"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-person-plus"></i>
                Daftar Sekarang
            </button>
            
            <div class="form-options">
                Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </form>
    </div>
</body>
</html>
