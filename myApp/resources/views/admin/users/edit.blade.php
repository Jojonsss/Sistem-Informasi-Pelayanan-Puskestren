@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Pengguna</h1>
        <p class="muted">Perbarui data akun dan profil role yang terhubung.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="card" style="max-width:720px;">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="grid-2">
            <div class="form-group">
                <label for="name">Nama *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="password">Password Baru <small class="muted">(kosongkan jika tidak diubah)</small></label>
                <input type="password" id="password" name="password" minlength="8">
            </div>

            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" required>
                    <option value="aktif" @selected(old('status', $user->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $user->status) === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="role">Role *</label>
            <select id="role" name="role" required>
                <option value="pasien" @selected(old('role', $user->role) === 'pasien')>Pasien</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                <option value="dokter" @selected(old('role', $user->role) === 'dokter')>Dokter</option>
            </select>
        </div>

        <div id="pasienFields" style="display:none;border-top:1px solid var(--border);padding-top:16px;margin-top:16px;">
            <h3 style="margin:0 0 12px;font-size:15px;color:var(--primary);">Profil Pasien</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label for="jenis_pasien">Jenis Pasien</label>
                    <select id="jenis_pasien" name="jenis_pasien">
                        <option value="umum" @selected(old('jenis_pasien', $user->pasien?->jenis_pasien) === 'umum')>Umum</option>
                        <option value="santri" @selected(old('jenis_pasien', $user->pasien?->jenis_pasien) === 'santri')>Santri</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="no_identitas">Nomor Identitas / NIS</label>
                    <input type="text" id="no_identitas" name="no_identitas" value="{{ old('no_identitas', $user->pasien?->no_identitas) }}">
                </div>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2">{{ old('alamat', $user->pasien?->alamat) }}</textarea>
            </div>
        </div>

        <div id="dokterFields" style="display:none;border-top:1px solid var(--border);padding-top:16px;margin-top:16px;">
            <h3 style="margin:0 0 12px;font-size:15px;color:var(--primary);">Profil Dokter</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label for="poli_id">Poli Tugas</label>
                    <select id="poli_id" name="poli_id">
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string) old('poli_id', $user->dokter?->poli_id) === (string) $poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="spesialisasi">Spesialisasi</label>
                    <input type="text" id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $user->dokter?->spesialisasi ?? 'Dokter Umum') }}">
                </div>
            </div>
            <div class="form-group">
                <label for="no_sip">Nomor SIP</label>
                <input type="text" id="no_sip" name="no_sip" value="{{ old('no_sip', $user->dokter?->no_sip) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->pasien?->no_hp ?? $user->dokter?->no_hp ?? $user->admin?->no_hp) }}">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('role');
    const pasienFields = document.getElementById('pasienFields');
    const dokterFields = document.getElementById('dokterFields');

    function toggleRoleFields() {
        const role = roleSelect.value;
        pasienFields.style.display = role === 'pasien' ? 'block' : 'none';
        dokterFields.style.display = role === 'dokter' ? 'block' : 'none';
    }

    roleSelect.addEventListener('change', toggleRoleFields);
    toggleRoleFields();
</script>
@endpush
