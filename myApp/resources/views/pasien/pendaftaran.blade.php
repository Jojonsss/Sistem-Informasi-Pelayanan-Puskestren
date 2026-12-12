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
                        {{ $poli->nama_poli }}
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
                        {{ $dokter->nama }} — {{ $dokter->poli?->nama_poli }}
                    </option>
                @endforeach
            </select>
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
<script>
    const poliSelect = document.getElementById('id_poli');
    const dokterSelect = document.getElementById('id_dokter');

    function filterDokter() {
        const poliId = poliSelect.value;

        Array.from(dokterSelect.options).forEach(option => {
            if (!option.value) return;

            const sesuai = String(option.dataset.poli) === String(poliId);
            option.hidden = !sesuai;

            if (!sesuai && option.selected) {
                dokterSelect.value = '';
            }
        });
    }

    poliSelect.addEventListener('change', filterDokter);
    filterDokter();
</script>
@endpush
