@extends('layouts.app')

@section('title', 'Kelola Data Pasien')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Data Pasien</h1>
        <p class="muted">Daftar pasien terdaftar yang terhubung dengan akun pengguna dan kunjungan.</p>
    </div>
    <div class="actions">
        <a href="{{ route('admin.users.create', ['role' => 'pasien']) }}" class="btn">+ Tambah Pasien via Pengguna</a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.pasien.index') }}" class="filters">
        <div class="filter-field">
            <input type="text" name="cari" placeholder="Cari nama, email, identitas, atau HP..." value="{{ request('cari') }}">
        </div>
        <div class="filter-field" style="max-width:220px;">
            <select name="jenis_pasien">
                <option value="">Semua Jenis</option>
                <option value="santri" @selected(request('jenis_pasien') === 'santri')>Santri</option>
                <option value="umum" @selected(request('jenis_pasien') === 'umum')>Umum</option>
            </select>
        </div>
        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('admin.pasien.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama & Email</th>
                    <th>Jenis</th>
                    <th>No. Identitas</th>
                    <th>No. HP</th>
                    <th>Kunjungan</th>
                    <th>Status Akun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pasiens as $pasien)
                <tr>
                    <td>{{ $pasiens->firstItem() + $loop->index }}</td>
                    <td>
                        <strong>{{ $pasien->user?->name ?? '-' }}</strong><br>
                        <span class="muted" style="font-size:12.5px;">{{ $pasien->user?->email ?? '-' }}</span>
                    </td>
                    <td><span class="badge badge-{{ $pasien->jenis_pasien }}">{{ ucfirst($pasien->jenis_pasien) }}</span></td>
                    <td>{{ $pasien->no_identitas ?: '-' }}</td>
                    <td>{{ $pasien->no_hp ?: '-' }}</td>
                    <td>{{ $pasien->kunjungans_count }}</td>
                    <td>
                        <span class="badge badge-{{ $pasien->user?->status ?? 'aktif' }}">
                            {{ ucfirst($pasien->user?->status ?? 'aktif') }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <button type="button"
                                class="btn btn-warning btn-sm"
                                onclick="bukaEditPasien(this)"
                                data-id="{{ $pasien->id }}"
                                data-name="{{ $pasien->user?->name ?? '' }}"
                                data-email="{{ $pasien->user?->email ?? '' }}"
                                data-status="{{ $pasien->user?->status ?? 'aktif' }}"
                                data-jenis="{{ $pasien->jenis_pasien }}"
                                data-identitas="{{ $pasien->no_identitas }}"
                                data-alamat="{{ $pasien->alamat }}"
                                data-hp="{{ $pasien->no_hp }}">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('admin.pasien.destroy', $pasien) }}" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty-state">Belum ada data pasien.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pasiens->links() }}
    </div>
</div>

<div class="modal" id="modalEditPasien">
    <div class="modal-content">
        <h2 style="margin-top:0;">Edit Data Pasien</h2>
        <form id="formEditPasien" method="POST">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label>Nama *</label>
                    <input id="ap_name" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="ap_email" name="email" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Jenis Pasien *</label>
                    <select id="ap_jenis" name="jenis_pasien" required>
                        <option value="santri">Santri</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status Akun *</label>
                    <select id="ap_status" name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>No. Identitas</label>
                    <input id="ap_identitas" name="no_identitas">
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input id="ap_hp" name="no_hp">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea id="ap_alamat" name="alamat" rows="2"></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalEditPasien').style.display='none'">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaEditPasien(btn) {
        document.getElementById('formEditPasien').action = "{{ url('/admin/pasien') }}/" + btn.dataset.id;
        document.getElementById('ap_name').value = btn.dataset.name || '';
        document.getElementById('ap_email').value = btn.dataset.email || '';
        document.getElementById('ap_status').value = btn.dataset.status || 'aktif';
        document.getElementById('ap_jenis').value = btn.dataset.jenis || 'umum';
        document.getElementById('ap_identitas').value = btn.dataset.identitas || '';
        document.getElementById('ap_hp').value = btn.dataset.hp || '';
        document.getElementById('ap_alamat').value = btn.dataset.alamat || '';
        document.getElementById('modalEditPasien').style.display = 'block';
    }

    window.addEventListener('click', function (e) {
        if (e.target.classList.contains('modal')) e.target.style.display = 'none';
    });
</script>
@endpush
