@extends('layouts.app')

@section('title', 'Pemeriksaan Pasien')

@section('content')
<div class="page-header">
    <div>
        <h1>Melakukan Pemeriksaan</h1>
        <p class="muted">Panggil antrean dan pilih kunjungan pasien untuk mencatat hasil pemeriksaan.</p>
    </div>

    <div class="actions">
        <a href="{{ route('dokter.diagnosis') }}" class="btn btn-info">Ke Catat Diagnosis →</a>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <h2>Daftar Kunjungan Pasien</h2>

    <form method="GET" action="{{ route('dokter.pemeriksaan') }}" class="filters">
        <div class="filter-field">
            <label for="status">Filter Status</label>
            <select name="status" id="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diperiksa" {{ request('status') === 'diperiksa' ? 'selected' : '' }}>Diperiksa</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="filter-field">
            <label for="tanggal">Filter Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}">
        </div>

        <button type="submit" class="btn">Terapkan Filter</button>
        <a href="{{ route('dokter.pemeriksaan') }}" class="btn btn-secondary">Reset Filter</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Antrean</th>
                    <th>Nama Pasien</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal</th>
                    <th>Keluhan Awal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $kunjungan->nomor_antrian ?? '-' }}</strong>
                        @if($kunjungan->antrean_status)
                            <div style="margin-top:4px;">
                                <span class="badge badge-{{ $kunjungan->antrean_status }}">{{ ucfirst($kunjungan->antrean_status) }}</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('dokter.pasien.detail', $kunjungan->pasien_id) }}" style="color:var(--primary);font-weight:700;text-decoration:none;">
                            {{ $kunjungan->name }}
                        </a>
                    </td>
                    <td>
                        <strong>{{ $kunjungan->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->nama_dokter ?? '-' }}</span>
                    </td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->keluhan ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $kunjungan->status }}">
                            {{ ucfirst($kunjungan->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            @if($kunjungan->nomor_antrian && in_array($kunjungan->antrean_status, ['menunggu', 'dipanggil']))
                                <form method="POST" action="{{ route('dokter.antrean.panggil', $kunjungan->kunjungan_id) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn btn-warning btn-sm">
                                        {{ $kunjungan->antrean_status === 'dipanggil' ? 'Panggil Ulang' : 'Panggil' }}
                                    </button>
                                </form>
                            @endif

                            <a class="btn btn-info btn-sm"
                               href="#form-{{ $kunjungan->kunjungan_id }}"
                               onclick="bukaFormPemeriksaan('form-{{ $kunjungan->kunjungan_id }}')">
                                {{ $kunjungan->pemeriksaan_id ? 'Perbarui' : 'Periksa' }}
                            </a>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="8" style="background:#fafcfb;">
                        <details id="form-{{ $kunjungan->kunjungan_id }}">
                            <summary style="cursor:pointer;font-weight:700;padding:8px 4px;color:var(--primary);">
                                Form Pemeriksaan — {{ $kunjungan->name }} ({{ $kunjungan->nomor_antrian ?? 'Tanpa Antrean' }})
                            </summary>

                            <form
                                action="{{ route('dokter.pemeriksaan.simpan', $kunjungan->kunjungan_id) }}"
                                method="POST"
                                style="padding:14px 4px 4px;">

                                @csrf

                                <div class="form-group">
                                    <label>Keluhan Pasien</label>
                                    <textarea name="keluhan" rows="2">{{ $kunjungan->keluhan }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Riwayat Penyakit</label>
                                    <textarea name="riwayat_penyakit" rows="2"
                                        placeholder="Tuliskan riwayat penyakit pasien jika ada...">{{ $kunjungan->riwayat_penyakit ?? '' }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Hasil Pemeriksaan *</label>
                                    <textarea name="hasil_pemeriksaan" rows="3"
                                        required
                                        placeholder="Tuliskan hasil pemeriksaan pasien...">{{ $kunjungan->hasil_pemeriksaan ?? '' }}</textarea>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn">
                                        Simpan Pemeriksaan
                                    </button>

                                    <button type="reset" class="btn btn-secondary">
                                        Reset Form
                                    </button>
                                </div>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada data kunjungan pasien.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaFormPemeriksaan(id) {
        const el = document.getElementById(id);
        if (el) el.open = true;
    }

    if (window.location.hash && window.location.hash.startsWith('#form-')) {
        bukaFormPemeriksaan(window.location.hash.substring(1));
    }
</script>
@endpush
