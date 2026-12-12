@extends('layouts.app')

@section('title', 'Catat Diagnosis')

@section('content')
<div class="page-header">
    <div>
        <h1>Catat Diagnosis</h1>
        <p class="muted">Tambah diagnosis untuk pasien baru atau perbarui diagnosis dari hasil pemeriksaan.</p>
    </div>

    <div class="actions">
        <button type="button" class="btn" onclick="bukaModalTambahDiagnosis()">+ Tambah Diagnosis Pasien</button>
        <a href="{{ route('dokter.riwayat') }}" class="btn btn-info">Lihat Riwayat Pasien →</a>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<section class="card">
    <form method="GET" action="{{ route('dokter.diagnosis') }}" class="filters">
        <div class="filter-field">
            <label for="cari">Cari Nama Pasien / Diagnosis</label>
            <input type="text" name="cari" id="cari" placeholder="Ketik nama pasien atau diagnosis..." value="{{ request('cari') }}">
        </div>

        <div class="filter-field" style="max-width:240px;">
            <label for="status_diagnosis">Status Diagnosis</label>
            <select name="status_diagnosis" id="status_diagnosis">
                <option value="">Semua Kunjungan</option>
                <option value="belum" @selected(request('status_diagnosis') === 'belum')>Belum Didiagnosis</option>
                <option value="sudah" @selected(request('status_diagnosis') === 'sudah')>Sudah Didiagnosis</option>
            </select>
        </div>

        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('dokter.diagnosis') }}" class="btn btn-secondary">Reset</a>
    </form>

    <h2>Daftar Kunjungan & Diagnosis Pasien</h2>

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
                <details id="diagnosis-{{ $kunjungan->kunjungan_id }}" @if(!$kunjungan->diagnosis_id) open @endif>
                    <summary style="cursor:pointer;font-weight:700;color:var(--primary);margin-bottom:12px;">
                        {{ $kunjungan->diagnosis_id ? 'Perbarui Diagnosis' : '+ Tambah Diagnosis' }}
                    </summary>

                    <form action="{{ route('dokter.diagnosis.simpan', $kunjungan->kunjungan_id) }}"
                          method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Diagnosis *</label>
                            <textarea name="diagnosis" rows="3" required placeholder="Tuliskan diagnosis pasien...">{{ $kunjungan->diagnosis ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Tindakan</label>
                            <textarea name="tindakan" rows="2" placeholder="Tuliskan tindakan atau terapi...">{{ $kunjungan->tindakan ?? '' }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Catatan Tambahan</label>
                            <textarea name="catatan" rows="2" placeholder="Catatan tambahan...">{{ $kunjungan->catatan ?? '' }}</textarea>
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
                        Lakukan pemeriksaan & tambah diagnosis sekarang →
                    </a>
                </p>
            @endif
        </div>
    @empty
        <p class="empty-state">
            Belum ada data kunjungan pasien. Klik <strong>+ Tambah Diagnosis Pasien</strong> untuk menambah diagnosis pasien.
        </p>
    @endforelse
</section>

<!-- Modal Tambah Diagnosis Pasien Lain -->
<div class="modal" id="modalTambahDiagnosis">
    <div class="modal-content" style="max-width:700px;">
        <h2 style="margin-top:0;">Tambah Diagnosis Pasien Baru</h2>
        <p class="muted" style="margin-bottom:16px;">Tambahkan pemeriksaan singkat dan diagnosis langsung untuk pasien mana saja yang terdaftar.</p>

        <form method="POST" action="{{ route('dokter.diagnosis.tambah') }}">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label>Pilih Pasien *</label>
                    <select name="pasien_id" required>
                        <option value="">-- Pilih Pasien --</option>
                        @foreach($pasiensList as $ps)
                            <option value="{{ $ps->id }}">
                                {{ $ps->name }} ({{ ucfirst($ps->jenis_pasien) }}{{ $ps->no_identitas ? ' · ' . $ps->no_identitas : '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Kunjungan *</label>
                    <input type="date" name="tanggal_kunjungan" value="{{ now()->toDateString() }}" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Poli *</label>
                    <select name="poli_id" required>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected($dokterProfil?->poli_id === $poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Dokter Pemeriksa *</label>
                    <select name="dokter_id" required>
                        @foreach($dokters as $dok)
                            <option value="{{ $dok->id }}" @selected($dokterProfil?->id === $dok->id)>
                                {{ $dok->nama }} — {{ $dok->poli?->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Keluhan Pasien</label>
                <textarea name="keluhan" rows="2" placeholder="Keluhan yang disampaikan pasien..."></textarea>
            </div>

            <div class="form-group">
                <label>Hasil Pemeriksaan *</label>
                <textarea name="hasil_pemeriksaan" rows="2" required placeholder="Ringkasan hasil pemeriksaan fisik/vital..."></textarea>
            </div>

            <div class="form-group">
                <label>Diagnosis *</label>
                <textarea name="diagnosis" rows="2" required placeholder="Tuliskan diagnosis medis pasien..."></textarea>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Tindakan / Terapi</label>
                    <textarea name="tindakan" rows="2" placeholder="Obat / tindakan yang diberikan..."></textarea>
                </div>
                <div class="form-group">
                    <label>Catatan Tambahan</label>
                    <textarea name="catatan" rows="2" placeholder="Catatan edukasi pasien..."></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Diagnosis Baru</button>
                <button type="button" class="btn btn-secondary" onclick="tutupModalTambahDiagnosis()">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalTambahDiagnosis() {
        document.getElementById('modalTambahDiagnosis').style.display = 'block';
    }

    function tutupModalTambahDiagnosis() {
        document.getElementById('modalTambahDiagnosis').style.display = 'none';
    }

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    if (window.location.hash && window.location.hash.startsWith('#diagnosis-')) {
        const el = document.getElementById(window.location.hash.substring(1));
        if (el) {
            el.open = true;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
</script>
@endpush
