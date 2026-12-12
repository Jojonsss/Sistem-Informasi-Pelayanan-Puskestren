<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Laporan;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Dashboard utama admin dengan statistik sistem terintegrasi.
     */
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalPoli = Poli::count();
        $poliAktif = Poli::where('status', 'aktif')->count();
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();
        $antreanMenunggu = Antrean::where('status', 'menunggu')->count();
        $antreanDipanggil = Antrean::where('status', 'dipanggil')->count();
        $totalLaporan = Laporan::count();

        $kunjunganTerbaru = Kunjungan::with(['pasien.user', 'poli', 'dokter', 'antrean'])
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalPasien',
            'totalDokter',
            'totalPoli',
            'poliAktif',
            'totalKunjungan',
            'kunjunganHariIni',
            'antreanMenunggu',
            'antreanDipanggil',
            'totalLaporan',
            'kunjunganTerbaru'
        ));
    }

    /**
     * Kelola data pasien.
     */
    public function pasien(Request $request)
    {
        Pasien::syncMissingProfiles();

        $query = Pasien::with('user')->withCount('kunjungans');

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('no_identitas', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($uq) use ($cari) {
                        $uq->where('name', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('jenis_pasien')) {
            $query->where('jenis_pasien', $request->jenis_pasien);
        }

        $pasiens = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.pasien.index', compact('pasiens'));
    }

    /**
     * Perbarui data pasien dari halaman admin.
     */
    public function updatePasien(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pasien->user_id)],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'jenis_pasien' => ['required', Rule::in(['santri', 'umum'])],
            'no_identitas' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($pasien, $validated) {
            if ($pasien->user) {
                $pasien->user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'status' => $validated['status'],
                ]);
            }

            $pasien->update([
                'jenis_pasien' => $validated['jenis_pasien'],
                'no_identitas' => $validated['no_identitas'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
            ]);
        });

        return redirect()->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Hapus data pasien jika belum memiliki riwayat kunjungan.
     */
    public function destroyPasien(Pasien $pasien)
    {
        if ($pasien->kunjungans()->exists()) {
            return redirect()->route('admin.pasien.index')
                ->with('error', 'Pasien memiliki riwayat kunjungan sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($pasien) {
            $user = $pasien->user;
            $pasien->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    /**
     * Kelola data dokter dan penugasan poli.
     */
    public function dokter()
    {
        Dokter::syncMissingProfiles();

        $dokters = Dokter::with(['user', 'poli'])
            ->withCount('kunjungans')
            ->orderBy('nama')
            ->get();

        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.index', compact('dokters', 'polis'));
    }

    /**
     * Perbarui data dokter dan sinkronkan ke akun user.
     */
    public function updateDokter(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'spesialisasi' => ['required', 'string', 'max:255'],
            'no_sip' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        DB::transaction(function () use ($dokter, $validated) {
            $dokter->update([
                'nama' => $validated['nama'],
                'poli_id' => $validated['poli_id'],
                'spesialisasi' => $validated['spesialisasi'],
                'no_sip' => $validated['no_sip'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            if ($dokter->user) {
                $dokter->user->update([
                    'name' => $validated['nama'],
                    'status' => $validated['status'],
                ]);
            }
        });

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    /**
     * Kelola data poli.
     */
    public function poli()
    {
        $polis = Poli::withCount(['dokters', 'kunjungans'])
            ->orderBy('nama_poli')
            ->get();

        return view('admin.poli.index', compact('polis'));
    }

    /**
     * Tambah poli baru.
     */
    public function storePoli(Request $request)
    {
        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        Poli::create($validated);

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    /**
     * Perbarui data poli.
     */
    public function updatePoli(Request $request, Poli $poli)
    {
        $validated = $request->validate([
            'nama_poli' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $poli->update($validated);

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    /**
     * Hapus poli jika belum terhubung dengan dokter atau kunjungan.
     */
    public function destroyPoli(Poli $poli)
    {
        if ($poli->dokters()->exists() || $poli->kunjungans()->exists()) {
            return redirect()->route('admin.poli.index')
                ->with('error', 'Poli masih digunakan oleh dokter atau kunjungan sehingga tidak dapat dihapus.');
        }

        $poli->delete();

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli berhasil dihapus.');
    }

    /**
     * Kelola seluruh data kunjungan lintas pasien dan dokter.
     */
    public function kunjungan(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['menunggu', 'diperiksa', 'selesai', 'dibatalkan'])],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'tanggal' => ['nullable', 'date'],
        ]);

        $query = Kunjungan::with([
            'pasien.user',
            'dokter',
            'poli',
            'antrean',
            'pemeriksaan',
            'diagnosis',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_kunjungan', $request->tanggal);
        }

        $kunjungans = $query->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.kunjungan.index', compact('kunjungans', 'polis'));
    }

    /**
     * Perbarui status kunjungan dan sinkronkan status antrean.
     */
    public function updateKunjunganStatus(Request $request, Kunjungan $kunjungan)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'diperiksa', 'selesai', 'dibatalkan'])],
        ]);

        DB::transaction(function () use ($kunjungan, $validated) {
            $kunjungan->update(['status' => $validated['status']]);

            if ($kunjungan->antrean) {
                $antreanStatus = match ($validated['status']) {
                    'diperiksa' => 'dilayani',
                    'selesai' => 'selesai',
                    'dibatalkan' => 'dibatalkan',
                    default => 'menunggu',
                };

                $kunjungan->antrean->update(['status' => $antreanStatus]);
            }
        });

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Status kunjungan berhasil diperbarui.');
    }

    /**
     * Kelola antrean pasien (terhubung ke notifikasi antrean pasien dan pemeriksaan dokter).
     */
    public function antrean(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(['menunggu', 'dipanggil', 'dilayani', 'selesai', 'dibatalkan'])],
            'tanggal' => ['nullable', 'date'],
        ]);

        $query = Antrean::with(['kunjungan.pasien.user', 'kunjungan.poli', 'kunjungan.dokter']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereHas('kunjungan', fn ($q) => $q->whereDate('tanggal_kunjungan', $request->tanggal));
        }

        $antreans = $query->latest('id')->paginate(12)->withQueryString();

        return view('admin.antrean.index', compact('antreans'));
    }

    /**
     * Perbarui status antrean dan sinkronkan status kunjungan bila relevan.
     */
    public function updateAntreanStatus(Request $request, Antrean $antrean)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['menunggu', 'dipanggil', 'dilayani', 'selesai', 'dibatalkan'])],
        ]);

        DB::transaction(function () use ($antrean, $validated) {
            $antrean->update(['status' => $validated['status']]);

            if ($antrean->kunjungan) {
                $kunjunganStatus = match ($validated['status']) {
                    'dilayani' => 'diperiksa',
                    'selesai' => 'selesai',
                    'dibatalkan' => 'dibatalkan',
                    'menunggu' => 'menunggu',
                    default => $antrean->kunjungan->status,
                };

                $antrean->kunjungan->update(['status' => $kunjunganStatus]);
            }
        });

        return redirect()->route('admin.antrean.index')
            ->with('success', 'Status antrean ' . $antrean->nomor_antrian . ' berhasil diubah menjadi ' . ucfirst($validated['status']) . '.');
    }

    /**
     * Halaman lihat laporan pelayanan.
     */
    public function laporan(Request $request)
    {
        $data = $this->buildLaporanData($request);
        $data['riwayatLaporan'] = Laporan::with('admin.user')
            ->orderByDesc('tanggal_cetak')
            ->limit(10)
            ->get();

        return view('admin.laporan.index', $data);
    }

    /**
     * Catat laporan ke tabel laporans dan tampilkan versi cetak.
     */
    public function cetakLaporan(Request $request)
    {
        $data = $this->buildLaporanData($request);

        $user = auth()->user();
        $admin = Admin::firstOrCreate(
            ['user_id' => $user->id],
            ['nama' => $user->name]
        );

        $periodeLabel = $data['dari'] && $data['sampai']
            ? $data['dari'] . ' s/d ' . $data['sampai']
            : ($data['dari'] ?: ($data['sampai'] ?: 'Semua Periode'));

        Laporan::create([
            'admin_id' => $admin->id,
            'jenis_laporan' => $data['jenisLaporan'],
            'periode' => $periodeLabel,
            'tanggal_cetak' => now(),
            'file_laporan' => 'cetak-web-' . now()->format('YmdHis'),
        ]);

        $data['periodeLabel'] = $periodeLabel;
        $data['dicetakOleh'] = $user->name;

        return view('admin.laporan.cetak', $data);
    }

    /**
     * Helper menyusun data filter laporan agar tidak duplikat.
     */
    private function buildLaporanData(Request $request): array
    {
        $jenisLaporan = $request->input('jenis_laporan', 'Laporan Kunjungan');
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $poliId = $request->input('poli_id');

        $kunjunganQuery = Kunjungan::with([
            'pasien.user',
            'poli',
            'dokter',
            'antrean',
            'pemeriksaan',
            'diagnosis',
        ]);

        if ($dari) {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '>=', $dari);
        }

        if ($sampai) {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '<=', $sampai);
        }

        if ($poliId) {
            $kunjunganQuery->where('poli_id', $poliId);
        }

        $kunjungans = $kunjunganQuery->orderByDesc('tanggal_kunjungan')->get();

        $ringkasanStatus = [
            'total' => $kunjungans->count(),
            'menunggu' => $kunjungans->where('status', 'menunggu')->count(),
            'diperiksa' => $kunjungans->where('status', 'diperiksa')->count(),
            'selesai' => $kunjungans->where('status', 'selesai')->count(),
            'dibatalkan' => $kunjungans->where('status', 'dibatalkan')->count(),
        ];

        $pasiens = Pasien::with('user')->withCount('kunjungans')->orderByDesc('id')->get();
        $polis = Poli::withCount(['dokters', 'kunjungans'])->orderBy('nama_poli')->get();

        return compact(
            'jenisLaporan',
            'dari',
            'sampai',
            'poliId',
            'kunjungans',
            'ringkasanStatus',
            'pasiens',
            'polis'
        );
    }
}
