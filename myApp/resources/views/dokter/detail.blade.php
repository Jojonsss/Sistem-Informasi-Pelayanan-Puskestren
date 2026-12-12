@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')
<div class="page-header">
    <div>
        <h1>Detail Pasien: {{ $pasien->name }}</h1>
        <p class="muted">Informasi identitas dan riwayat kunjungan lengkap pasien.</p>
    </div>
    <div class="actions">
        <a class="btn btn-info" href="{{ route('dokter.riwayat.cetak', ['mode' => 'pasien', 'pasien_id' => $pasien->id]) }}">
            🖨️ Cetak Riwayat Pasien Ini
        </a>
        <a class="btn btn-secondary" href="{{ route('dokter.pasien') }}">← Kembali ke Daftar Pasien</a>
    </div>
</div>

<section class="card">
    <h2>Informasi Pasien</h2>
    <div class="grid-2">
        <div>
            <div class="muted" style="font-size:13px;">Nomor Rekam Data / ID Pasien</div>
            <div style="font-weight:700;margin-top:4px;">{{ $pasien->id }}</div>
        </div>
        <div>
            <div class="muted" style="font-size:13px;">Jenis Pasien</div>
            <div style="margin-top:4px;">
                <span class="badge badge-{{ $pasien->jenis_pasien }}">{{ ucfirst($pasien->jenis_pasien) }}</span>
            </div>
        </div>
        <div>
            <div class="muted" style="font-size:13px;">Email</div>
            <div style="font-weight:700;margin-top:4px;">{{ $pasien->email ?? '-' }}</div>
        </div>
        <div>
            <div class="muted" style="font-size:13px;">Nomor Identitas</div>
            <div style="font-weight:700;margin-top:4px;">{{ $pasien->no_identitas ?: 'Belum diisi' }}</div>
        </div>
        <div>
            <div class="muted" style="font-size:13px;">Nomor HP</div>
            <div style="font-weight:700;margin-top:4px;">{{ $pasien->no_hp ?: 'Belum diisi' }}</div>
        </div>
        <div>
            <div class="muted" style="font-size:13px;">Alamat</div>
            <div style="font-weight:700;margin-top:4px;">{{ $pasien->alamat ?: 'Belum diisi' }}</div>
        </div>
    </div>
</section>

<section class="card">
    <h2>Riwayat Kunjungan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Antrean</th>
                    <th>Poli & Dokter</th>
                    <th>Keluhan</th>
                    <th>Pemeriksaan & Diagnosis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td><strong>{{ $kunjungan->nomor_antrian ?? '-' }}</strong></td>
                    <td>
                        <strong>{{ $kunjungan->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->nama_dokter ?? '-' }}</span>
                    </td>
                    <td>{{ $kunjungan->keluhan ?: '-' }}</td>
                    <td>
                        <div><strong>Pemeriksaan:</strong> {{ $kunjungan->hasil_pemeriksaan ?: 'Belum diperiksa' }}</div>
                        @if ($kunjungan->riwayat_penyakit)
                            <div class="muted" style="font-size:12.5px;">Riwayat: {{ $kunjungan->riwayat_penyakit }}</div>
                        @endif
                        <div style="margin-top:4px;"><strong>Diagnosis:</strong> {{ $kunjungan->diagnosis ?: 'Belum dicatat' }}</div>
                        @if ($kunjungan->tindakan)
                            <div class="muted" style="font-size:12.5px;">Tindakan: {{ $kunjungan->tindakan }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span>
                    </td>
                    <td>
                        <div class="actions">
                            @if (!in_array($kunjungan->status, ['selesai', 'dibatalkan']))
                                <a href="{{ route('dokter.pemeriksaan') }}#form-{{ $kunjungan->id }}" class="btn btn-info btn-sm">Periksa</a>
                            @endif
                            @if ($kunjungan->hasil_pemeriksaan)
                                <a href="{{ route('dokter.diagnosis') }}#diagnosis-{{ $kunjungan->id }}" class="btn btn-sm">Diagnosis</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Belum ada riwayat kunjungan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
