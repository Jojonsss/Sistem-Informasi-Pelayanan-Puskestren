<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PasienController extends Controller
{
    private function profilPasien(): Pasien
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        return Pasien::firstOrCreate(
            ['user_id' => $user->id],
            ['jenis_pasien' => 'umum']
        );
    }

    public function dashboard()
    {
        $pasien = $this->profilPasien();

        $totalKunjungan = Kunjungan::where(
            'pasien_id',
            $pasien->id
        )->count();

        $antreanAktif = Antrean::whereHas(
            'kunjungan',
            fn ($q) => $q->where('pasien_id', $pasien->id)
        )
            ->whereIn('status', ['menunggu', 'dipanggil', 'dilayani'])
            ->with(['kunjungan.poli', 'kunjungan.dokter'])
            ->latest('id')
            ->first();

        $kunjunganTerakhir = Kunjungan::where('pasien_id', $pasien->id)
            ->with(['poli', 'dokter', 'pemeriksaan', 'diagnosis'])
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->first();

        return view('pasien.dashboard', compact(
            'pasien',
            'totalKunjungan',
            'antreanAktif',
            'kunjunganTerakhir'
        ));
    }

    public function createKunjungan()
    {
        $pasien = $this->profilPasien();
        Dokter::syncMissingProfiles();

        $polis = Poli::where('status', 'aktif')
            ->withCount([
                'dokters as dokters_aktif_count' => fn ($q) => $q->where(
                    fn ($dq) => $dq->whereDoesntHave('user')
                        ->orWhereHas('user', fn ($uq) => $uq->where('status', 'aktif'))
                ),
            ])
            ->orderBy('nama_poli')
            ->get();

        $dokters = Dokter::with(['poli', 'user'])
            ->where(
                fn ($q) => $q->whereDoesntHave('user')
                    ->orWhereHas('user', fn ($uq) => $uq->where('status', 'aktif'))
            )
            ->orderBy('nama')
            ->get();

        return view('pasien.pendaftaran', compact(
            'pasien',
            'polis',
            'dokters'
        ));
    }

    public function storeKunjungan(Request $request)
    {
        $pasien = $this->profilPasien();

        $data = $request->validate([
            'id_poli' => [
                'required',
                'integer',
                'exists:polis,id',
            ],
            'id_dokter' => [
                'required',
                'integer',
                'exists:dokters,id',
            ],
            'tanggal' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'keluhan_awal' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'id_poli.required' => 'Silakan pilih poli terlebih dahulu.',
            'id_poli.exists' => 'Poli yang dipilih tidak ditemukan.',
            'id_dokter.required' => 'Silakan pilih dokter terlebih dahulu.',
            'id_dokter.exists' => 'Dokter yang dipilih tidak ditemukan.',
            'tanggal.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'keluhan_awal.required' => 'Keluhan awal wajib diisi.',
            'keluhan_awal.max' => 'Keluhan awal maksimal 2000 karakter.',
        ]);

        // Pastikan poli aktif dan dokter benar-benar terdaftar pada poli yang dipilih.
        $poliAktif = Poli::where('id', $data['id_poli'])
            ->where('status', 'aktif')
            ->exists();

        if (!$poliAktif) {
            return back()
                ->withErrors([
                    'id_poli' => 'Poli yang dipilih sedang tidak aktif.',
                ])
                ->withInput();
        }

        $dokterAktif = Dokter::where('id', $data['id_dokter'])
            ->where(
                fn ($q) => $q->whereDoesntHave('user')
                    ->orWhereHas('user', fn ($uq) => $uq->where('status', 'aktif'))
            )
            ->first();

        if (!$dokterAktif) {
            return back()
                ->withErrors([
                    'id_dokter' => 'Dokter yang dipilih sedang tidak aktif.',
                ])
                ->withInput();
        }

        $poliPunyaDokterAktif = Dokter::where('poli_id', $data['id_poli'])
            ->where(
                fn ($q) => $q->whereDoesntHave('user')
                    ->orWhereHas('user', fn ($uq) => $uq->where('status', 'aktif'))
            )
            ->exists();

        if ($poliPunyaDokterAktif && (int) $dokterAktif->poli_id !== (int) $data['id_poli']) {
            return back()
                ->withErrors([
                    'id_dokter' => 'Dokter tidak sesuai dengan poli yang dipilih.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($data, $pasien) {
            $kunjungan = Kunjungan::create([
                'pasien_id' => $pasien->id,
                'dokter_id' => $data['id_dokter'],
                'poli_id' => $data['id_poli'],
                'tanggal_kunjungan' => $data['tanggal'],
                'keluhan' => $data['keluhan_awal'],
                'status' => 'menunggu',
            ]);

            $nomorBerikutnya = Antrean::whereHas(
                'kunjungan',
                fn ($q) => $q
                    ->where('poli_id', $data['id_poli'])
                    ->whereDate('tanggal_kunjungan', $data['tanggal'])
            )->count() + 1;

            Antrean::create([
                'kunjungan_id' => $kunjungan->id,
                'nomor_antrian' => 'P' . $data['id_poli'] . '-' . str_pad((string) $nomorBerikutnya, 3, '0', STR_PAD_LEFT),
                'status' => 'menunggu',
                'waktu_daftar' => now(),
            ]);
        });

        return redirect()
            ->route('pasien.antrean')
            ->with('success', 'Pendaftaran kunjungan berhasil.');
    }

    public function antrean()
    {
        $pasien = $this->profilPasien();

        $antreans = Antrean::whereHas(
            'kunjungan',
            fn ($q) => $q->where('pasien_id', $pasien->id)
        )
            ->with(['kunjungan.poli', 'kunjungan.dokter'])
            ->latest('id')
            ->get();

        return view('pasien.antrean', compact('antreans'));
    }

    public function riwayat()
    {
        $pasien = $this->profilPasien();

        $kunjungans = Kunjungan::where(
            'pasien_id',
            $pasien->id
        )
            ->with(['poli', 'dokter', 'antrean', 'pemeriksaan', 'diagnosis'])
            ->orderByDesc('tanggal_kunjungan')
            ->latest('id')
            ->get();

        return view('pasien.riwayat', compact('kunjungans'));
    }

    public function statusAntrean()
    {
        $pasien = $this->profilPasien();

        $antreans = Antrean::whereHas(
            'kunjungan',
            fn ($q) => $q->where('pasien_id', $pasien->id)
        )
            ->with(['kunjungan.poli', 'kunjungan.dokter'])
            ->latest('id')
            ->get()
            ->map(function (Antrean $antrean) {
                return [
                    'id' => $antrean->id,
                    'id_antrean' => $antrean->id,
                    'nomor_antrian' => $antrean->nomor_antrian,
                    'nomor_antrean' => $antrean->nomor_antrian,
                    'status' => $antrean->status,
                    'poli' => $antrean->kunjungan?->poli?->nama_poli,
                    'dokter' => $antrean->kunjungan?->dokter?->nama,
                    'tanggal' => $antrean->kunjungan?->tanggal_kunjungan?->format('d-m-Y'),
                ];
            });

        return response()->json($antreans);
    }
}
