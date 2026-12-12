@extends('layouts.app')

@section('title', 'Antrean Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>Antrean Saya</h1>
        <p class="muted">Pemantauan status antrean secara otomatis setiap 5 detik.</p>
    </div>
    <div class="actions">
        <a href="{{ route('pasien.pendaftaran') }}" class="btn">+ Daftar Kunjungan</a>
        <a href="{{ route('pasien.dashboard') }}" class="btn btn-secondary">← Dashboard</a>
    </div>
</div>

<div class="alert alert-info" id="notification-status">
    <div>Aktifkan notifikasi agar kamu mendapat pemberitahuan saat antrean dipanggil oleh dokter atau admin.</div>
    <div class="actions" style="margin-top:10px;">
        <button type="button" class="btn btn-info btn-sm" id="enable-notifications">
            Aktifkan Notifikasi
        </button>
        <button type="button" class="btn btn-sm" id="enable-sound">
            Aktifkan Suara
        </button>
    </div>
    <p id="message" aria-live="polite" style="margin:10px 0 0;font-weight:600;">
        Status notifikasi belum diperiksa.
    </p>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Antrean</th>
                    <th>Tanggal</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="queue-table">
            @forelse ($antreans as $antrean)
                <tr data-antrean-id="{{ $antrean->id }}">
                    <td><strong>{{ $antrean->nomor_antrean }}</strong></td>
                    <td>{{ $antrean->kunjungan?->tanggal?->format('d-m-Y') }}</td>
                    <td>{{ $antrean->kunjungan?->poli?->nama_poli }}</td>
                    <td>{{ $antrean->kunjungan?->dokter?->nama }}</td>
                    <td class="status-cell">
                        <span class="badge badge-{{ $antrean->status }}">
                            {{ ucfirst($antrean->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">Belum ada data antrean.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const statusUrl = @json(route('pasien.status-antrean'));
    const message = document.getElementById('message');
    const notificationButton = document.getElementById('enable-notifications');
    const soundButton = document.getElementById('enable-sound');

    let soundEnabled = false;
    let audioContext = null;
    let previousStatuses = new Map();
    let initialized = false;
    let checking = false;

    function showMessage(text) {
        message.textContent = text;
    }

    function capitalize(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    async function enableNotifications() {
        if (!('Notification' in window)) {
            showMessage('Browser ini tidak mendukung notifikasi.');
            return;
        }

        try {
            const permission = await Notification.requestPermission();

            if (permission === 'granted') {
                showMessage('Notifikasi browser sudah diizinkan.');
            } else {
                showMessage('Izin notifikasi belum diberikan. Periksa pengaturan browser.');
            }
        } catch (error) {
            showMessage('Notifikasi gagal diaktifkan pada browser ini.');
        }
    }

    async function enableSound() {
        const AudioContextClass = window.AudioContext || window.webkitAudioContext;

        if (!AudioContextClass) {
            showMessage('Browser ini tidak mendukung pemutaran suara otomatis.');
            return;
        }

        try {
            audioContext = audioContext || new AudioContextClass();
            await audioContext.resume();
            soundEnabled = true;
            playAlert();
            showMessage('Suara aktif. Pastikan volume perangkat tidak dimatikan.');
        } catch (error) {
            showMessage('Suara tidak bisa diaktifkan. Coba tekan tombol lagi.');
        }
    }

    function playAlert() {
        if (!soundEnabled || !audioContext) return;

        try {
            if (audioContext.state !== 'running') return;

            [0, 0.35].forEach((delay) => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();

                oscillator.type = 'sine';
                oscillator.frequency.value = 880;
                gain.gain.setValueAtTime(0.0001, audioContext.currentTime + delay);
                gain.gain.exponentialRampToValueAtTime(
                    0.25,
                    audioContext.currentTime + delay + 0.03
                );
                gain.gain.exponentialRampToValueAtTime(
                    0.0001,
                    audioContext.currentTime + delay + 0.22
                );

                oscillator.connect(gain);
                gain.connect(audioContext.destination);
                oscillator.start(audioContext.currentTime + delay);
                oscillator.stop(audioContext.currentTime + delay + 0.23);
            });
        } catch (error) {
            // Notifikasi visual tetap berjalan jika suara tidak tersedia.
        }
    }

    function notifyCalled(item) {
        const nomor = item.nomor_antrean ?? item.nomor_antrian ?? '';
        const text = 'Nomor antrean ' + nomor +
            ' sedang dipanggil' +
            (item.poli ? ' di ' + item.poli : '') + '.';

        showMessage(text);

        if ('vibrate' in navigator) {
            navigator.vibrate([300, 150, 300]);
        }

        playAlert();

        if ('Notification' in window && Notification.permission === 'granted') {
            try {
                new Notification('Antrean Anda Dipanggil', {
                    body: text,
                    tag: 'antrean-' + (item.id_antrean ?? item.id)
                });
            } catch (error) {
                // Pesan pada halaman tetap ditampilkan.
            }
        }
    }

    function updateTableRow(id, status) {
        const row = document.querySelector(`tr[data-antrean-id="${id}"]`);
        if (!row) return;
        const cell = row.querySelector('.status-cell');
        if (!cell) return;
        cell.innerHTML = `<span class="badge badge-${status}">${capitalize(status)}</span>`;
    }

    async function checkQueue() {
        if (checking) return;
        checking = true;

        try {
            const response = await fetch(statusUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil status antrean.');
            }

            const data = await response.json();
            const items = Array.isArray(data)
                ? data
                : (Array.isArray(data.antreans) ? data.antreans : []);

            const currentStatuses = new Map();

            items.forEach((item) => {
                const id = String(item.id_antrean ?? item.id ?? '');
                if (!id) return;

                const status = String(item.status ?? '').toLowerCase();
                currentStatuses.set(id, status);
                updateTableRow(id, status);

                if (status === 'dipanggil') {
                    if (initialized && previousStatuses.get(id) !== 'dipanggil') {
                        notifyCalled(item);
                    }
                }
            });

            previousStatuses = currentStatuses;
            initialized = true;
        } catch (error) {
            showMessage('Belum bisa memperbarui antrean. Akan dicoba kembali.');
        } finally {
            checking = false;
        }
    }

    notificationButton.addEventListener('click', enableNotifications);
    soundButton.addEventListener('click', enableSound);

    checkQueue();
    setInterval(checkQueue, 5000);
})();
</script>
@endpush
