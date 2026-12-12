@extends('layouts.app')

@section('title', 'Kelola Data Poli')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Data Poli</h1>
        <p class="muted">Poli berstatus aktif akan langsung tampil pada form pendaftaran pasien dan penugasan dokter.</p>
    </div>
    <div class="actions">
        <button type="button" class="btn" onclick="document.getElementById('modalTambahPoli').style.display='block'">+ Tambah Poli</button>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Poli</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Dokter</th>
                    <th>Jumlah Kunjungan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($polis as $poli)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $poli->nama_poli }}</strong></td>
                    <td>{{ $poli->deskripsi ?: '-' }}</td>
                    <td>{{ $poli->dokters_count }}</td>
                    <td>{{ $poli->kunjungans_count }}</td>
                    <td><span class="badge badge-{{ $poli->status }}">{{ ucfirst($poli->status) }}</span></td>
                    <td>
                        <div class="actions">
                            <button type="button"
                                class="btn btn-warning btn-sm"
                                onclick="bukaEditPoli(this)"
                                data-id="{{ $poli->id }}"
                                data-nama="{{ $poli->nama_poli }}"
                                data-deskripsi="{{ $poli->deskripsi }}"
                                data-status="{{ $poli->status }}">
                                Edit
                            </button>
                            <form method="POST" action="{{ route('admin.poli.destroy', $poli) }}" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus poli ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Belum ada data poli.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="modalTambahPoli">
    <div class="modal-content">
        <h2 style="margin-top:0;">Tambah Poli Baru</h2>
        <form method="POST" action="{{ route('admin.poli.store') }}">
            @csrf
            <div class="form-group">
                <label>Nama Poli *</label>
                <input name="nama_poli" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Status *</label>
                <select name="status" required>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Simpan Poli</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalTambahPoli').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="modalEditPoli">
    <div class="modal-content">
        <h2 style="margin-top:0;">Edit Data Poli</h2>
        <form id="formEditPoli" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Poli *</label>
                <input id="ep_nama" name="nama_poli" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="ep_deskripsi" name="deskripsi" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Status *</label>
                <select id="ep_status" name="status" required>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalEditPoli').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaEditPoli(btn) {
        document.getElementById('formEditPoli').action = "{{ url('/admin/poli') }}/" + btn.dataset.id;
        document.getElementById('ep_nama').value = btn.dataset.nama || '';
        document.getElementById('ep_deskripsi').value = btn.dataset.deskripsi || '';
        document.getElementById('ep_status').value = btn.dataset.status || 'aktif';
        document.getElementById('modalEditPoli').style.display = 'block';
    }

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) e.target.style.display = 'none';
    });
</script>
@endpush
