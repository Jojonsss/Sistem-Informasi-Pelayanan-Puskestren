@extends('layouts.app')

@section('title', 'Riwayat Pasien')

@section('content')
<div class="page-header no-print">
    <div>
        <h1>Riwayat Pasien</h1>
        <p class="muted">Lihat catatan kunjungan, pemeriksaan, dan diagnosis pasien.</p>
    </div>

    <div class="actions">
        <button type="button" class="btn btn-info" onclick="window.print()">Cetak Riwayat</button>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<section class="card">
    <div class="filters no-print">
        <div class="filter-field">
            <input
                type="text"
                id="cariRiwayat"
                placeholder="Cari nama pasien, nomor identitas, poli, atau diagnosis..."
            >
        </div>
    </div>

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
                        Belum ada riwayat kunjungan pasien.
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
            baris.style.display = baris.innerText.toLowerCase().includes(kata)
                ? ''
                : 'none';
        });
    });
</script>
@endpush
