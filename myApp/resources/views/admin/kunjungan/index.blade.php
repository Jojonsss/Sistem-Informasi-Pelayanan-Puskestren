@extends('layouts.app')

@section('title', 'Kelola Data Kunjungan')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Data Kunjungan</h1>
        <p class="muted">Pantau seluruh kunjungan dari pendaftaran pasien hingga pemeriksaan dan diagnosis dokter.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.kunjungan.index') }}" class="filters">
        <div class="filter-field">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                <option value="diperiksa" @selected(request('status') === 'diperiksa')>Diperiksa</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
            </select>
        </div>

        <div class="filter-field">
            <label for="poli_id">Poli</label>
            <select name="poli_id" id="poli_id">
                <option value="">Semua Poli</option>
                @foreach ($polis as $poli)
                    <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>
                        {{ $poli->nama_poli }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-field">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}">
        </div>

        <button type="submit" class="btn">Filter</button>
        <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Antrean</th>
                    <th>Pasien</th>
                    <th>Poli & Dokter</th>
                    <th>Keluhan & Diagnosis</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $kunjungan->tanggal_kunjungan?->format('d-m-Y') }}</td>
                    <td><strong>{{ $kunjungan->antrean?->nomor_antrean ?? '-' }}</strong></td>
                    <td><strong>{{ $kunjungan->pasien?->user?->name ?? '-' }}</strong></td>
                    <td>
                        <strong>{{ $kunjungan->poli?->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $kunjungan->dokter?->nama ?? '-' }}</span>
                    </td>
                    <td>
                        <div>{{ $kunjungan->keluhan ?: '-' }}</div>
                        @if ($kunjungan->diagnosis)
                            <div class="muted" style="font-size:12.5px;margin-top:4px;">
                                Diagnosis: <strong>{{ $kunjungan->diagnosis->diagnosis }}</strong>
                            </div>
                        @endif
                    </td>
                    <td><span class="badge badge-{{ $kunjungan->status }}">{{ ucfirst($kunjungan->status) }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.kunjungan.status', $kunjungan) }}" class="actions" style="margin:0;flex-wrap:nowrap;">
                            @csrf
                            @method('PATCH')
                            <select name="status" style="width:auto;padding:6px 8px;font-size:12.5px;">
                                <option value="menunggu" @selected($kunjungan->status === 'menunggu')>Menunggu</option>
                                <option value="diperiksa" @selected($kunjungan->status === 'diperiksa')>Diperiksa</option>
                                <option value="selesai" @selected($kunjungan->status === 'selesai')>Selesai</option>
                                <option value="dibatalkan" @selected($kunjungan->status === 'dibatalkan')>Dibatalkan</option>
                            </select>
                            <button type="submit" class="btn btn-sm">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-state">Belum ada data kunjungan.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $kunjungans->links() }}
    </div>
</div>
@endsection
