<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Poli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    /**
     * Dashboard utama dokter.
     */
    public function dashboard()
    {
        $dokterProfil = Dokter::with('poli')
            ->where('user_id', auth()->id())
            ->first();

        $totalPasien = Pasien::count();

        $kunjunganHariIni = DB::table('kunjungans')
            ->whereDate('tanggal_kunjungan', today())
            ->count();

        $menunggu = DB::table('kunjungans')
            ->where('status', 'menunggu')
            ->count();

        $diperiksa = DB::table('kunjungans')
            ->where('status', 'diperiksa')
            ->count();

        $selesai = DB::table('kunjungans')
            ->where('status', 'selesai')
            ->count();

        $kunjunganTerbaru = DB::table('kunjungans as k')
            ->join('pasiens as p', 'p.id', '=', 'k.pasien_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->leftJoin('polis as pl', 'pl.id', '=', 'k.poli_id')
            ->leftJoin('dokters as d', 'd.id', '=', 'k.dokter_id')
            ->leftJoin('antreans as a', 'a.kunjungan_id', '=', 'k.id')
            ->select(
                'k.id',
                'p.id as pasien_id',
                'u.name',
                'k.tanggal_kunjungan',
                'k.status',
                'k.keluhan',
                'pl.nama_poli',
                'd.nama as nama_dokter',
                'a.nomor_antrian',
                'a.status as antrean_status'
            )
            ->orderByDesc('k.tanggal_kunjungan')
            ->orderByDesc('k.id')
            ->limit(5)
            ->get();

        return view('dokter.dashboard', compact(
            'dokterProfil',
            'totalPasien',
            'kunjunganHariIni',
            'menunggu',
            'diperiksa',
            'selesai',
            'kunjunganTerbaru'
        ));
    }

    /**
     * Daftar pasien, pencarian, dan filter.
     */
    public function pasien(Request $request)
    {
        Pasien::syncMissingProfiles();

$query = DB::table('pasiens as p')
    ->join('users as u', 'u.id', '=', 'p.user_id')
    ->select(
    'p.id',
    'p.user_id',
    'p.jenis_pasien',
    'p.no_identitas',
    'p.alamat',
    'p.no_hp',
    'u.name',
    'u.email',
    'u.status as user_status'
);
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('u.name', 'like', "%{$cari}%")
                  ->orWhere('p.no_identitas', 'like', "%{$cari}%")
                  ->orWhere('p.no_hp', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('jenis_pasien')) {
            $query->where(
                'p.jenis_pasien',
                $request->jenis_pasien
            );
        }

        $pasiens = $query
            ->orderBy('u.name')
            ->paginate(10)
            ->withQueryString();

        return view('dokter.pasien.index', compact('pasiens'));
    }

    /**
     * Detail pasien beserta riwayat kunjungan.
     */
    public function detailPasien($id)
    {
        $pasien = DB::table('pasiens as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->where('p.id', $id)
            ->select(
                'p.id',
                'p.jenis_pasien',
                'p.no_identitas',
                'p.alamat',
                'p.no_hp',
                'u.name',
                'u.email'
            )
            ->first();

        abort_if(!$pasien, 404, 'Data pasien tidak ditemukan.');

        $kunjungans = DB::table('kunjungans as k')
            ->leftJoin('polis as pl', 'pl.id', '=', 'k.poli_id')
            ->leftJoin('dokters as d', 'd.id', '=', 'k.dokter_id')
            ->leftJoin('antreans as a', 'a.kunjungan_id', '=', 'k.id')
            ->leftJoin('pemeriksaans as pm', 'pm.kunjungan_id', '=', 'k.id')
            ->leftJoin('diagnoses as dg', 'dg.kunjungan_id', '=', 'k.id')
            ->where('k.pasien_id', $id)
            ->select(
                'k.id',
                'k.tanggal_kunjungan',
                'k.keluhan',
                'k.status',
                'pl.nama_poli',
                'd.nama as nama_dokter',
                'a.nomor_antrian',
                'a.status as antrean_status',
                'pm.hasil_pemeriksaan',
                'pm.riwayat_penyakit',
                'dg.diagnosis',
                'dg.tindakan',
                'dg.catatan'
            )
            ->orderByDesc('k.tanggal_kunjungan')
            ->orderByDesc('k.id')
            ->get();

        return view('dokter.detail', compact(
            'pasien',
            'kunjungans'
        ));
    }
    
    public function simpanPasien(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'jenis_pasien' => 'required|in:santri,umum',
            'no_identitas' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($request) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->name,
                'email' => $request->email,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'role' => 'pasien',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('pasiens')->insert([
                'user_id' => $userId,
                'jenis_pasien' => $request->jenis_pasien,
                'no_identitas' => $request->no_identitas,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('dokter.pasien')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function updatePasien(Request $request, $id)
    {
        $pasien = DB::table('pasiens')->where('id', $id)->first();

        abort_if(!$pasien, 404, 'Data pasien tidak ditemukan.');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pasien->user_id,
            'jenis_pasien' => 'required|in:santri,umum',
            'no_identitas' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request, $pasien) {
            DB::table('users')->where('id', $pasien->user_id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'updated_at' => now(),
            ]);

            DB::table('pasiens')->where('id', $pasien->id)->update([
                'jenis_pasien' => $request->jenis_pasien,
                'no_identitas' => $request->no_identitas,
                'alamat' => $request->alamat,
                'no_hp' => $request->no_hp,
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('dokter.pasien')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function hapusPasien($id)
    {
        $pasien = DB::table('pasiens')->where('id', $id)->first();

        abort_if(!$pasien, 404, 'Data pasien tidak ditemukan.');

        $punyaKunjungan = DB::table('kunjungans')
            ->where('pasien_id', $id)
            ->exists();

        if ($punyaKunjungan) {
            return redirect()->route('dokter.pasien')
                ->with('error', 'Pasien memiliki riwayat kunjungan sehingga tidak dapat dihapus.');
        }

        DB::transaction(function () use ($pasien) {
            DB::table('pasiens')->where('id', $pasien->id)->delete();
            DB::table('users')->where('id', $pasien->user_id)->delete();
        });

        return redirect()->route('dokter.pasien')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
    /**
     * Menampilkan daftar kunjungan untuk pemeriksaan beserta data untuk tambah pemeriksaan/diagnosis.
     */
    public function pemeriksaan(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:menunggu,diperiksa,selesai,dibatalkan',
            'tanggal' => 'nullable|date',
            'cari' => 'nullable|string|max:100',
        ]);

        Pasien::syncMissingProfiles();
        Dokter::syncMissingProfiles();

        $query = DB::table('kunjungans as k')
            ->join('pasiens as p', 'p.id', '=', 'k.pasien_id')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->leftJoin('polis as pl', 'pl.id', '=', 'k.poli_id')
            ->leftJoin('dokters as d', 'd.id', '=', 'k.dokter_id')
            ->leftJoin('antreans as a', 'a.kunjungan_id', '=', 'k.id')
            ->leftJoin('pemeriksaans as pm', 'pm.kunjungan_id', '=', 'k.id')
            ->leftJoin('diagnoses as dg', 'dg.kunjungan_id', '=', 'k.id')
            ->select(
                'k.id as kunjungan_id',
                'p.id as pasien_id',
                'u.name',
                'k.tanggal_kunjungan',
                'k.keluhan',
                'k.status',
                'pl.nama_poli',
                'd.nama as nama_dokter',
                'a.nomor_antrian',
                'a.status as antrean_status',
                'pm.id as pemeriksaan_id',
                'pm.riwayat_penyakit',
                'pm.hasil_pemeriksaan',
                'dg.id as diagnosis_id',
                'dg.diagnosis',
                'dg.tindakan',
                'dg.catatan'
            );

        if ($request->filled('status')) {
            $query->where('k.status', $request->status);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('k.tanggal_kunjungan', $request->tanggal);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('u.name', 'like', "%{$cari}%")
                    ->orWhere('p.no_identitas', 'like', "%{$cari}%")
                    ->orWhere('k.keluhan', 'like', "%{$cari}%");
            });
        }

        $kunjungans = $query
            ->orderByDesc('k.tanggal_kunjungan')
            ->orderByDesc('k.id')
            ->get();

        ['pasiensList' => $pasiensList, 'polis' => $polis, 'dokters' => $dokters, 'dokterProfil' => $dokterProfil] = $this->formMasterData();

        return view('dokter.pemeriksaan.index', compact(
            'kunjungans',
            'pasiensList',
            'polis',
            'dokters',
            'dokterProfil'
        ));
    }

    /**
     * Memanggil antrean pasien agar menerima notifikasi di portal pasien.
     */
    public function panggilAntrean($kunjunganId)
    {
        $antrean = DB::table('antreans')
            ->where('kunjungan_id', $kunjunganId)
            ->first();

        if (!$antrean) {
            return redirect()->route('dokter.pemeriksaan')
                ->with('error', 'Data antrean untuk kunjungan ini tidak ditemukan.');
        }

        if (in_array($antrean->status, ['selesai', 'dibatalkan'])) {
            return redirect()->route('dokter.pemeriksaan')
                ->with('error', 'Antrean yang sudah selesai atau dibatalkan tidak dapat dipanggil.');
        }

        DB::table('antreans')
            ->where('id', $antrean->id)
            ->update([
                'status' => 'dipanggil',
                'updated_at' => now(),
            ]);

        return redirect()->route('dokter.pemeriksaan')
            ->with('success', 'Pasien nomor antrean ' . $antrean->nomor_antrian . ' berhasil dipanggil.');
    }

    /**
     * Menyimpan hasil pemeriksaan pasien (serta diagnosis jika langsung diisi).
     */
    public function simpanPemeriksaan(Request $request, $kunjunganId)
    {
        $request->validate([
            'keluhan' => 'nullable|string',
            'riwayat_penyakit' => 'nullable|string',
            'hasil_pemeriksaan' => 'required|string',
            'diagnosis' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $kunjungan = DB::table('kunjungans')
            ->where('id', $kunjunganId)
            ->first();

        abort_if(!$kunjungan, 404, 'Kunjungan tidak ditemukan.');

        if ($kunjungan->status === 'dibatalkan') {
            return redirect()->route('dokter.pemeriksaan')
                ->with('error', 'Kunjungan yang sudah dibatalkan tidak dapat diperiksa kembali.');
        }

        if ($kunjungan->status === 'selesai' && !$request->filled('diagnosis')) {
            return redirect()->route('dokter.pemeriksaan')
                ->with('error', 'Kunjungan yang sudah selesai tidak dapat diperiksa ulang tanpa pembaruan diagnosis.');
        }

        $dataPemeriksaan = [
            'keluhan' => $request->keluhan,
            'riwayat_penyakit' => $request->riwayat_penyakit,
            'hasil_pemeriksaan' => $request->hasil_pemeriksaan,
            'tanggal_periksa' => now(),
            'updated_at' => now(),
        ];

        $adaDiagnosis = $request->filled('diagnosis');

        DB::transaction(function () use ($kunjunganId, $kunjungan, $dataPemeriksaan, $adaDiagnosis, $request) {
            if ($kunjungan->status !== 'selesai') {
                $sudahAda = DB::table('pemeriksaans')
                    ->where('kunjungan_id', $kunjunganId)
                    ->exists();

                if ($sudahAda) {
                    DB::table('pemeriksaans')
                        ->where('kunjungan_id', $kunjunganId)
                        ->update($dataPemeriksaan);
                } else {
                    $dataPemeriksaan['kunjungan_id'] = $kunjunganId;
                    $dataPemeriksaan['created_at'] = now();
                    DB::table('pemeriksaans')->insert($dataPemeriksaan);
                }
            }

            if ($adaDiagnosis) {
                $dataDiagnosis = [
                    'diagnosis' => $request->diagnosis,
                    'tindakan' => $request->tindakan,
                    'catatan' => $request->catatan,
                    'tanggal_diagnosis' => now(),
                    'updated_at' => now(),
                ];

                $diagnosisAda = DB::table('diagnoses')
                    ->where('kunjungan_id', $kunjunganId)
                    ->exists();

                if ($diagnosisAda) {
                    DB::table('diagnoses')
                        ->where('kunjungan_id', $kunjunganId)
                        ->update($dataDiagnosis);
                } else {
                    $dataDiagnosis['kunjungan_id'] = $kunjunganId;
                    $dataDiagnosis['created_at'] = now();
                    DB::table('diagnoses')->insert($dataDiagnosis);
                }
            }

            $statusKunjunganBaru = $adaDiagnosis || $kunjungan->status === 'selesai' ? 'selesai' : 'diperiksa';
            $statusAntreanBaru = $statusKunjunganBaru === 'selesai' ? 'selesai' : 'dilayani';

            DB::table('kunjungans')
                ->where('id', $kunjunganId)
                ->update([
                    'status' => $statusKunjunganBaru,
                    'updated_at' => now(),
                ]);

            DB::table('antreans')
                ->where('kunjungan_id', $kunjunganId)
                ->whereNotIn('status', ['dibatalkan'])
                ->update([
                    'status' => $statusAntreanBaru,
                    'updated_at' => now(),
                ]);
        });

        $pesan = $adaDiagnosis
            ? 'Hasil pemeriksaan dan diagnosis berhasil disimpan.'
            : 'Hasil pemeriksaan berhasil disimpan.';

        return redirect()->route('dokter.pemeriksaan')
            ->with('success', $pesan);
    }

    /**
     * Menambah pemeriksaan & diagnosis baru untuk pasien terdaftar dari menu Pemeriksaan.
     */
    public function tambahPemeriksaanDiagnosis(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|integer|exists:pasiens,id',
            'poli_id' => 'required|integer|exists:polis,id',
            'dokter_id' => 'required|integer|exists:dokters,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan' => 'nullable|string|max:2000',
            'riwayat_penyakit' => 'nullable|string',
            'hasil_pemeriksaan' => 'required|string',
            'diagnosis' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $this->buatKunjunganDanPelayanan($validated);

        return redirect()->route('dokter.pemeriksaan')
            ->with('success', !empty($validated['diagnosis'])
                ? 'Pemeriksaan dan diagnosis pasien berhasil ditambahkan.'
                : 'Pemeriksaan pasien baru berhasil ditambahkan.');
    }

/**
 * Menampilkan daftar kunjungan untuk mencatat dan menambah diagnosis.
 */
public function diagnosis(Request $request)
{
    $request->validate([
        'cari' => 'nullable|string|max:100',
        'status_diagnosis' => 'nullable|in:belum,sudah',
    ]);

    Pasien::syncMissingProfiles();
    Dokter::syncMissingProfiles();

    $query = DB::table('kunjungans as k')
        ->join('pasiens as p', 'p.id', '=', 'k.pasien_id')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->leftJoin('polis as pl', 'pl.id', '=', 'k.poli_id')
        ->leftJoin('dokters as d', 'd.id', '=', 'k.dokter_id')
        ->leftJoin('antreans as a', 'a.kunjungan_id', '=', 'k.id')
        ->leftJoin('pemeriksaans as pm', 'pm.kunjungan_id', '=', 'k.id')
        ->leftJoin('diagnoses as dg', 'dg.kunjungan_id', '=', 'k.id')
        ->select(
            'k.id as kunjungan_id',
            'p.id as pasien_id',
            'u.name',
            'k.tanggal_kunjungan',
            'k.keluhan',
            'k.status',
            'pl.nama_poli',
            'd.nama as nama_dokter',
            'a.nomor_antrian',
            'pm.hasil_pemeriksaan',
            'dg.id as diagnosis_id',
            'dg.diagnosis',
            'dg.tindakan',
            'dg.catatan'
        );

    if ($request->filled('cari')) {
        $cari = $request->cari;
        $query->where(function ($q) use ($cari) {
            $q->where('u.name', 'like', "%{$cari}%")
                ->orWhere('dg.diagnosis', 'like', "%{$cari}%");
        });
    }

    if ($request->status_diagnosis === 'belum') {
        $query->whereNull('dg.id');
    } elseif ($request->status_diagnosis === 'sudah') {
        $query->whereNotNull('dg.id');
    }

    $kunjungans = $query
        ->orderByDesc('k.tanggal_kunjungan')
        ->orderByDesc('k.id')
        ->get();

    ['pasiensList' => $pasiensList, 'polis' => $polis, 'dokters' => $dokters, 'dokterProfil' => $dokterProfil] = $this->formMasterData();

    return view('dokter.diagnosis.index', compact(
        'kunjungans',
        'pasiensList',
        'polis',
        'dokters',
        'dokterProfil'
    ));
}

/**
 * Menambah diagnosis baru langsung untuk pasien lain dari menu Diagnosis.
 */
public function tambahDiagnosisPasien(Request $request)
{
    $validated = $request->validate([
        'pasien_id' => 'required|integer|exists:pasiens,id',
        'poli_id' => 'required|integer|exists:polis,id',
        'dokter_id' => 'required|integer|exists:dokters,id',
        'tanggal_kunjungan' => 'required|date',
        'keluhan' => 'nullable|string|max:2000',
        'riwayat_penyakit' => 'nullable|string',
        'hasil_pemeriksaan' => 'required|string',
        'diagnosis' => 'required|string',
        'tindakan' => 'nullable|string',
        'catatan' => 'nullable|string',
    ]);

    $this->buatKunjunganDanPelayanan($validated);

    return redirect()->route('dokter.diagnosis')
        ->with('success', 'Diagnosis pasien baru berhasil ditambahkan.');
}

/**
 * Menyimpan diagnosis pasien.
 */
public function simpanDiagnosis(Request $request, $kunjunganId)
{
    $request->validate([
        'diagnosis' => 'required|string',
        'tindakan' => 'nullable|string',
        'catatan' => 'nullable|string',
    ]);

    $pemeriksaan = DB::table('pemeriksaans')
        ->where('kunjungan_id', $kunjunganId)
        ->first();

    if (!$pemeriksaan) {
        return redirect()->route('dokter.diagnosis')
            ->with('error', 'Pasien harus menjalani pemeriksaan terlebih dahulu.');
    }

    $data = [
        'diagnosis' => $request->diagnosis,
        'tindakan' => $request->tindakan,
        'catatan' => $request->catatan,
        'tanggal_diagnosis' => now(),
        'updated_at' => now(),
    ];

    DB::transaction(function () use ($kunjunganId, $data) {
        $sudahAda = DB::table('diagnoses')
            ->where('kunjungan_id', $kunjunganId)
            ->exists();

        if ($sudahAda) {
            DB::table('diagnoses')
                ->where('kunjungan_id', $kunjunganId)
                ->update($data);
        } else {
            $data['kunjungan_id'] = $kunjunganId;
            $data['created_at'] = now();

            DB::table('diagnoses')->insert($data);
        }

        DB::table('kunjungans')
            ->where('id', $kunjunganId)
            ->update([
                'status' => 'selesai',
                'updated_at' => now(),
            ]);

        DB::table('antreans')
            ->where('kunjungan_id', $kunjunganId)
            ->whereNotIn('status', ['dibatalkan'])
            ->update([
                'status' => 'selesai',
                'updated_at' => now(),
            ]);
    });

    return redirect()->route('dokter.diagnosis')
        ->with('success', 'Diagnosis berhasil disimpan.');
}

/**
 * Menampilkan riwayat kunjungan, pemeriksaan, dan diagnosis pasien dengan filter per pasien atau per bulan.
 */
public function riwayat(Request $request)
{
    $request->validate([
        'pasien_id' => 'nullable|integer|exists:pasiens,id',
        'bulan' => 'nullable|date_format:Y-m',
    ]);

    Pasien::syncMissingProfiles();

    $pasienId = $request->input('pasien_id');
    $bulan = $request->input('bulan');

    $riwayat = $this->queryRiwayat($pasienId ? (int) $pasienId : null, $bulan);
    $pasiensList = $this->daftarPasienDropdown();

    return view('dokter.riwayat.index', compact(
        'riwayat',
        'pasiensList',
        'pasienId',
        'bulan'
    ));
}

/**
 * Menampilkan halaman cetak riwayat dalam 2 versi: per 1 pasien atau semua pasien per 1 bulan.
 */
public function cetakRiwayat(Request $request)
{
    $mode = $request->input('mode', 'bulanan');

    if ($mode === 'pasien') {
        $validated = $request->validate([
            'pasien_id' => 'required|integer|exists:pasiens,id',
        ], [
            'pasien_id.required' => 'Silakan pilih 1 pasien terlebih dahulu untuk mencetak riwayat per pasien.',
        ]);

        $pasienId = (int) $validated['pasien_id'];
        $pasienDetail = DB::table('pasiens as p')
            ->join('users as u', 'u.id', '=', 'p.user_id')
            ->where('p.id', $pasienId)
            ->select(
                'p.id',
                'p.jenis_pasien',
                'p.no_identitas',
                'p.alamat',
                'p.no_hp',
                'u.name',
                'u.email'
            )
            ->first();

        abort_if(!$pasienDetail, 404, 'Data pasien tidak ditemukan.');

        $riwayat = $this->queryRiwayat($pasienId, null);

        return view('dokter.riwayat.cetak', [
            'mode' => 'pasien',
            'pasienDetail' => $pasienDetail,
            'riwayat' => $riwayat,
            'periodeLabel' => 'Seluruh Riwayat Pasien',
            'dicetakOleh' => auth()->user()->name,
        ]);
    }

    $bulan = $request->input('bulan', now()->format('Y-m'));
    $request->merge(['bulan' => $bulan]);
    $request->validate([
        'bulan' => 'required|date_format:Y-m',
    ], [
        'bulan.required' => 'Silakan pilih bulan untuk mencetak riwayat semua pasien.',
    ]);

    $riwayat = $this->queryRiwayat(null, $bulan);
    $tanggalBulan = Carbon::createFromFormat('Y-m', $bulan);
    $periodeLabel = $tanggalBulan->locale('id')->translatedFormat('F Y');

    return view('dokter.riwayat.cetak', [
        'mode' => 'bulanan',
        'bulan' => $bulan,
        'pasienDetail' => null,
        'riwayat' => $riwayat,
        'periodeLabel' => 'Bulan ' . $periodeLabel,
        'dicetakOleh' => auth()->user()->name,
    ]);
}

private function formMasterData(): array
{
    $pasiensList = $this->daftarPasienDropdown();
    $polis = Poli::where('status', 'aktif')->orderBy('nama_poli')->get();
    $dokters = Dokter::with('poli')
        ->where(
            fn ($q) => $q->whereDoesntHave('user')
                ->orWhereHas('user', fn ($uq) => $uq->where('status', 'aktif'))
        )
        ->orderBy('nama')
        ->get();
    $dokterProfil = Dokter::with('poli')->where('user_id', auth()->id())->first();

    return compact('pasiensList', 'polis', 'dokters', 'dokterProfil');
}

private function daftarPasienDropdown()
{
    return DB::table('pasiens as p')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->select('p.id', 'u.name', 'p.jenis_pasien', 'p.no_identitas')
        ->orderBy('u.name')
        ->get();
}

private function buatKunjunganDanPelayanan(array $validated): void
{
    $adaDiagnosis = !empty($validated['diagnosis']);
    $statusKunjungan = $adaDiagnosis ? 'selesai' : 'diperiksa';
    $statusAntrean = $adaDiagnosis ? 'selesai' : 'dilayani';

    DB::transaction(function () use ($validated, $adaDiagnosis, $statusKunjungan, $statusAntrean) {
        $kunjunganId = DB::table('kunjungans')->insertGetId([
            'pasien_id' => $validated['pasien_id'],
            'dokter_id' => $validated['dokter_id'],
            'poli_id' => $validated['poli_id'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'keluhan' => $validated['keluhan'] ?? null,
            'status' => $statusKunjungan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $nomorBerikutnya = Antrean::whereHas(
            'kunjungan',
            fn ($q) => $q
                ->where('poli_id', $validated['poli_id'])
                ->whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])
        )->count() + 1;

        DB::table('antreans')->insert([
            'kunjungan_id' => $kunjunganId,
            'nomor_antrian' => 'P' . $validated['poli_id'] . '-' . str_pad((string) $nomorBerikutnya, 3, '0', STR_PAD_LEFT),
            'status' => $statusAntrean,
            'waktu_daftar' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('pemeriksaans')->insert([
            'kunjungan_id' => $kunjunganId,
            'keluhan' => $validated['keluhan'] ?? null,
            'riwayat_penyakit' => $validated['riwayat_penyakit'] ?? null,
            'hasil_pemeriksaan' => $validated['hasil_pemeriksaan'],
            'tanggal_periksa' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($adaDiagnosis) {
            DB::table('diagnoses')->insert([
                'kunjungan_id' => $kunjunganId,
                'diagnosis' => $validated['diagnosis'],
                'tindakan' => $validated['tindakan'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'tanggal_diagnosis' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    });
}

private function queryRiwayat(?int $pasienId, ?string $bulan)
{
    $query = DB::table('kunjungans as k')
        ->join('pasiens as p', 'p.id', '=', 'k.pasien_id')
        ->join('users as u', 'u.id', '=', 'p.user_id')
        ->leftJoin('polis as pl', 'pl.id', '=', 'k.poli_id')
        ->leftJoin('dokters as d', 'd.id', '=', 'k.dokter_id')
        ->leftJoin('antreans as a', 'a.kunjungan_id', '=', 'k.id')
        ->leftJoin('pemeriksaans as pm', 'pm.kunjungan_id', '=', 'k.id')
        ->leftJoin('diagnoses as dg', 'dg.kunjungan_id', '=', 'k.id')
        ->select(
            'p.id as pasien_id',
            'u.name',
            'p.jenis_pasien',
            'p.no_identitas',
            'k.id as kunjungan_id',
            'k.tanggal_kunjungan',
            'k.keluhan',
            'k.status',
            'pl.nama_poli',
            'd.nama as nama_dokter',
            'a.nomor_antrian',
            'pm.hasil_pemeriksaan',
            'pm.riwayat_penyakit',
            'dg.diagnosis',
            'dg.tindakan',
            'dg.catatan',
            'dg.tanggal_diagnosis'
        );

    if ($pasienId) {
        $query->where('k.pasien_id', $pasienId);
    }

    if ($bulan) {
        [$tahun, $bln] = explode('-', $bulan);
        $query->whereYear('k.tanggal_kunjungan', (int) $tahun)
            ->whereMonth('k.tanggal_kunjungan', (int) $bln);
    }

    return $query
        ->orderByDesc('k.tanggal_kunjungan')
        ->orderByDesc('k.id')
        ->get();
}


}
