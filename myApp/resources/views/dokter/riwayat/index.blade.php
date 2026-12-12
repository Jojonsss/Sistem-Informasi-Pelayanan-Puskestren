@extends('layouts.app')

@section('title', 'Riwayat Pasien')

@section('content')
<div class="page-header no-print">
    <div>
        <h1>Riwayat Pasien</h1>
        <p class="muted">Lihat catatan kunjungan, pemeriksaan, dan diagnosis pasien serta cetak dalam 2 versi.</p>
    </div>

    <div class="actions">
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="grid-2 no-print" style="margin-bottom:22px;">
    <section class="card" style="margin-bottom:0;">
        <h2 style="margin-bottom:8px;">🖨️ Cetak Versi 1: Per 1 Pasien</h2>
        <p class="muted" style="font-size:13px;margin-bottom:14px;">
            Cetak laporan rekam riwayat kunjungan lengkap khusus untuk 1 pasien terpilih.
        </p>

        <form method="GET" action="{{ route('dokter.riwayat.cetak') }}" class="filters" style="margin-bottom:0;">
            <input type="hidden" name="mode" value="pasien">
            <div class="filter-field">
                <label for="cetak_pasien_id">Pilih Pasien *</label>
                <select name="pasien_id" id="cetak_pasien_id" required>
                    <option value="">-- Pilih 1 Pasien --</option>
                    @foreach($pasiensList as $ps)
                        <option value="{{ $ps->id }}" @selected((string) $pasienId === (string) $ps->id)>
                            {{ $ps->name }} ({{ ucfirst($ps->jenis_pasien) }}{{ $ps->no_identitas ? ' · ' . $ps->no_identitas : '' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-info">🖨️ Cetak 1 Pasien</button>
        </form>
    </section>

    <section class="card" style="margin-bottom:0;">
        <h2 style="margin-bottom:8px;">🖨️ Cetak Versi 2: Semua Pasien Per 1 Bulan</h2>
        <p class="muted" style="font-size:13px;margin-bottom:14px;">
            Cetak rekapitulasi riwayat pelayanan seluruh pasien dalam 1 bulan kalender.
        </p>

        <form method="GET" action="{{ route('dokter.riwayat.cetak') }}" class="filters" style="margin-bottom:0;">
            <input type="hidden" name="mode" value="bulanan">
            <div class="filter-field">
                <label for="cetak_bulan">Pilih Bulan & Tahun *</label>
                <input type="month" name="bulan" id="cetak_bulan" value="{{ $bulan ?: now()->format('Y-m') }}" required>
            </div>
            <button type="submit" class="btn">🖨️ Cetak Per Bulan</button>
        </form>
    </section>
</div>

<section class="card">
    <form method="GET" action="{{ route('dokter.riwayat') }}" class="filters no-print">
        <div class="filter-field">
            <label for="cariRiwayat">Cari Cepat di Tabel</label>
            <input
                type="text"
                id="cariRiwayat"
                placeholder="Cari nama pasien, nomor identitas, poli, atau diagnosis..."
            >
        </div>

        <div class="filter-field">
            <label for="filter_pasien_id">Filter Pasien</label>
            <select name="pasien_id" id="filter_pasien_id">
                <option value="">Semua Pasien</option>
                @foreach($pasiensList as $ps)
                    <option value="{{ $ps->id }}" @selected((string) $pasienId === (string) $ps->id)>
                        {{ $ps->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-field" style="max-width:200px;">
            <label for="filter_bulan">Filter Bulan</label>
            <input type="month" name="bulan" id="filter_bulan" value="{{ $bulan }}">
        </div>

        <button type="submit" class="btn">Terapkan Filter</button>
        <a href="{{ route('dokter.riwayat') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table id="tabelRiwayat" style="min-width:920px;">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pasien</th>
                    <th>Antrean & Poli</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Hasil Pemeriksaan</th>
                    <th>Diagnosis dan Tindakan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            @forelse($riwayat as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <a href="{{ route('dokter.pasien.detail', $item->pasien_id) }}" style="color:var(--primary);font-weight:700;text-decoration:none;">
                            {{ $item->name }}
                        </a>
                        <p class="muted" style="font-size:12.5px;margin-top:4px;">
                            {{ $item->no_identitas ?: 'Nomor identitas belum diisi' }}
                        </p>
                    </td>

                    <td>
                        <strong>{{ $item->nomor_antrian ?? '-' }}</strong><br>
                        <span class="muted">{{ $item->nama_poli ?? '-' }}</span><br>
                        <span class="muted" style="font-size:12.5px;">{{ $item->nama_dokter ?? '-' }}</span>
                    </td>

                    <td>{{ $item->tanggal_kunjungan }}</td>

                    <td>{{ $item->keluhan ?: '-' }}</td>

                    <td>
                        <div style="background:#f0fdf4;padding:11px;border-radius:8px;min-width:190px;">
                            {{ $item->hasil_pemeriksaan ?: 'Belum ada hasil pemeriksaan.' }}

                            @if($item->riwayat_penyakit)
                                <hr style="border:0;border-top:1px solid #d1fae5;margin:8px 0;">
                                <strong>Riwayat penyakit:</strong>
                                <p style="margin:4px 0 0;">{{ $item->riwayat_penyakit }}</p>
                            @endif
                        </div>
                    </td>

                    <td>
                        <div style="background:#f0fdf4;padding:11px;border-radius:8px;min-width:190px;">
                            <strong>Diagnosis:</strong>
                            <p style="margin:2px 0 6px;">{{ $item->diagnosis ?: 'Belum dicatat.' }}</p>

                            <strong>Tindakan:</strong>
                            <p style="margin:2px 0 0;">{{ $item->tindakan ?: '-' }}</p>

                            @if($item->catatan)
                                <strong style="display:block;margin-top:6px;">Catatan:</strong>
                                <p style="margin:2px 0 0;">{{ $item->catatan }}</p>
                            @endif
                        </div>
                    </td>

                    <td>
                        <span class="badge badge-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada riwayat kunjungan pasien pada filter yang dipilih.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('cariRiwayat').addEventListener('input', function () {
        const kata = this.value.toLowerCase();

        document.querySelectorAll('#tabelRiwayat tbody tr').forEach(function (baris) {
            if (baris.querySelector('.empty-state')) return;
            baris.style.display = baris.innerText.toLowerCase().includes(kata)
                ? ''
                : 'none';
        });
    });
</script>
@endpush
