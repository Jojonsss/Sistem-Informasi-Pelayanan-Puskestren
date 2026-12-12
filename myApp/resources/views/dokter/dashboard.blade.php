@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
<div class="card">
    <p class="muted" style="font-size:12px;font-weight:700;letter-spacing:.05em;margin-bottom:6px;">DASHBOARD DOKTER</p>
    <h1 style="margin:0 0 8px;">Selamat datang, {{ auth()->user()->name }} 👋</h1>
    <p class="muted">
        Kelola pasien, pemanggilan antrean, pemeriksaan, diagnosis, dan riwayat pelayanan dari satu portal terpadu.
        @if ($dokterProfil)
            <br>Poli bertugas: <strong>{{ $dokterProfil->poli?->nama_poli ?? '-' }}</strong> ({{ $dokterProfil->spesialisasi }})
        @endif
    </p>
</div>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Pasien Terdaftar</div>
        <div class="stat-number">{{ $totalPasien }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Kunjungan Hari Ini</div>
        <div class="stat-number">{{ $kunjunganHariIni }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Menunggu Pelayanan</div>
        <div class="stat-number">{{ $menunggu }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Sedang Diperiksa</div>
        <div class="stat-number">{{ $diperiksa }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Kunjungan Selesai</div>
        <div class="stat-number">{{ $selesai }}</div>
    </div>
</section>

<h2 style="margin-bottom:14px;">Menu Pelayanan</h2>
<section class="menu-grid">
    <a href="{{ route('dokter.pasien') }}" class="menu-card">
        <div class="menu-icon">👥</div>
        <div>
            <h3>Melihat Pasien</h3>
            <p>Cari pasien, filter jenis pasien, tambah/edit data, dan lihat detail riwayat.</p>
            <div class="menu-arrow">Buka daftar pasien →</div>
        </div>
    </a>

    <a href="{{ route('dokter.pemeriksaan') }}" class="menu-card">
        <div class="menu-icon">🩺</div>
        <div>
            <h3>Melakukan Pemeriksaan</h3>
            <p>Panggil antrean pasien dan catat hasil pemeriksaan kunjungan.</p>
            <div class="menu-arrow">Pilih kunjungan →</div>
        </div>
    </a>

    <a href="{{ route('dokter.diagnosis') }}" class="menu-card">
        <div class="menu-icon">📋</div>
        <div>
            <h3>Catat Diagnosis</h3>
            <p>Catat diagnosis, tindakan, dan catatan setelah pemeriksaan selesai.</p>
            <div class="menu-arrow">Catat diagnosis →</div>
        </div>
    </a>

    <a href="{{ route('dokter.riwayat') }}" class="menu-card">
        <div class="menu-icon">🕘</div>
        <div>
            <h3>Riwayat Pasien</h3>
            <p>Lihat seluruh catatan kunjungan, pemeriksaan, dan diagnosis pasien.</p>
            <div class="menu-arrow">Lihat riwayat →</div>
        </div>
    </a>
</section>

<section class="card">
    <div class="page-header" style="margin-bottom:14px;">
        <h2 style="margin:0;">Kunjungan Terbaru</h2>
        <a href="{{ route('dokter.pemeriksaan') }}" class="btn btn-sm">Lihat Semua Antrean →</a>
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjunganTerbaru as $kunjungan)
                <tr>
                    <td>
                        <a href="{{ route('dokter.pasien.detail', $kunjungan->pasien_id) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">
                            {{ $kunjungan->name }}
                        </a>
                    </td>
                    <td>
                        <strong>{{ $kunjungan->nomor_antrian ?? '-' }}</strong>
                        @if ($kunjungan->antrean_status)
                            <div style="margin-top:4px;">
                                <span class="badge badge-{{ $kunjungan->antrean_status }}">{{ ucfirst($kunjungan->antrean_status) }}</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $kunjungan->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->nama_dokter ?? '-' }}</span>
                    </td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->keluhan ?: '-' }}</td>
                    <td><span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span></td>
                    <td>
                        <a href="{{ route('dokter.pemeriksaan') }}#form-{{ $kunjungan->id }}" class="btn btn-info btn-sm">
                            Periksa
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
