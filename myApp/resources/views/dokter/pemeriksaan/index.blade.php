@extends('layouts.app')

@section('title', 'Pemeriksaan Pasien')

@section('content')
<div class="page-header">
    <div>
        <h1>Melakukan Pemeriksaan</h1>
        <p class="muted">Panggil antrean, catat pemeriksaan, serta tambahkan diagnosis pasien secara langsung atau untuk pasien baru.</p>
    </div>

    <div class="actions">
        <button type="button" class="btn" onclick="bukaModalTambahPemeriksaan()">+ Tambah Pemeriksaan & Diagnosis</button>
        <a href="{{ route('dokter.diagnosis') }}" class="btn btn-info">Ke Catat Diagnosis →</a>
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <h2>Daftar Kunjungan Pasien</h2>

    <form method="GET" action="{{ route('dokter.pemeriksaan') }}" class="filters">
        <div class="filter-field">
            <label for="cari">Cari Pasien / Keluhan</label>
            <input type="text" name="cari" id="cari" placeholder="Nama pasien, identitas, keluhan..." value="{{ request('cari') }}">
        </div>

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
                    <th>Keluhan & Diagnosis</th>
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
                    <td>
                        <div>{{ $kunjungan->keluhan ?? '-' }}</div>
                        @if($kunjungan->diagnosis)
                            <div class="muted" style="font-size:12.5px;margin-top:4px;">
                                Diagnosis: <strong>{{ $kunjungan->diagnosis }}</strong>
                            </div>
                        @endif
                    </td>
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

                            @if($kunjungan->status === 'selesai')
                                <a class="btn btn-sm"
                                   href="#form-{{ $kunjungan->kunjungan_id }}"
                                   onclick="bukaFormPemeriksaan('form-{{ $kunjungan->kunjungan_id }}')">
                                    {{ $kunjungan->diagnosis_id ? 'Edit Diagnosis' : '+ Diagnosis' }}
                                </a>
                            @elseif($kunjungan->status !== 'dibatalkan')
                                <a class="btn btn-info btn-sm"
                                   href="#form-{{ $kunjungan->kunjungan_id }}"
                                   onclick="bukaFormPemeriksaan('form-{{ $kunjungan->kunjungan_id }}')">
                                    {{ $kunjungan->pemeriksaan_id ? 'Perbarui / + Diagnosis' : 'Periksa & Diagnosis' }}
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="8" style="background:#fafcfb;">
                        <details id="form-{{ $kunjungan->kunjungan_id }}">
                            <summary style="cursor:pointer;font-weight:700;padding:8px 4px;color:var(--primary);">
                                {{ $kunjungan->status === 'selesai' ? 'Catat / Perbarui Diagnosis' : 'Form Pemeriksaan & Diagnosis' }}
                                — {{ $kunjungan->name }} ({{ $kunjungan->nomor_antrian ?? 'Tanpa Antrean' }})
                            </summary>

                            @if($kunjungan->status === 'selesai')
                                <div style="padding:10px 4px;">
                                    <div style="background:#f0fdf4;border:1px solid #dcfce7;border-radius:9px;padding:12px 14px;margin-bottom:14px;">
                                        <strong>Hasil Pemeriksaan:</strong>
                                        <p style="margin:4px 0 0;">{{ $kunjungan->hasil_pemeriksaan ?: '-' }}</p>
                                    </div>

                                    <form action="{{ route('dokter.diagnosis.simpan', $kunjungan->kunjungan_id) }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <label>Diagnosis *</label>
                                            <textarea name="diagnosis" rows="2" required placeholder="Tuliskan diagnosis pasien...">{{ $kunjungan->diagnosis ?? '' }}</textarea>
                                        </div>

                                        <div class="grid-2">
                                            <div class="form-group">
                                                <label>Tindakan / Terapi</label>
                                                <textarea name="tindakan" rows="2" placeholder="Obat atau tindakan medis...">{{ $kunjungan->tindakan ?? '' }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Catatan Tambahan</label>
                                                <textarea name="catatan" rows="2" placeholder="Catatan untuk pasien...">{{ $kunjungan->catatan ?? '' }}</textarea>
                                            </div>
                                        </div>

                                        <div class="form-actions">
                                            <button type="submit" class="btn">Simpan Diagnosis</button>
                                        </div>
                                    </form>
                                </div>
                            @elseif($kunjungan->status === 'dibatalkan')
                                <p class="muted" style="padding:10px 4px;">Kunjungan ini telah dibatalkan.</p>
                            @else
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

                                    <div style="border-top:1px dashed var(--border);margin-top:16px;padding-top:14px;">
                                        <p style="margin:0 0 10px;font-weight:700;color:var(--primary);">
                                            Tambah Diagnosis Pasien (Opsional — isi jika ingin langsung menyelesaikan diagnosis)
                                        </p>

                                        <div class="form-group">
                                            <label>Diagnosis</label>
                                            <textarea name="diagnosis" rows="2"
                                                placeholder="Tuliskan diagnosis jika langsung ditetapkan...">{{ $kunjungan->diagnosis ?? '' }}</textarea>
                                        </div>

                                        <div class="grid-2">
                                            <div class="form-group">
                                                <label>Tindakan / Terapi</label>
                                                <textarea name="tindakan" rows="2"
                                                    placeholder="Tindakan atau resep obat...">{{ $kunjungan->tindakan ?? '' }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Catatan</label>
                                                <textarea name="catatan" rows="2"
                                                    placeholder="Catatan tambahan...">{{ $kunjungan->catatan ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-actions">
                                        <button type="submit" class="btn">
                                            Simpan Pemeriksaan & Diagnosis
                                        </button>

                                        <button type="reset" class="btn btn-secondary">
                                            Reset Form
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </details>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">
                        Belum ada data kunjungan pasien. Gunakan tombol <strong>+ Tambah Pemeriksaan & Diagnosis</strong> di atas untuk menambah pasien.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Pemeriksaan & Diagnosis untuk Pasien Lain -->
<div class="modal" id="modalTambahPemeriksaan">
    <div class="modal-content" style="max-width:700px;">
        <h2 style="margin-top:0;">Tambah Pemeriksaan & Diagnosis Pasien</h2>
        <p class="muted" style="margin-bottom:16px;">Pilih pasien terdaftar untuk langsung mencatat pemeriksaan dan diagnosis baru.</p>

        <form method="POST" action="{{ route('dokter.pemeriksaan.tambah') }}">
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
                <textarea name="keluhan" rows="2" placeholder="Tuliskan keluhan pasien..."></textarea>
            </div>

            <div class="form-group">
                <label>Riwayat Penyakit</label>
                <textarea name="riwayat_penyakit" rows="2" placeholder="Riwayat penyakit sebelumnya (opsional)..."></textarea>
            </div>

            <div class="form-group">
                <label>Hasil Pemeriksaan *</label>
                <textarea name="hasil_pemeriksaan" rows="2" required placeholder="Contoh: Suhu 37.8°C, tekanan darah 120/80 mmHg..."></textarea>
            </div>

            <div style="border-top:1px solid var(--border);margin-top:14px;padding-top:14px;">
                <div class="form-group">
                    <label>Diagnosis (Opsional / Langsung Isi)</label>
                    <textarea name="diagnosis" rows="2" placeholder="Tuliskan diagnosis pasien..."></textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Tindakan / Terapi</label>
                        <textarea name="tindakan" rows="2" placeholder="Obat / tindakan medis..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Pemeriksaan & Diagnosis</button>
                <button type="button" class="btn btn-secondary" onclick="tutupModalTambahPemeriksaan()">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaFormPemeriksaan(id) {
        const el = document.getElementById(id);
        if (el) el.open = true;
    }

    function bukaModalTambahPemeriksaan() {
        document.getElementById('modalTambahPemeriksaan').style.display = 'block';
    }

    function tutupModalTambahPemeriksaan() {
        document.getElementById('modalTambahPemeriksaan').style.display = 'none';
    }

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
    });

    if (window.location.hash && window.location.hash.startsWith('#form-')) {
        bukaFormPemeriksaan(window.location.hash.substring(1));
    }
</script>
@endpush
