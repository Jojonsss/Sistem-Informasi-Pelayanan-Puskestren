@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="card">
    <p class="muted" style="font-size:12px;font-weight:700;letter-spacing:.05em;margin-bottom:6px;">DASHBOARD ADMIN</p>
    <h1 style="margin:0 0 8px;">Selamat datang, {{ auth()->user()->name }} 👋</h1>
    <p class="muted">
        Anda login sebagai <strong>{{ ucfirst(auth()->user()->role) }}</strong>. Kelola pengguna, data master poli & dokter, pasien, kunjungan, antrean, dan laporan dari satu panel terpadu.
    </p>
</div>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pengguna</div>
        <div class="stat-number">{{ $totalUsers }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Pasien</div>
        <div class="stat-number">{{ $totalPasien }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Dokter</div>
        <div class="stat-number">{{ $totalDokter }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Poli Aktif / Total</div>
        <div class="stat-number">{{ $poliAktif }} / {{ $totalPoli }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Kunjungan Hari Ini</div>
        <div class="stat-number">{{ $kunjunganHariIni }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Antrean Menunggu / Dipanggil</div>
        <div class="stat-number">{{ $antreanMenunggu }} / {{ $antreanDipanggil }}</div>
    </div>
</section>

<h2 style="margin-bottom:14px;">Menu Administrasi</h2>
<section class="menu-grid">
    <a href="{{ route('admin.users.index') }}" class="menu-card">
        <div class="menu-icon">👤</div>
        <div>
            <h3>Management Pengguna</h3>
            <p>Tambah, ubah, aktif/nonaktifkan akun Admin, Dokter, dan Pasien.</p>
            <div class="menu-arrow">Kelola pengguna →</div>
        </div>
    </a>

    <a href="{{ route('admin.pasien.index') }}" class="menu-card">
        <div class="menu-icon">🧑‍⚕️</div>
        <div>
            <h3>Kelola Data Pasien</h3>
            <p>Lihat dan perbarui profil santri/umum yang terhubung ke akun pasien.</p>
            <div class="menu-arrow">Kelola pasien →</div>
        </div>
    </a>

    <a href="{{ route('admin.dokter.index') }}" class="menu-card">
        <div class="menu-icon">🩺</div>
        <div>
            <h3>Kelola Data Dokter</h3>
            <p>Atur penugasan poli, spesialisasi, dan nomor SIP dokter aktif.</p>
            <div class="menu-arrow">Kelola dokter →</div>
        </div>
    </a>

    <a href="{{ route('admin.poli.index') }}" class="menu-card">
        <div class="menu-icon">🏥</div>
        <div>
            <h3>Kelola Data Poli</h3>
            <p>Tambah dan atur status poli aktif yang tampil pada pendaftaran pasien.</p>
            <div class="menu-arrow">Kelola poli →</div>
        </div>
    </a>

    <a href="{{ route('admin.kunjungan.index') }}" class="menu-card">
        <div class="menu-icon">📅</div>
        <div>
            <h3>Kelola Data Kunjungan</h3>
            <p>Pantau seluruh kunjungan pasien lintas poli dan dokter.</p>
            <div class="menu-arrow">Kelola kunjungan →</div>
        </div>
    </a>

    <a href="{{ route('admin.antrean.index') }}" class="menu-card">
        <div class="menu-icon">🔔</div>
        <div>
            <h3>Kelola Antrean</h3>
            <p>Panggil antrean dan sinkronkan status pelayanan dengan portal pasien & dokter.</p>
            <div class="menu-arrow">Kelola antrean →</div>
        </div>
    </a>

    <a href="{{ route('admin.laporan.index') }}" class="menu-card">
        <div class="menu-icon">📊</div>
        <div>
            <h3>Lihat Laporan</h3>
            <p>Rekap kunjungan, pelayanan poli, dan riwayat cetak laporan ({{ $totalLaporan }} tercatat).</p>
            <div class="menu-arrow">Lihat laporan →</div>
        </div>
    </a>

    <a href="{{ route('admin.laporan.cetak') }}" class="menu-card">
        <div class="menu-icon">🖨️</div>
        <div>
            <h3>Cetak Laporan</h3>
            <p>Cetak laporan pelayanan Puskestren dan simpan arsip pencetakan.</p>
            <div class="menu-arrow">Cetak laporan →</div>
        </div>
    </a>
</section>

<section class="card">
    <div class="page-header" style="margin-bottom:14px;">
        <h2 style="margin:0;">Kunjungan Terbaru</h2>
        <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-sm">Lihat Semua →</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Pasien</th>
                    <th>Antrean</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjunganTerbaru as $kunjungan)
                <tr>
                    <td><strong>{{ $kunjungan->pasien?->user?->name ?? '-' }}</strong></td>
                    <td><strong>{{ $kunjungan->antrean?->nomor_antrean ?? '-' }}</strong></td>
                    <td>
                        <strong>{{ $kunjungan->poli?->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->dokter?->nama ?? '-' }}</span>
                    </td>
                    <td>{{ $kunjungan->tanggal_kunjungan?->format('d-m-Y') }}</td>
                    <td>{{ $kunjungan->keluhan ?: '-' }}</td>
                    <td><span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
