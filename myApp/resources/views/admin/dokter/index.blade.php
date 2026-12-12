@extends('layouts.app')

@section('title', 'Kelola Data Dokter')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Data Dokter</h1>
        <p class="muted">Daftar dokter yang terhubung ke poli dan pilihan dokter pada pendaftaran pasien.</p>
    </div>
    <div class="actions">
        <a href="{{ route('admin.users.create', ['role' => 'dokter']) }}" class="btn">+ Tambah Dokter via Pengguna</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Dokter</th>
                    <th>Poli</th>
                    <th>Spesialisasi</th>
                    <th>No. SIP</th>
                    <th>No. HP</th>
                    <th>Kunjungan</th>
                    <th>Status Akun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($dokters as $dokter)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $dokter->nama }}</strong><br>
                        <span class="muted" style="font-size:12.5px;">{{ $dokter->user?->email ?? '-' }}</span>
                    </td>
                    <td>{{ $dokter->poli?->nama_poli ?? '-' }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td>{{ $dokter->no_sip ?: '-' }}</td>
                    <td>{{ $dokter->no_hp ?: '-' }}</td>
                    <td>{{ $dokter->kunjungans_count }}</td>
                    <td>
                        <span class="badge badge-{{ $dokter->user?->status ?? 'aktif' }}">
                            {{ ucfirst($dokter->user?->status ?? 'aktif') }}
                        </span>
                    </td>
                    <td>
                        <button type="button"
                            class="btn btn-warning btn-sm"
                            onclick="bukaEditDokter(this)"
                            data-id="{{ $dokter->id }}"
                            data-nama="{{ $dokter->nama }}"
                            data-poli="{{ $dokter->poli_id }}"
                            data-spesialisasi="{{ $dokter->spesialisasi }}"
                            data-sip="{{ $dokter->no_sip }}"
                            data-hp="{{ $dokter->no_hp }}"
                            data-status="{{ $dokter->user?->status ?? 'aktif' }}">
                            Edit
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="empty-state">Belum ada data dokter.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="modalEditDokter">
    <div class="modal-content">
        <h2 style="margin-top:0;">Edit Data Dokter</h2>
        <form id="formEditDokter" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label>Nama Dokter *</label>
                    <input id="ad_nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Poli *</label>
                    <select id="ad_poli" name="poli_id" required>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}">{{ $poli->nama_poli }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Spesialisasi *</label>
                    <input id="ad_spesialisasi" name="spesialisasi" required>
                </div>
                <div class="form-group">
                    <label>Status Akun *</label>
                    <select id="ad_status" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>No. SIP</label>
                    <input id="ad_sip" name="no_sip">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input id="ad_hp" name="no_hp">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalEditDokter').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaEditDokter(btn) {
        document.getElementById('formEditDokter').action = "{{ url('/admin/dokter') }}/" + btn.dataset.id;
        document.getElementById('ad_nama').value = btn.dataset.nama || '';
        document.getElementById('ad_poli').value = btn.dataset.poli || '';
        document.getElementById('ad_spesialisasi').value = btn.dataset.spesialisasi || '';
        document.getElementById('ad_sip').value = btn.dataset.sip || '';
        document.getElementById('ad_hp').value = btn.dataset.hp || '';
        document.getElementById('ad_status').value = btn.dataset.status || 'aktif';
        document.getElementById('modalEditDokter').style.display = 'block';
    }

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) e.target.style.display = 'none';
    });
</script>
@endpush
