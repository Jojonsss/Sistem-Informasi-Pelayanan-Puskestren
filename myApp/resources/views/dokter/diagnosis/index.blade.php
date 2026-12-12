@extends('layouts.app')

@section('title', 'Catat Diagnosis')

@section('content')
<div class="page-header">
    <div>
        <h1>Catat Diagnosis</h1>
        <p class="muted">Catat diagnosis, tindakan, dan catatan berdasarkan hasil pemeriksaan pasien.</p>
    </div>

    <div class="actions">
        <a href="{{ route('dokter.riwayat') }}" class="btn btn-info">Lihat Riwayat Pasien →</a>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<section class="card">
    <h2>Daftar Pasien yang Sudah Diperiksa</h2>

    @forelse($kunjungans as $kunjungan)
        <div style="border:1px solid var(--border);border-radius:12px;padding:18px;margin-bottom:16px;background:#fcfdfd;">
            <div class="page-header" style="margin-bottom:8px;">
                <div>
                    <h3 style="margin:0 0 4px;">
                        <a href="{{ route('dokter.pasien.detail', $kunjungan->pasien_id) }}" style="color:var(--primary);text-decoration:none;">
                            {{ $kunjungan->name }}
                        </a>
                    </h3>
                    <p class="muted" style="font-size:13.5px;">
                        Tanggal: {{ $kunjungan->tanggal_kunjungan }}
                        · Antrean: <strong>{{ $kunjungan->nomor_antrian ?? '-' }}</strong>
                        · {{ $kunjungan->nama_poli ?? '-' }} ({{ $kunjungan->nama_dokter ?? '-' }})
                    </p>
                </div>
                <span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span>
            </div>

            <div style="background:#f0fdf4;border:1px solid #dcfce7;border-radius:9px;padding:12px 14px;margin:12px 0;">
                <strong>Hasil pemeriksaan:</strong>
                <p style="margin:6px 0 0;">{{ $kunjungan->hasil_pemeriksaan ?? 'Belum ada hasil pemeriksaan.' }}</p>
            </div>

            @if($kunjungan->hasil_pemeriksaan)
                <details>
                    <summary style="cursor:pointer;font-weight:700;color:var(--primary);margin-bottom:12px;">
                        {{ $kunjungan->diagnosis_id ? 'Perbarui Diagnosis' : 'Catat Diagnosis' }}
                    </summary>

                    <form action="{{ route('dokter.diagnosis.simpan', $kunjungan->kunjungan_id) }}"
                          method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Diagnosis *</label>
                            <textarea name="diagnosis" rows="3" required>{{ $kunjungan->diagnosis ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Tindakan</label>
                            <textarea name="tindakan" rows="2">{{ $kunjungan->tindakan ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Catatan Tambahan</label>
                            <textarea name="catatan" rows="2">{{ $kunjungan->catatan ?? '' }}</textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">
                                Simpan Diagnosis
                            </button>

                            <button type="reset" class="btn btn-secondary">
                                Reset Form
                            </button>
                        </div>
                    </form>
                </details>
            @else
                <p class="muted" style="font-size:13.5px;">
                    Pasien harus menjalani pemeriksaan terlebih dahulu sebelum diagnosis dicatat.
                    <a href="{{ route('dokter.pemeriksaan') }}#form-{{ $kunjungan->kunjungan_id }}" style="color:var(--primary);font-weight:600;">
                        Lakukan pemeriksaan sekarang →
                    </a>
                </p>
            @endif
        </div>
    @empty
        <p class="empty-state">
            Belum ada data kunjungan pasien. Lakukan pemeriksaan terlebih dahulu.
        </p>
    @endforelse
</section>
@endsection
