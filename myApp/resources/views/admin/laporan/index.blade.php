@extends('layouts.app')

@section('title', 'Laporan Pelayanan')

@section('content')
<div class="page-header">
    <div>
        <h1>Laporan Pelayanan</h1>
        <p class="muted">Rekapitulasi data pasien, kunjungan, poli, pemeriksaan, dan diagnosis.</p>
    </div>
    <div class="actions">
        <a href="{{ route('admin.laporan.cetak', request()->query()) }}" class="btn btn-info">
            🖨️ Cetak Laporan
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="filters">
        <div class="filter-field">
            <label for="jenis_laporan">Jenis Laporan</label>
            <select name="jenis_laporan" id="jenis_laporan">
                <option value="Laporan Kunjungan" @selected($jenisLaporan === 'Laporan Kunjungan')>Laporan Kunjungan</option>
                <option value="Laporan Data Pasien" @selected($jenisLaporan === 'Laporan Data Pasien')>Laporan Data Pasien</option>
                <option value="Laporan Pelayanan Poli" @selected($jenisLaporan === 'Laporan Pelayanan Poli')>Laporan Pelayanan Poli</option>
            </select>
        </div>

        <div class="filter-field">
            <label for="poli_id">Poli</label>
            <select name="poli_id" id="poli_id">
                <option value="">Semua Poli</option>
                @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}" @selected((string) $poliId === (string) $poli->id)>
                        {{ $poli->nama_poli }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-field">
            <label for="dari">Dari Tanggal</label>
            <input type="date" name="dari" id="dari" value="{{ $dari }}">
        </div>

        <div class="filter-field">
            <label for="sampai">Sampai Tanggal</label>
            <input type="date" name="sampai" id="sampai" value="{{ $sampai }}">
        </div>

        <button type="submit" class="btn">Tampilkan</button>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Reset</a>
    </form>
</div>

<section class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Kunjungan</div>
        <div class="stat-number">{{ $ringkasanStatus['total'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Menunggu</div>
        <div class="stat-number">{{ $ringkasanStatus['menunggu'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Diperiksa</div>
        <div class="stat-number">{{ $ringkasanStatus['diperiksa'] }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Selesai</div>
        <div class="stat-number">{{ $ringkasanStatus['selesai'] }}</div>
    </div>
</section>

<div class="card">
    <h2>{{ $jenisLaporan }}</h2>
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
                        <td><strong>{{ $pasien->user?->name ?? '-' }}</strong></td>
                        <td><span class="badge badge-{{ $pasien->jenis_pasien }}">{{ ucfirst($pasien->jenis_pasien) }}</span></td>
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
                        <td><strong>{{ $poli->nama_poli }}</strong></td>
                        <td><span class="badge badge-{{ $poli->status }}">{{ ucfirst($poli->status) }}</span></td>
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
                        <th>Tanggal</th>
                        <th>Antrean</th>
                        <th>Pasien</th>
                        <th>Poli & Dokter</th>
                        <th>Diagnosis</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $kunjungan->tanggal_kunjungan?->format('d-m-Y') }}</td>
                        <td><strong>{{ $kunjungan->antrean?->nomor_antrean ?? '-' }}</strong></td>
                        <td><strong>{{ $kunjungan->pasien?->user?->name ?? '-' }}</strong></td>
                        <td>
                            {{ $kunjungan->poli?->nama_poli ?? '-' }}<br>
                            <span class="muted">{{ $kunjungan->dokter?->nama ?? '-' }}</span>
                        </td>
                        <td>{{ $kunjungan->diagnosis?->diagnosis ?? '-' }}</td>
                        <td><span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">Tidak ada data kunjungan pada periode ini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card">
    <h2>Riwayat Pencetakan Laporan</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal Cetak</th>
                    <th>Jenis Laporan</th>
                    <th>Periode</th>
                    <th>Admin Pencetak</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($riwayatLaporan as $lap)
                <tr>
                    <td>{{ $lap->tanggal_cetak?->format('d-m-Y H:i') }}</td>
                    <td><strong>{{ $lap->jenis_laporan }}</strong></td>
                    <td>{{ $lap->periode }}</td>
                    <td>{{ $lap->admin?->nama ?? $lap->admin?->user?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty-state">Belum ada riwayat cetak laporan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
