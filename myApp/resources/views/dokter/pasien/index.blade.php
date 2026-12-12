@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="page-header no-print">
    <div>
        <h1>Data Pasien</h1>
        <p class="muted">Kelola dan lihat informasi pasien Puskestren.</p>
    </div>

    <div class="actions">
        <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
        <button type="button" class="btn" onclick="bukaTambah()">+ Tambah Pasien</button>
        <button type="button" class="btn btn-info" onclick="window.print()">Cetak</button>
    </div>
</div>

<div class="card">
    <form action="{{ route('dokter.pasien') }}" method="GET" class="filters no-print">
        <div class="filter-field">
            <input type="text" name="cari"
                   placeholder="Cari nama, identitas, atau HP..."
                   value="{{ request('cari') }}">
        </div>

        <div class="filter-field" style="max-width:220px;">
            <select name="jenis_pasien">
                <option value="">Semua jenis pasien</option>
                <option value="santri" {{ request('jenis_pasien') == 'santri' ? 'selected' : '' }}>Santri</option>
                <option value="umum" {{ request('jenis_pasien') == 'umum' ? 'selected' : '' }}>Umum</option>
            </select>
        </div>

        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('dokter.pasien') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pasien</th>
                    <th>Jenis</th>
                    <th>No. Identitas</th>
                    <th>No. HP</th>
                    <th>Status Akun</th>
                    <th class="aksi-column no-print">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pasiens as $pasien)
                <tr>
                    <td>{{ $pasiens->firstItem() + $loop->index }}</td>
                    <td>
                        <strong>{{ $pasien->name }}</strong><br>
                        <span class="muted" style="font-size:12.5px;">{{ $pasien->email }}</span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $pasien->jenis_pasien }}">
                            {{ ucfirst($pasien->jenis_pasien) }}
                        </span>
                    </td>
                    <td>{{ $pasien->no_identitas ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $pasien->user_status ?? 'aktif' }}">
                            {{ ucfirst($pasien->user_status ?? 'aktif') }}
                        </span>
                    </td>

                    <td class="aksi-column no-print">
                        <div class="actions">
                            <a class="btn btn-info btn-sm"
                               href="{{ route('dokter.pasien.detail', $pasien->id) }}">
                                Detail
                            </a>

                            <button type="button"
                                class="btn btn-warning btn-sm"
                                onclick="bukaEdit(this)"
                                data-id="{{ $pasien->id }}"
                                data-name="{{ $pasien->name }}"
                                data-email="{{ $pasien->email ?? '' }}"
                                data-jenis="{{ $pasien->jenis_pasien }}"
                                data-identitas="{{ $pasien->no_identitas }}"
                                data-alamat="{{ $pasien->alamat }}"
                                data-hp="{{ $pasien->no_hp }}">
                                Edit
                            </button>

                            <form style="display:inline;margin:0;"
                                  action="{{ route('dokter.pasien.hapus', $pasien->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">
                        Data pasien belum tersedia atau tidak ditemukan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination no-print">
        {{ $pasiens->links() }}
    </div>
</div>

<!-- Form tambah pasien -->
<div class="modal no-print" id="modalTambah">
    <div class="modal-content">
        <h2 style="margin-top:0;">Tambah Pasien</h2>

        <form action="{{ route('dokter.pasien.simpan') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama pasien *</label>
                <input name="name" required maxlength="255">
            </div>

            <div class="form-group">
                <label>Email akun pasien *</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password akun pasien *</label>
                <input type="password" name="password" required minlength="8">
            </div>

            <div class="form-group">
                <label>Jenis pasien *</label>
                <select name="jenis_pasien" required>
                    <option value="">Pilih jenis pasien</option>
                    <option value="santri">Santri</option>
                    <option value="umum">Umum</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nomor identitas</label>
                <input name="no_identitas">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input name="no_hp">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Pasien</button>
                <button class="btn btn-secondary" type="button" onclick="tutupModal('modalTambah')">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- Form edit pasien -->
<div class="modal no-print" id="modalEdit">
    <div class="modal-content">
        <h2 style="margin-top:0;">Edit Data Pasien</h2>

        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama pasien *</label>
                <input id="edit_name" name="name" required>
            </div>

            <div class="form-group">
                <label>Email *</label>
                <input type="email" id="edit_email" name="email" required>
            </div>

            <div class="form-group">
                <label>Jenis pasien *</label>
                <select id="edit_jenis" name="jenis_pasien" required>
                    <option value="santri">Santri</option>
                    <option value="umum">Umum</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nomor identitas</label>
                <input id="edit_identitas" name="no_identitas">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea id="edit_alamat" name="alamat" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input id="edit_hp" name="no_hp">
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Perubahan</button>
                <button class="btn btn-secondary" type="button" onclick="tutupModal('modalEdit')">Batal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaTambah() {
        document.getElementById('modalTambah').style.display = 'block';
    }

    function bukaEdit(button) {
        const id = button.dataset.id;

        document.getElementById('formEdit').action =
            "{{ url('/dokter/pasien') }}/" + id;

        document.getElementById('edit_name').value = button.dataset.name || '';
        document.getElementById('edit_email').value = button.dataset.email || '';
        document.getElementById('edit_jenis').value = button.dataset.jenis || 'umum';
        document.getElementById('edit_identitas').value = button.dataset.identitas || '';
        document.getElementById('edit_alamat').value = button.dataset.alamat || '';
        document.getElementById('edit_hp').value = button.dataset.hp || '';

        document.getElementById('modalEdit').style.display = 'block';
    }

    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    });
</script>
@endpush
