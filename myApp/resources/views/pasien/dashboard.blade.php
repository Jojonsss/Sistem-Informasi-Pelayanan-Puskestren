@extends('layouts.app')

@section('title', 'Dashboard Pasien')

@section('content')
<div class="card">
    <p class="muted" style="font-size:12px;font-weight:700;letter-spacing:.05em;margin-bottom:6px;">DASHBOARD PASIEN</p>
    <h1 style="margin:0 0 8px;">Selamat datang, {{ auth()->user()->nama }} 👋</h1>
    <p class="muted">
        Jenis pasien: <span class="badge badge-{{ $pasien->jenis_pasien }}">{{ ucfirst($pasien->jenis_pasien) }}</span>
        @if ($pasien->no_identitas)
            · No. Identitas: <strong>{{ $pasien->no_identitas }}</strong>
        @endif
    </p>
</div>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Kunjungan</div>
        <div class="stat-number">{{ $totalKunjungan }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Nomor Antrean Aktif</div>
        <div class="stat-number">{{ $antreanAktif ? $antreanAktif->nomor_antrean : '-' }}</div>
    </div>

    <div class="stat-card">
        <div class="stat-label">Status Antrean</div>
        <div style="margin-top:12px;">
            @if ($antreanAktif)
                <span class="badge badge-{{ $antreanAktif->status }}">{{ ucfirst($antreanAktif->status) }}</span>
            @else
                <span class="muted">Tidak ada antrean aktif</span>
            @endif
        </div>
    </div>
</section>

@if ($antreanAktif)
    <div class="card">
        <h2>Antrean Aktif Saat Ini</h2>
        <div class="grid-2">
            <div>
                <p class="muted">Nomor Antrean</p>
                <p style="margin:4px 0 0;font-size:20px;font-weight:700;color:var(--primary);">{{ $antreanAktif->nomor_antrean }}</p>
            </div>
            <div>
                <p class="muted">Poli & Dokter</p>
                <p style="margin:4px 0 0;font-weight:600;">
                    {{ $antreanAktif->kunjungan?->poli?->nama_poli ?? '-' }} — {{ $antreanAktif->kunjungan?->dokter?->nama ?? '-' }}
                </p>
            </div>
            <div>
                <p class="muted">Tanggal Kunjungan</p>
                <p style="margin:4px 0 0;font-weight:600;">{{ $antreanAktif->kunjungan?->tanggal?->format('d-m-Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="muted">Status</p>
                <p style="margin:4px 0 0;"><span class="badge badge-{{ $antreanAktif->status }}">{{ ucfirst($antreanAktif->status) }}</span></p>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-info">
        Kamu belum memiliki antrean aktif. Silakan lakukan pendaftaran kunjungan bila ingin berobat.
    </div>
@endif

@if ($kunjunganTerakhir && ($kunjunganTerakhir->pemeriksaan || $kunjunganTerakhir->diagnosis))
    <div class="card">
        <h2>Ringkasan Pemeriksaan & Diagnosis Terakhir</h2>
        <p class="muted" style="margin-bottom:12px;">
            {{ $kunjunganTerakhir->tanggal?->format('d-m-Y') }} · {{ $kunjunganTerakhir->poli?->nama_poli }} ({{ $kunjunganTerakhir->dokter?->nama }})
        </p>
        <div class="grid-2">
            <div>
                <p class="muted">Hasil Pemeriksaan</p>
                <p style="margin:4px 0 0;">{{ $kunjunganTerakhir->pemeriksaan?->hasil_pemeriksaan ?? 'Belum dicatat' }}</p>
            </div>
            <div>
                <p class="muted">Diagnosis & Tindakan</p>
                <p style="margin:4px 0 0;">
                    <strong>{{ $kunjunganTerakhir->diagnosis?->diagnosis ?? 'Belum dicatat' }}</strong>
                    @if ($kunjunganTerakhir->diagnosis?->tindakan)
                        <br><span class="muted">Tindakan: {{ $kunjunganTerakhir->diagnosis->tindakan }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
@endif

<h2 style="margin-bottom:14px;">Menu Layanan Pasien</h2>
<section class="menu-grid">
    <a href="{{ route('pasien.pendaftaran') }}" class="menu-card">
        <div class="menu-icon">📝</div>
        <div>
            <h3>Pendaftaran Kunjungan</h3>
            <p>Pilih poli aktif, dokter yang bertugas, tanggal kunjungan, dan keluhan awal.</p>
            <div class="menu-arrow">Daftar sekarang →</div>
        </div>
    </a>

    <a href="{{ route('pasien.antrean') }}" class="menu-card">
        <div class="menu-icon">🔔</div>
        <div>
            <h3>Melihat Antrean</h3>
            <p>Pantau nomor antrean secara langsung beserta notifikasi suara dan browser.</p>
            <div class="menu-arrow">Buka antrean →</div>
        </div>
    </a>

    <a href="{{ route('pasien.riwayat') }}" class="menu-card">
        <div class="menu-icon">📋</div>
        <div>
            <h3>Riwayat Pelayanan</h3>
            <p>Lihat riwayat kunjungan, hasil pemeriksaan dokter, dan catatan diagnosis.</p>
            <div class="menu-arrow">Lihat riwayat →</div>
        </div>
    </a>
</section>
@endsection
