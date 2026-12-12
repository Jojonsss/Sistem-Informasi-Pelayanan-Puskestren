<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Puskestren') — Sistem Informasi Pelayanan Puskestren</title>
    <style>
        :root {
            --primary: #047857;
            --primary-dark: #065f46;
            --primary-light: #10b981;
            --primary-soft: #ecfdf5;
            --bg: #f4f7f6;
            --surface: #ffffff;
            --text: #19352e;
            --muted: #64746d;
            --border: #e2ebe6;
            --blue: #2563eb;
            --amber: #d97706;
            --red: #dc2626;
            --slate: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .topbar {
            background: linear-gradient(120deg, var(--primary), var(--primary-light));
            color: #ffffff;
            padding: 16px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.2);
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: bold;
        }

        .brand-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .brand-sub {
            margin: 0;
            font-size: 13px;
            opacity: 0.9;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 14px;
        }

        .role-tag {
            background: rgba(255, 255, 255, 0.25);
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .btn-logout {
            border: 0;
            padding: 9px 15px;
            border-radius: 9px;
            background: #ffffff;
            color: var(--primary);
            cursor: pointer;
            font-weight: 700;
            font-size: 13px;
            transition: opacity 0.15s;
        }

        .btn-logout:hover {
            opacity: 0.92;
        }

        .subnav-wrap {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 5%;
        }

        .subnav {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 6px;
            overflow-x: auto;
            padding: 10px 0;
        }

        .subnav a {
            text-decoration: none;
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.15s;
        }

        .subnav a:hover {
            background: var(--primary-soft);
            color: var(--primary);
        }

        .subnav a.active {
            background: var(--primary);
            color: #ffffff;
        }

        .main-container {
            max-width: 1240px;
            margin: 28px auto;
            padding: 0 20px 40px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .page-header h1 {
            margin: 0 0 4px;
            font-size: 24px;
        }

        .muted {
            color: var(--muted);
            margin: 0;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 6px 24px rgba(18, 53, 43, 0.05);
            margin-bottom: 22px;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 14px;
            font-size: 18px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 18px 20px;
            box-shadow: 0 6px 20px rgba(18, 53, 43, 0.04);
        }

        .stat-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 700;
            margin-top: 8px;
            color: var(--primary-dark);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .menu-card {
            display: flex;
            gap: 15px;
            align-items: flex-start;
            background: var(--surface);
            padding: 20px;
            border-radius: 16px;
            text-decoration: none;
            color: inherit;
            border: 1px solid var(--border);
            transition: 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary-light);
            box-shadow: 0 10px 24px rgba(4, 120, 87, 0.1);
        }

        .menu-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #dcfce7;
            font-size: 22px;
            flex-shrink: 0;
        }

        .menu-card h3 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .menu-card p {
            margin: 0;
            color: var(--muted);
            font-size: 13.5px;
        }

        .menu-arrow {
            color: var(--primary);
            font-weight: 700;
            font-size: 13px;
            margin-top: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border: 0;
            border-radius: 8px;
            background: var(--primary);
            color: #ffffff;
            text-decoration: none;
            cursor: pointer;
            font-size: 13.5px;
            font-weight: 600;
            font-family: inherit;
            transition: opacity 0.15s;
        }

        .btn:hover {
            opacity: 0.92;
        }

        .btn-sm {
            padding: 6px 11px;
            font-size: 12.5px;
        }

        .btn-secondary { background: var(--slate); }
        .btn-info { background: var(--blue); }
        .btn-warning { background: var(--amber); }
        .btn-danger { background: var(--red); }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: end;
            margin-bottom: 18px;
        }

        .filters .filter-field {
            min-width: 180px;
            flex: 1;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 13px 11px;
            text-align: left;
            border-bottom: 1px solid #edf1ef;
            vertical-align: top;
            font-size: 14px;
        }

        th {
            background: #f0f8f4;
            color: #42584f;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #e5e7eb;
            color: #374151;
        }

        .badge-aktif, .badge-selesai, .badge-santri {
            background: #dcfce7;
            color: #166534;
        }

        .badge-menunggu, .badge-umum {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-dipanggil {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-diperiksa, .badge-dilayani {
            background: #e0e7ff;
            color: #3730a3;
        }

        .badge-nonaktif, .badge-dibatalkan {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-info {
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
        }

        .alert ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label, .filter-field label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 13.5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d5e0da;
            border-radius: 8px;
            font: inherit;
            font-size: 14px;
            background: #ffffff;
            color: var(--text);
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid rgba(16, 185, 129, 0.25);
            border-color: var(--primary-light);
        }

        textarea {
            resize: vertical;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            background: rgba(15, 23, 42, 0.55);
            padding: 20px;
            overflow-y: auto;
        }

        .modal-content {
            max-width: 620px;
            margin: 30px auto;
            background: var(--surface);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
        }

        .empty-state {
            text-align: center;
            padding: 28px;
            color: var(--muted);
        }

        .pagination {
            margin-top: 18px;
        }

        .pagination nav {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .pagination svg {
            width: 16px;
            height: 16px;
            vertical-align: middle;
        }

        .pagination a, .pagination span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            color: var(--text);
        }

        @media (max-width: 720px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
            .card {
                padding: 18px;
            }
            .main-container {
                padding: 0 12px 30px;
            }
        }

        @media print {
            .topbar, .subnav-wrap, .no-print, .pagination, .aksi-column {
                display: none !important;
            }
            body {
                background: #ffffff;
            }
            .main-container {
                max-width: none;
                margin: 0;
                padding: 0;
            }
            .card {
                box-shadow: none;
                border: none;
                padding: 0;
            }
            th, td {
                border: 1px solid #cbd5e1;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
<header class="topbar no-print">
    @php
        $homeRoute = match (auth()->user()->role) {
            'admin' => route('admin.dashboard'),
            'dokter' => route('dokter.dashboard'),
            'pasien' => route('pasien.dashboard'),
            default => url('/'),
        };
    @endphp
    <a href="{{ $homeRoute }}" class="brand">
        <div class="brand-icon">✚</div>
        <div>
            <div class="brand-title">Puskestren</div>
            <div class="brand-sub">Sistem Informasi Pelayanan Puskestren</div>
        </div>
    </a>

    <div class="topbar-right">
        <div class="user-pill">
            <span>{{ auth()->user()->name }}</span>
            <span class="role-tag">{{ ucfirst(auth()->user()->role) }}</span>
        </div>

        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn-logout">Keluar ↗</button>
        </form>
    </div>
</header>

<div class="subnav-wrap no-print">
    <nav class="subnav" aria-label="Navigasi Utama">
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Pengguna</a>
            <a href="{{ route('admin.pasien.index') }}" class="{{ request()->routeIs('admin.pasien.*') ? 'active' : '' }}">Data Pasien</a>
            <a href="{{ route('admin.dokter.index') }}" class="{{ request()->routeIs('admin.dokter.*') ? 'active' : '' }}">Data Dokter</a>
            <a href="{{ route('admin.poli.index') }}" class="{{ request()->routeIs('admin.poli.*') ? 'active' : '' }}">Data Poli</a>
            <a href="{{ route('admin.kunjungan.index') }}" class="{{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}">Data Kunjungan</a>
            <a href="{{ route('admin.antrean.index') }}" class="{{ request()->routeIs('admin.antrean.*') ? 'active' : '' }}">Antrean</a>
            <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">Laporan</a>
        @elseif (auth()->user()->role === 'dokter')
            <a href="{{ route('dokter.dashboard') }}" class="{{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('dokter.pasien') }}" class="{{ request()->routeIs('dokter.pasien*') ? 'active' : '' }}">Data Pasien</a>
            <a href="{{ route('dokter.pemeriksaan') }}" class="{{ request()->routeIs('dokter.pemeriksaan*') ? 'active' : '' }}">Pemeriksaan</a>
            <a href="{{ route('dokter.diagnosis') }}" class="{{ request()->routeIs('dokter.diagnosis*') ? 'active' : '' }}">Diagnosis</a>
            <a href="{{ route('dokter.riwayat') }}" class="{{ request()->routeIs('dokter.riwayat*') ? 'active' : '' }}">Riwayat Pasien</a>
        @elseif (auth()->user()->role === 'pasien')
            <a href="{{ route('pasien.dashboard') }}" class="{{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('pasien.pendaftaran') }}" class="{{ request()->routeIs('pasien.pendaftaran*') ? 'active' : '' }}">Pendaftaran Kunjungan</a>
            <a href="{{ route('pasien.antrean') }}" class="{{ request()->routeIs('pasien.antrean*') ? 'active' : '' }}">Antrean Saya</a>
            <a href="{{ route('pasien.riwayat') }}" class="{{ request()->routeIs('pasien.riwayat*') ? 'active' : '' }}">Riwayat Pelayanan</a>
        @endif
    </nav>
</div>
@endauth

<main class="main-container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

@stack('scripts')
</body>
</html>
