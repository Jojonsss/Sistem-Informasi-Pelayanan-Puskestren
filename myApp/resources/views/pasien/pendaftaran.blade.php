@extends('layouts.app')

@section('title', 'Pendaftaran Kunjungan')

@section('content')
<div class="page-header">
    <div>
        <h1>Pendaftaran Kunjungan</h1>
        <p class="muted">Pasien: <strong>{{ $pasien->nama }}</strong></p>
    </div>
    <a href="{{ route('pasien.dashboard') }}" class="btn btn-secondary">← Kembali ke Dashboard</a>
</div>

<div class="card" style="max-width:720px;">
    <form method="POST" action="{{ route('pasien.pendaftaran.store') }}">
        @csrf

        <div class="form-group">
            <label for="id_poli">Poli *</label>
            <select name="id_poli" id="id_poli" required>
                <option value="">-- Pilih Poli --</option>

                @foreach ($polis as $poli)
                    <option
                        value="{{ $poli->id }}"
                        @selected((string) old('id_poli') === (string) $poli->id)
                    >
                        {{ $poli->nama_poli }} ({{ $poli->dokters_aktif_count > 0 ? $poli->dokters_aktif_count . ' dokter' : 'Dokter Siaga' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="id_dokter">Dokter *</label>
            <select name="id_dokter" id="id_dokter" required>
                <option value="">-- Pilih Dokter --</option>

                @foreach ($dokters as $dokter)
                    <option
                        value="{{ $dokter->id }}"
                        data-poli="{{ $dokter->poli_id }}"
                        @selected((string) old('id_dokter') === (string) $dokter->id)
                    >
                        {{ $dokter->nama }} — {{ $dokter->poli?->nama_poli ?? 'Umum' }}
                    </option>
                @endforeach
            </select>
            <small id="dokterHint" class="muted" style="display:block;margin-top:6px;font-size:12.5px;">
                Menampilkan seluruh dokter terdaftar aktif. Pilih poli untuk menyaring, atau pilih dokter langsung.
            </small>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal Kunjungan *</label>
            <input
                type="date"
                name="tanggal"
                id="tanggal"
                min="{{ now()->toDateString() }}"
                value="{{ old('tanggal', now()->toDateString()) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="keluhan_awal">Keluhan Awal *</label>
            <textarea
                name="keluhan_awal"
                id="keluhan_awal"
                rows="4"
                placeholder="Tuliskan keluhan kesehatan yang dirasakan..."
                required
            >{{ old('keluhan_awal') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Daftar Kunjungan</button>
            <a href="{{ route('pasien.dashboard') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@php
    $dokterItems = $dokters->map(fn ($d) => [
        'id' => (string) $d->id,
        'nama' => $d->nama,
        'poli_id' => (string) ($d->poli_id ?? ''),
        'poli_nama' => $d->poli?->nama_poli ?? 'Umum',
        'spesialisasi' => $d->spesialisasi ?? '',
    ])->values();
@endphp
<script>
    const allDokters = @json($dokterItems);
    const poliSelect = document.getElementById('id_poli');
    const dokterSelect = document.getElementById('id_dokter');
    const dokterHint = document.getElementById('dokterHint');
    const initialDokterId = @json((string) old('id_dokter', ''));

    function renderDokterOptions(selectedValue) {
        const poliId = String(poliSelect.value || '');
        const matching = poliId
            ? allDokters.filter(d => d.poli_id === poliId)
            : allDokters;

        const isFallback = poliId !== '' && matching.length === 0;
        const listToShow = isFallback ? allDokters : matching;

        dokterSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';

        listToShow.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.dataset.poli = d.poli_id;
            opt.textContent = isFallback
                ? `${d.nama} (${d.spesialisasi || 'Dokter'}) — Siaga dari ${d.poli_nama}`
                : `${d.nama} (${d.spesialisasi || 'Dokter'}) — ${d.poli_nama}`;
            if (String(selectedValue) === d.id) {
                opt.selected = true;
            }
            dokterSelect.appendChild(opt);
        });

        if (listToShow.length === 0) {
            dokterHint.textContent = 'Belum ada dokter aktif terdaftar. Hubungi administrator untuk menambahkan data dokter.';
        } else if (!poliId) {
            dokterHint.textContent = `Menampilkan seluruh ${listToShow.length} dokter terdaftar aktif. Pilih poli untuk menyaring, atau pilih dokter langsung.`;
        } else if (isFallback) {
            dokterHint.textContent = 'Poli ini belum memiliki dokter khusus; menampilkan semua dokter aktif yang siap melayani.';
        } else {
            dokterHint.textContent = `Menampilkan ${listToShow.length} dokter yang bertugas pada poli dipilih.`;
        }
    }

    poliSelect.addEventListener('change', () => {
        const currentDoc = dokterSelect.value;
        renderDokterOptions(currentDoc);
    });

    dokterSelect.addEventListener('change', () => {
        const chosen = allDokters.find(d => d.id === String(dokterSelect.value));
        if (chosen && !poliSelect.value && chosen.poli_id) {
            poliSelect.value = chosen.poli_id;
            renderDokterOptions(chosen.id);
        }
    });

    renderDokterOptions(initialDokterId);
</script>
@endpush
