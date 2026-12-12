@extends('layouts.app')

@section('title', 'Kelola Antrean')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Antrean</h1>
        <p class="muted">Panggil dan kelola antrean pasien secara terhubung dengan halaman Antrean Pasien dan Pemeriksaan Dokter.</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
</div>

<div class="card">
    <form method="GET" action="{{ route('admin.antrean.index') }}" class="filters">
        <div class="filter-field">
            <label for="status">Filter Status</label>
            <select name="status" id="status">
                <option value="">Semua Status</option>
                <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                <option value="dipanggil" @selected(request('status') === 'dipanggil')>Dipanggil</option>
                <option value="dilayani" @selected(request('status') === 'dilayani')>Dilayani</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
            </select>
        </div>

        <div class="filter-field">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}">
        </div>

        <button type="submit" class="btn">Terapkan Filter</button>
        <a href="{{ route('admin.antrean.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Antrean</th>
                    <th>Pasien</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Status Antrean</th>
                    <th>Aksi Cepat</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($antreans as $antrean)
                <tr>
                    <td><strong>{{ $antrean->nomor_antrian }}</strong></td>
                    <td><strong>{{ $antrean->kunjungan?->pasien?->user?->name ?? '-' }}</strong></td>
                    <td>
                        <strong>{{ $antrean->kunjungan?->poli?->nama_poli ?? '-' }}</strong><br>
                        <span class="muted">{{ $antrean->kunjungan?->dokter?->nama ?? '-' }}</span>
                    </td>
                    <td>{{ $antrean->kunjungan?->tanggal_kunjungan?->format('d-m-Y') ?? '-' }}</td>
                    <td><span class="badge badge-{{ $antrean->status }}">{{ ucfirst($antrean->status) }}</span></td>
                    <td>
                        <div class="actions">
                            @if ($antrean->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.antrean.status', $antrean) }}" style="margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dipanggil">
                                    <button type="submit" class="btn btn-warning btn-sm">Panggil</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.antrean.status', $antrean) }}" class="actions" style="margin:0;flex-wrap:nowrap;">
                                @csrf
                                @method('PATCH')
                                <select name="status" style="width:auto;padding:6px 8px;font-size:12.5px;">
                                    <option value="menunggu" @selected($antrean->status === 'menunggu')>Menunggu</option>
                                    <option value="dipanggil" @selected($antrean->status === 'dipanggil')>Dipanggil</option>
                                    <option value="dilayani" @selected($antrean->status === 'dilayani')>Dilayani</option>
                                    <option value="selesai" @selected($antrean->status === 'selesai')>Selesai</option>
                                    <option value="dibatalkan" @selected($antrean->status === 'dibatalkan')>Dibatalkan</option>
                                </select>
                                <button type="submit" class="btn btn-sm">Ubah</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">Belum ada data antrean.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $antreans->links() }}
    </div>
</div>
@endsection
