@extends('layouts.app')

@section('title', 'Cetak Laporan')

@section('content')
<div class="page-header no-print">
    <div>
        <h1>Cetak {{ $jenisLaporan }}</h1>
        <p class="muted">Arsip pencetakan telah dicatat otomatis ke riwayat laporan.</p>
    </div>
    <div class="actions">
        <button type="button" class="btn btn-info" onclick="window.print()">🖨️ Print Sekarang</button>
        <a href="{{ route('admin.laporan.index', request()->query()) }}" class="btn btn-secondary">← Kembali ke Laporan</a>
    </div>
</div>

<div class="card">
    <div style="border-bottom:2px solid var(--primary);padding-bottom:14px;margin-bottom:18px;">
        <h2 style="margin:0 0 6px;color:var(--primary);">✚ PUSKESTREN — {{ strtoupper($jenisLaporan) }}</h2>
        <p class="muted" style="font-size:13.5px;">
            Periode: <strong>{{ $periodeLabel }}</strong> ·
            Dicetak oleh: <strong>{{ $dicetakOleh }}</strong> ·
            Tanggal Cetak: <strong>{{ now()->format('d-m-Y H:i') }}</strong>
        </p>
    </div>

    @if ($jenisLaporan === 'Laporan Data Pasien')
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pasien</th>
                        <th>Jenis</th>
                        <th>No. Identitas</th>
                        <th>No. HP</th>
                        <th>Total Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pasiens as $pasien)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pasien->user?->name ?? '-' }}</td>
                        <td>{{ ucfirst($pasien->jenis_pasien) }}</td>
                        <td>{{ $pasien->no_identitas ?: '-' }}</td>
                        <td>{{ $pasien->no_hp ?: '-' }}</td>
                        <td>{{ $pasien->kunjungans_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">Tidak ada data pasien.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @elseif ($jenisLaporan === 'Laporan Pelayanan Poli')
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Poli</th>
                        <th>Status</th>
                        <th>Jumlah Dokter</th>
                        <th>Total Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($polis as $poli)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $poli->nama_poli }}</td>
                        <td>{{ ucfirst($poli->status) }}</td>
                        <td>{{ $poli->dokters_count }}</td>
                        <td>{{ $poli->kunjungans_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">Tidak ada data poli.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>No. Antrean</th>
                        <th>Pasien</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Diagnosis</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kunjungan->tanggal_kunjungan?->format('d-m-Y') }}</td>
                        <td>{{ $kunjungan->antrean?->nomor_antrean ?? '-' }}</td>
                        <td>{{ $kunjungan->pasien?->user?->name ?? '-' }}</td>
                        <td>{{ $kunjungan->poli?->nama_poli ?? '-' }}</td>
                        <td>{{ $kunjungan->dokter?->nama ?? '-' }}</td>
                        <td>{{ $kunjungan->keluhan ?: '-' }}</td>
                        <td>{{ $kunjungan->diagnosis?->diagnosis ?? '-' }}</td>
                        <td>{{ ucfirst($kunjungan->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty-state">Tidak ada data kunjungan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
