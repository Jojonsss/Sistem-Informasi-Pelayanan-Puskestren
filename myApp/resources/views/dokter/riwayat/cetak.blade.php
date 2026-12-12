@extends('layouts.app')

@section('title', $mode === 'pasien' ? 'Cetak Riwayat Per Pasien' : 'Cetak Riwayat Bulanan')

@section('content')
<div class="page-header no-print">
    <div>
        <h1>
            {{ $mode === 'pasien' ? 'Cetak Riwayat Per 1 Pasien' : 'Cetak Riwayat Semua Pasien (Per Bulan)' }}
        </h1>
        <p class="muted">Pratinjau dokumen siap cetak untuk rekam riwayat pelayanan pasien.</p>
    </div>

    <div class="actions">
        <button type="button" class="btn btn-info" onclick="window.print()">🖨️ Print Sekarang</button>
        <a href="{{ route('dokter.riwayat') }}" class="btn btn-secondary">← Kembali ke Riwayat</a>
    </div>
</div>

<div class="card">
    <div style="border-bottom:2px solid var(--primary);padding-bottom:14px;margin-bottom:18px;">
        <h2 style="margin:0 0 6px;color:var(--primary);">
            ✚ PUSKESTREN — {{ $mode === 'pasien' ? 'RIWAYAT PELAYANAN MEDIS PASIEN' : 'REKAP RIWAYAT PASIEN BULANAN' }}
        </h2>
        <p class="muted" style="font-size:13.5px;">
            Periode / Cakupan: <strong>{{ $periodeLabel }}</strong> ·
            Dicetak oleh: <strong>{{ $dicetakOleh }}</strong> ·
            Tanggal Cetak: <strong>{{ now()->format('d-m-Y H:i') }}</strong>
        </p>
    </div>

    @if ($mode === 'pasien' && $pasienDetail)
        <div style="background:#f8fafc;border:1px solid var(--border);border-radius:10px;padding:14px 16px;margin-bottom:18px;">
            <div class="grid-2">
                <div><strong>Nama Pasien:</strong> {{ $pasienDetail->name }}</div>
                <div><strong>Jenis Pasien:</strong> {{ ucfirst($pasienDetail->jenis_pasien) }}</div>
                <div><strong>No. Identitas:</strong> {{ $pasienDetail->no_identitas ?: '-' }}</div>
                <div><strong>No. HP:</strong> {{ $pasienDetail->no_hp ?: '-' }}</div>
                <div><strong>Email:</strong> {{ $pasienDetail->email ?: '-' }}</div>
                <div><strong>Alamat:</strong> {{ $pasienDetail->alamat ?: '-' }}</div>
            </div>
        </div>
    @else
        <section class="stats-grid" style="margin-bottom:18px;">
            <div class="stat-card">
                <div class="stat-label">Total Kunjungan Bulan Ini</div>
                <div class="stat-number">{{ $riwayat->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Jumlah Pasien Unik</div>
                <div class="stat-number">{{ $riwayat->pluck('pasien_id')->unique()->count() }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Kunjungan Selesai</div>
                <div class="stat-number">{{ $riwayat->where('status', 'selesai')->count() }}</div>
            </div>
        </section>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    @if ($mode !== 'pasien')
                        <th>Pasien</th>
                    @endif
                    <th>Antrean & Poli</th>
                    <th>Dokter</th>
                    <th>Keluhan</th>
                    <th>Hasil Pemeriksaan</th>
                    <th>Diagnosis & Tindakan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($riwayat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tanggal_kunjungan }}</td>
                    @if ($mode !== 'pasien')
                        <td>
                            <strong>{{ $item->name }}</strong>
                            @if ($item->no_identitas)
                                <br><span class="muted" style="font-size:12px;">{{ $item->no_identitas }}</span>
                            @endif
                        </td>
                    @endif
                    <td>
                        <strong>{{ $item->nomor_antrian ?? '-' }}</strong><br>
                        <span class="muted">{{ $item->nama_poli ?? '-' }}</span>
                    </td>
                    <td>{{ $item->nama_dokter ?? '-' }}</td>
                    <td>{{ $item->keluhan ?: '-' }}</td>
                    <td>
                        {{ $item->hasil_pemeriksaan ?: '-' }}
                        @if ($item->riwayat_penyakit)
                            <div class="muted" style="font-size:12px;margin-top:4px;">Riwayat: {{ $item->riwayat_penyakit }}</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $item->diagnosis ?: '-' }}</strong>
                        @if ($item->tindakan)
                            <div class="muted" style="font-size:12px;margin-top:4px;">Tindakan: {{ $item->tindakan }}</div>
                        @endif
                        @if ($item->catatan)
                            <div class="muted" style="font-size:12px;margin-top:2px;">Catatan: {{ $item->catatan }}</div>
                        @endif
                    </td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $mode === 'pasien' ? 8 : 9 }}" class="empty-state">
                        Tidak ada riwayat pelayanan pada {{ strtolower($periodeLabel) }}.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
