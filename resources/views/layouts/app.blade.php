<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Sistem Kursus</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 270px;
            /* Navy institutional palette */
            --navy-900: #0d1b2a;
            --navy-800: #1b2d45;
            --navy-700: #1e3a5f;
            --navy-600: #1d4ed8;
            --navy-500: #2563eb;
            --navy-400: #3b82f6;
            --navy-50:  #eff6ff;
            /* Neutrals */
            --gray-50:  #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-500: #64748b;
            --gray-700: #334155;
            --gray-900: #0f172a;
            /* Semantic */
            --success:  #059669;
            --success-bg: #ecfdf5;
            --warning:  #d97706;
            --warning-bg: #fffbeb;
            --danger:   #dc2626;
            --danger-bg:#fef2f2;
            --info:     #0284c7;
            /* UI */
            --bg-page:  #f0f4f8;
            --bg-card:  #ffffff;
            --border:   #e2e8f0;
            --radius:   10px;
            --radius-sm:6px;
            --shadow-xs:0 1px 2px rgba(0,0,0,.06);
            --shadow-sm:0 1px 3px rgba(0,0,0,.1), 0 1px 2px rgba(0,0,0,.06);
            --shadow-md:0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
            --shadow-lg:0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
            --transition: all .2s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-page);
            color: var(--gray-900);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        /* ══════════════════════════════════════
           SIDEBAR
        ══════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy-900);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        /* Subtle top accent line */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--navy-500), #60a5fa);
        }

        /* Brand */
        .sidebar-brand {
            padding: 26px 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .badge-role-admin   { background: rgba(37,99,235,.2);  color: #93c5fd; font-size:.62rem; font-weight:700; padding:2px 8px; border-radius:20px; letter-spacing:.06em; text-transform:uppercase; }
        .badge-role-peserta { background: rgba(16,185,129,.2); color: #6ee7b7; font-size:.62rem; font-weight:700; padding:2px 8px; border-radius:20px; letter-spacing:.06em; text-transform:uppercase; }

        .btn-logout {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 8px 12px;
            background: rgba(239,68,68,.08);
            color: #f87171;
            border: 1px solid rgba(239,68,68,.15);
            border-radius: 6px;
            font-size: 0.78rem; font-weight: 600;
            cursor: pointer; font-family: inherit;
            transition: all .2s ease;
            text-align: left;
            margin-top: 10px;
        }
        .btn-logout:hover { background: rgba(239,68,68,.18); color: #fca5a5; }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-emblem {
            width: 40px; height: 40px;
            background: var(--navy-500);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.15rem;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 0 0 4px rgba(37,99,235,.25);
        }

        .brand-text strong {
            display: block;
            color: #fff;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .brand-text span {
            color: #94a3b8;
            font-size: 0.7rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        /* Nav */
        .sidebar-nav {
            padding: 18px 12px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-section-label {
            color: #475569;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 10px 10px 6px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: var(--radius-sm);
            font-size: 0.845rem;
            font-weight: 500;
            transition: var(--transition);
            margin-bottom: 2px;
        }

        .nav-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.07);
            color: #e2e8f0;
        }

        .nav-link.active {
            background: var(--navy-500);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(37,99,235,.4);
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 16px 22px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-footer-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-footer-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: var(--navy-700);
            display: flex; align-items: center; justify-content: center;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .sidebar-footer-text strong {
            display: block;
            color: #e2e8f0;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .sidebar-footer-text span {
            color: #64748b;
            font-size: 0.68rem;
        }

        /* ══════════════════════════════════════
           MAIN WRAPPER
        ══════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ══════════════════════════════════════
           TOP HEADER
        ══════════════════════════════════════ */
        .top-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-xs);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .sidebar-toggle {
            display: none;
            background: none;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 7px 9px;
            cursor: pointer;
            font-size: 1.1rem;
            color: var(--gray-700);
            transition: var(--transition);
        }
        .sidebar-toggle:hover { background: var(--gray-100); }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .breadcrumb-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.01em;
        }

        .breadcrumb-sep {
            color: var(--gray-300);
            font-size: 0.85rem;
        }

        .breadcrumb-sub {
            font-size: 0.8rem;
            color: var(--gray-500);
            font-weight: 400;
        }

        /* Header Right */
        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-chip {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--gray-100);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.78rem;
            color: var(--gray-500);
            font-weight: 500;
        }

        .header-chip i { font-size: 0.85rem; color: var(--navy-500); }

        .header-user {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--gray-100);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 5px 14px 5px 5px;
            font-size: 0.78rem;
            color: var(--gray-700);
            font-weight: 600;
        }

        .header-user-avatar {
            width: 26px; height: 26px;
            border-radius: 50%;
            background: var(--navy-500);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem;
            color: #fff;
            font-weight: 700;
        }

        .header-role-badge-admin   { background:#dbeafe; color:#1d4ed8; font-size:.65rem; font-weight:700; padding:2px 8px; border-radius:20px; }
        .header-role-badge-peserta { background:#d1fae5; color:#065f46; font-size:.65rem; font-weight:700; padding:2px 8px; border-radius:20px; }

        /* ══════════════════════════════════════
           CONTENT AREA
        ══════════════════════════════════════ */
        .content-area {
            padding: 28px 32px;
            flex: 1;
        }

        /* ══════════════════════════════════════
           CARDS
        ══════════════════════════════════════ */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-xs);
            transition: var(--transition);
        }

        .card-header-custom {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-card);
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .card-header-custom h3 {
            font-size: 0.925rem;
            font-weight: 700;
            color: var(--gray-900);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-header-custom h3 i {
            color: var(--navy-500);
            font-size: 1rem;
        }

        .card-body-custom { padding: 24px; }

        /* ══════════════════════════════════════
           STAT CARDS
        ══════════════════════════════════════ */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            box-shadow: var(--shadow-xs);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
        }

        .stat-card:nth-child(1)::after { background: var(--navy-500); }
        .stat-card:nth-child(2)::after { background: var(--success); }
        .stat-card:nth-child(3)::after { background: var(--warning); }
        .stat-card:nth-child(4)::after { background: var(--info); }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .stat-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .stat-icon {
            width: 40px; height: 40px;
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            line-height: 1;
            color: var(--gray-900);
        }

        .stat-label {
            font-size: 0.77rem;
            color: var(--gray-500);
            margin-top: 5px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* ══════════════════════════════════════
           TABLE
        ══════════════════════════════════════ */
        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: var(--gray-50);
            color: var(--gray-500);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            padding: 11px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            white-space: nowrap;
        }

        tbody td {
            padding: 13px 16px;
            font-size: 0.855rem;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }

        tbody tr { transition: background .15s ease; }
        tbody tr:hover { background: #f8faff; }
        tbody tr:last-child td { border-bottom: none; }

        /* ══════════════════════════════════════
           BUTTONS
        ══════════════════════════════════════ */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            font-size: 0.82rem;
            font-weight: 600;
            border: 1px solid transparent;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            white-space: nowrap;
            font-family: inherit;
            line-height: 1;
        }

        .btn-primary {
            background: var(--navy-500);
            color: #fff;
            border-color: var(--navy-600);
        }
        .btn-primary:hover {
            background: var(--navy-600);
            box-shadow: 0 4px 12px rgba(37,99,235,.35);
            transform: translateY(-1px);
            color: #fff;
        }

        .btn-success { background: var(--success); color: #fff; border-color: #047857; }
        .btn-success:hover { background: #047857; color: #fff; }

        .btn-warning { background: var(--warning-bg); color: #92400e; border-color: #fde68a; }
        .btn-warning:hover { background: #fde68a; }

        .btn-danger { background: var(--danger-bg); color: #991b1b; border-color: #fecaca; }
        .btn-danger:hover { background: #fecaca; }

        .btn-secondary {
            background: var(--bg-card);
            color: var(--gray-700);
            border-color: var(--border);
        }
        .btn-secondary:hover { background: var(--gray-100); color: var(--gray-900); }

        .btn-sm { padding: 5px 12px; font-size: 0.76rem; }
        .btn-icon { padding: 6px 9px; }

        /* ══════════════════════════════════════
           BADGES
        ══════════════════════════════════════ */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            font-size: 0.7rem;
            font-weight: 700;
            border-radius: 20px;
            letter-spacing: 0.02em;
        }

        .badge-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            display: inline-block;
            flex-shrink: 0;
        }

        .badge-aktif  { background: #dbeafe; color: #1d4ed8; }
        .badge-aktif .badge-dot { background: #2563eb; }

        .badge-selesai { background: var(--success-bg); color: var(--success); }
        .badge-selesai .badge-dot { background: var(--success); }

        .badge-batal  { background: var(--danger-bg); color: var(--danger); }
        .badge-batal .badge-dot { background: var(--danger); }

        .badge-laki   { background: #dbeafe; color: #1e40af; }
        .badge-laki .badge-dot { background: #3b82f6; }

        .badge-perempuan { background: #fce7f3; color: #be185d; }
        .badge-perempuan .badge-dot { background: #ec4899; }

        /* ══════════════════════════════════════
           FORMS
        ══════════════════════════════════════ */
        .form-group { margin-bottom: 18px; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 6px;
            letter-spacing: 0.01em;
        }

        .form-label .required {
            color: var(--danger);
            margin-left: 2px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 9px 13px;
            font-size: 0.875rem;
            font-family: inherit;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-card);
            color: var(--gray-900);
            transition: var(--transition);
            outline: none;
        }

        .form-control::placeholder { color: var(--gray-300); }

        .form-control:focus, .form-select:focus {
            border-color: var(--navy-500);
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        textarea.form-control { resize: vertical; min-height: 100px; }

        /* ══════════════════════════════════════
           ALERTS
        ══════════════════════════════════════ */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            font-size: 0.845rem;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: slideIn .3s ease;
        }

        .alert i { flex-shrink: 0; margin-top: 1px; }

        .alert-success {
            background: var(--success-bg);
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger {
            background: var(--danger-bg);
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-danger ul { margin: 0; padding-left: 16px; }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ══════════════════════════════════════
           SEARCH BOX
        ══════════════════════════════════════ */
        .search-box {
            position: relative;
            max-width: 300px;
        }

        .search-box input { padding-left: 38px; }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-500);
            font-size: 0.85rem;
            pointer-events: none;
        }

        /* ══════════════════════════════════════
           EMPTY STATE
        ══════════════════════════════════════ */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--gray-500);
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 12px;
            opacity: 0.3;
            display: block;
        }

        .empty-state p { font-size: 0.875rem; }
        .empty-state a { color: var(--navy-500); font-weight: 600; }

        /* Code chip */
        .code-chip {
            background: var(--gray-100);
            color: var(--gray-700);
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.78rem;
            font-family: 'Courier New', monospace;
            border: 1px solid var(--border);
        }

        /* Helpers */
        .d-inline  { display: inline; }
        .d-flex    { display: flex; }
        .align-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-8  { gap: 8px; }
        .gap-12 { gap: 12px; }
        .mb-0   { margin-bottom: 0; }
        .mt-4   { margin-top: 16px; }
        .fw-600 { font-weight: 600; }
        .text-muted { color: var(--gray-500); }

        /* ══════════════════════════════════════
           OVERLAY (mobile)
        ══════════════════════════════════════ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            z-index: 150;
            backdrop-filter: blur(2px);
        }

        /* ══════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════ */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .main-wrapper { margin-left: 0; }
            .sidebar-toggle { display: flex; }
            .content-area { padding: 20px 16px; }
            .top-header { padding: 0 16px; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .breadcrumb-sub { display: none; }
        }
    </style>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            @php
                $homeRoute = auth()->check() && auth()->user()->isAdmin() ? route('home') : route('peserta.dashboard');
            @endphp
            <a class="brand-logo" href="{{ $homeRoute }}">
                <div class="brand-emblem">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div class="brand-text">
                    <strong>Ujikom Kursus</strong>
                    <span>Management System</span>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="nav-section-label">Menu Admin</div>

                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>

                    <a href="{{ route('peserta.index') }}"
                       class="nav-link {{ request()->routeIs('peserta.index','peserta.create','peserta.edit','peserta.show','peserta.store','peserta.update','peserta.destroy') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Data Peserta
                    </a>

                    <a href="{{ route('jurusan.index') }}"
                       class="nav-link {{ request()->routeIs('jurusan.*') ? 'active' : '' }}">
                        <i class="bi bi-book-fill"></i> Data Jurusan
                    </a>

                    <a href="{{ route('pendaftaran.index') }}"
                       class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-plus"></i> Pendaftaran
                    </a>

                    <a href="{{ route('users.index') }}"
                       class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i> Kelola Akun
                    </a>

                @elseif(auth()->user()->isPeserta())
                    <div class="nav-section-label">Menu Saya</div>

                    <a href="{{ route('peserta.dashboard') }}"
                       class="nav-link {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>
                @endif
            @endauth
        </nav>

        <div class="sidebar-footer">
            @auth
            <div class="sidebar-footer-info">
                <div class="sidebar-footer-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <div class="sidebar-footer-text">
                    <strong>{{ auth()->user()->name }}</strong>
                    @if(auth()->user()->isAdmin())
                        <span class="badge-role-admin">Admin</span>
                    @else
                        <span class="badge-role-peserta">Peserta</span>
                    @endif
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
            @endauth
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="top-header">
            <div class="header-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div class="breadcrumb-nav">
                    <span class="breadcrumb-title">@yield('title', 'Dashboard')</span>
                    <span class="breadcrumb-sep">/</span>
                    <span class="breadcrumb-sub">@yield('subtitle', 'Selamat datang di sistem manajemen kursus')</span>
                </div>
            </div>
            <div class="header-right">
                <div class="header-chip">
                    <i class="bi bi-calendar3"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
                @auth
                <div class="header-user">
                    <div class="header-user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    {{ auth()->user()->name }}
                    @if(auth()->user()->isAdmin())
                        <span class="header-role-badge-admin">Admin</span>
                    @else
                        <span class="header-role-badge-peserta">Peserta</span>
                    @endif
                </div>
                @endauth
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
</body>
</html>
