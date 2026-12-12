@extends('layouts.app')

@section('title', 'Management Pengguna')

@section('content')
<div class="page-header">
    <div>
        <h1>Management Pengguna</h1>
        <p class="muted">Daftar seluruh pengguna sistem yang terhubung ke profil Pasien, Dokter, dan Admin.</p>
    </div>

    <div class="actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
        <a href="{{ route('admin.users.create') }}" class="btn">+ Tambah Pengguna</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role & Profil Terhubung</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>

                        <td><strong>{{ $user->name }}</strong></td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <strong>{{ ucfirst($user->role) }}</strong>
                            @if ($user->role === 'pasien' && $user->pasien)
                                <div class="muted" style="font-size:12.5px;">
                                    Pasien {{ ucfirst($user->pasien->jenis_pasien) }}
                                    @if ($user->pasien->no_identitas)
                                        · ID: {{ $user->pasien->no_identitas }}
                                    @endif
                                </div>
                            @elseif ($user->role === 'dokter' && $user->dokter)
                                <div class="muted" style="font-size:12.5px;">
                                    {{ $user->dokter->poli?->nama_poli ?? 'Belum ada poli' }} · {{ $user->dokter->spesialisasi }}
                                </div>
                            @elseif ($user->role === 'admin' && $user->admin)
                                <div class="muted" style="font-size:12.5px;">
                                    Profil Admin Terhubung
                                </div>
                            @endif
                        </td>

                        <td>
                            <span class="badge badge-{{ $user->status }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                @if ($user->id !== auth()->id())
                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        style="margin:0;"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
