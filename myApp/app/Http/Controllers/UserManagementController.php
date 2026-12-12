<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna.
     */
    public function index()
    {
        $users = User::with(['pasien', 'dokter.poli', 'admin'])
            ->orderBy('id')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        $polis = Poli::where('status', 'aktif')->orderBy('nama_poli')->get();

        return view('admin.users.create', compact('polis'));
    }

    /**
     * Menyimpan pengguna baru dan profil role terkait.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                Rule::in([
                    'pasien',
                    'admin',
                    'dokter',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'aktif',
                    'nonaktif',
                ]),
            ],

            'jenis_pasien' => ['nullable', Rule::in(['santri', 'umum'])],
            'no_identitas' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'spesialisasi' => ['nullable', 'string', 'max:255'],
            'no_sip' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'status' => $validated['status'],
            ]);

            $this->syncRoleProfile($user, $validated);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        $user->load(['pasien', 'dokter', 'admin']);
        $polis = Poli::orderBy('nama_poli')->get();

        return view('admin.users.edit', compact('user', 'polis'));
    }

    /**
     * Memperbarui data pengguna dan profil role terkait.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in([
                    'pasien',
                    'admin',
                    'dokter',
                ]),
            ],

            'status' => [
                'required',
                Rule::in([
                    'aktif',
                    'nonaktif',
                ]),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'jenis_pasien' => ['nullable', Rule::in(['santri', 'umum'])],
            'no_identitas' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'spesialisasi' => ['nullable', 'string', 'max:255'],
            'no_sip' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $user) {
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->role = $validated['role'];
            $user->status = $validated['status'];

            // Password hanya diubah kalau field diisi.
            if (!empty($validated['password'])) {
                $user->password = Hash::make(
                    $validated['password']
                );
            }

            $user->save();

            $this->syncRoleProfile($user, $validated);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(User $user)
    {
        // Mencegah admin menghapus akun yang sedang digunakan.
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'user' => 'Akun yang sedang login tidak dapat dihapus.',
            ]);
        }

        if ($user->pasien && $user->pasien->kunjungans()->exists()) {
            return back()->withErrors([
                'user' => 'Pengguna memiliki riwayat kunjungan sebagai pasien sehingga tidak dapat dihapus.',
            ]);
        }

        if ($user->dokter && $user->dokter->kunjungans()->exists()) {
            return back()->withErrors([
                'user' => 'Pengguna memiliki riwayat kunjungan sebagai dokter sehingga tidak dapat dihapus.',
            ]);
        }

        if ($user->admin && $user->admin->laporans()->exists()) {
            return back()->withErrors([
                'user' => 'Pengguna memiliki riwayat laporan admin sehingga tidak dapat dihapus.',
            ]);
        }

        DB::transaction(function () use ($user) {
            $user->pasien()?->delete();
            $user->dokter()?->delete();
            $user->admin()?->delete();
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Memastikan akun memiliki profil sesuai role agar terhubung ke modul lain.
     */
    private function syncRoleProfile(User $user, array $validated): void
    {
        if ($user->role === 'pasien') {
            $existing = Pasien::where('user_id', $user->id)->first();
            Pasien::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'jenis_pasien' => $validated['jenis_pasien'] ?? $existing?->jenis_pasien ?? 'umum',
                    'no_identitas' => array_key_exists('no_identitas', $validated) ? $validated['no_identitas'] : $existing?->no_identitas,
                    'alamat' => array_key_exists('alamat', $validated) ? $validated['alamat'] : $existing?->alamat,
                    'no_hp' => array_key_exists('no_hp', $validated) ? $validated['no_hp'] : $existing?->no_hp,
                ]
            );
            return;
        }

        if ($user->role === 'dokter') {
            $existing = Dokter::where('user_id', $user->id)->first();
            $defaultPoliId = $validated['poli_id']
                ?? $existing?->poli_id
                ?? Poli::where('status', 'aktif')->value('id')
                ?? Poli::value('id');

            if (!$defaultPoliId) {
                $defaultPoliId = Poli::create([
                    'nama_poli' => 'Poli Umum',
                    'deskripsi' => 'Pelayanan pemeriksaan kesehatan umum.',
                    'status' => 'aktif',
                ])->id;
            }

            Dokter::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'poli_id' => $defaultPoliId,
                    'nama' => $user->name,
                    'spesialisasi' => $validated['spesialisasi'] ?? $existing?->spesialisasi ?? 'Dokter Umum',
                    'no_sip' => array_key_exists('no_sip', $validated) ? $validated['no_sip'] : $existing?->no_sip,
                    'no_hp' => array_key_exists('no_hp', $validated) ? $validated['no_hp'] : $existing?->no_hp,
                ]
            );
            return;
        }

        if ($user->role === 'admin') {
            $existing = Admin::where('user_id', $user->id)->first();
            Admin::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama' => $user->name,
                    'no_hp' => array_key_exists('no_hp', $validated) ? $validated['no_hp'] : $existing?->no_hp,
                ]
            );
        }
    }
}