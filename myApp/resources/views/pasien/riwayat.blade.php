@extends('layouts.app')

@section('title', 'Riwayat Kunjungan')

@section('content')
<div class="page-header">
    <div>
        <h1>Riwayat Kunjungan</h1>
        <p class="muted">Daftar kunjungan, hasil pemeriksaan dokter, dan diagnosis Anda.</p>
    </div>
    <a href="{{ route('pasien.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>No. Antrean</th>
                    <th>Poli & Dokter</th>
                    <th>Keluhan</th>
                    <th>Hasil Pemeriksaan</th>
                    <th>Diagnosis & Tindakan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->tanggal?->format('d-m-Y') }}</td>
                    <td><strong>{{ $kunjungan->antrean?->nomor_antrean ?? '-' }}</strong></td>
                    <td>
                        <strong>{{ $kunjungan->poli?->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->dokter?->nama ?? '-' }}</span>
                    </td>
                    <td>{{ $kunjungan->keluhan_awal ?: '-' }}</td>
                    <td>
                        {{ $kunjungan->pemeriksaan?->hasil_pemeriksaan ?? 'Belum diperiksa' }}
                        @if ($kunjungan->pemeriksaan?->riwayat_penyakit)
                            <div class="muted" style="font-size:12.5px;margin-top:4px;">
                                Riwayat: {{ $kunjungan->pemeriksaan->riwayat_penyakit }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $kunjungan->diagnosis?->diagnosis ?? 'Belum ada diagnosis' }}</strong>
                        @if ($kunjungan->diagnosis?->tindakan)
                            <div class="muted" style="font-size:12.5px;margin-top:4px;">
                                Tindakan: {{ $kunjungan->diagnosis->tindakan }}
                            </div>
                        @endif
                        @if ($kunjungan->diagnosis?->catatan)
                            <div class="muted" style="font-size:12.5px;margin-top:2px;">
                                Catatan: {{ $kunjungan->diagnosis->catatan }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $kunjungan->status }}">
                            {{ ucfirst($kunjungan->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Belum ada riwayat kunjungan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
