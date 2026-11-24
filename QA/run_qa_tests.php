<?php

require __DIR__ . '/../myApp/vendor/autoload.php';
$app = require_once __DIR__ . '/../myApp/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Kunjungan;
use App\Models\Antrean;

// Set up base request & session store
$sessionManager = $app->make('session');
$session = $sessionManager->driver('array');
$app->instance('session.store', $session);

// Share empty error bag for views that check $errors
view()->share('errors', new \Illuminate\Support\ViewErrorBag);

function bindRequest($uri = '/', $method = 'GET', $params = []) {
    global $app, $session;
    $req = Request::create($uri, $method, $params);
    $req->setLaravelSession($session);
    $app->instance('request', $req);
    return $req;
}

bindRequest();

$results = [];

function recordResult(&$results, $id, $name, $status, $actualResult, $notes = '') {
    $results[$id] = [
        'id' => $id,
        'name' => $name,
        'status' => $status,
        'actual' => $actualResult,
        'notes' => $notes
    ];
    $statusColor = $status === 'PASSED' ? "PASSED" : "FAILED";
    echo "[$statusColor] $id - $name\n   Result: $actualResult\n\n";
}

echo "========================================================\n";
echo "   SISTEM INFORMASI PELAYANAN PUSKESTREN - QA RUNNER    \n";
echo "========================================================\n\n";

$adminUser = User::where('role', 'admin')->where('status', 'aktif')->first();
$dokterUser = User::where('role', 'dokter')->where('status', 'aktif')->first();
$pasienUser = User::where('role', 'pasien')->where('status', 'aktif')->first();

if (!$adminUser || !$dokterUser || !$pasienUser) {
    die("Data user master tidak lengkap!\n");
}

// ----------------------------------------------------
// TC-AUTH-001: Login Sukses sebagai Admin
// ----------------------------------------------------
try {
    bindRequest('/login', 'POST', [
        'email' => $adminUser->email,
        'password' => 'password',
    ]);
    Auth::logout();
    $session->flush();

    $response = app('App\Http\Controllers\AuthController')->login(request());
    $status = Auth::check() && Auth::user()->role === 'admin' && $response->isRedirect(route('admin.dashboard'));
    recordResult($results, 'TC-AUTH-001', 'Login Sukses sebagai Admin', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Berhasil login sebagai admin ({$adminUser->email}), redirect ke /admin/dashboard." : "Gagal redirect atau autentikasi tidak valid."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-001', 'Login Sukses sebagai Admin', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-002: Login Sukses sebagai Dokter
// ----------------------------------------------------
try {
    bindRequest('/login', 'POST', [
        'email' => $dokterUser->email,
        'password' => 'password',
    ]);
    Auth::logout();
    $session->flush();

    $response = app('App\Http\Controllers\AuthController')->login(request());
    $status = Auth::check() && Auth::user()->role === 'dokter' && $response->isRedirect(route('dokter.dashboard'));
    recordResult($results, 'TC-AUTH-002', 'Login Sukses sebagai Dokter', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Berhasil login sebagai dokter ({$dokterUser->email}), redirect ke /dokter/dashboard." : "Gagal redirect atau autentikasi tidak valid."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-002', 'Login Sukses sebagai Dokter', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-003: Login Sukses sebagai Pasien
// ----------------------------------------------------
try {
    bindRequest('/login', 'POST', [
        'email' => $pasienUser->email,
        'password' => 'password',
    ]);
    Auth::logout();
    $session->flush();

    $response = app('App\Http\Controllers\AuthController')->login(request());
    $status = Auth::check() && Auth::user()->role === 'pasien' && $response->isRedirect(route('pasien.dashboard'));
    recordResult($results, 'TC-AUTH-003', 'Login Sukses sebagai Pasien', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Berhasil login sebagai pasien ({$pasienUser->email}), redirect ke /pasien/dashboard." : "Gagal redirect atau autentikasi tidak valid."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-003', 'Login Sukses sebagai Pasien', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-004: Login Gagal — Password Salah
// ----------------------------------------------------
try {
    bindRequest('/login', 'POST', [
        'email' => $adminUser->email,
        'password' => 'passwordsalah123',
    ]);
    Auth::logout();
    $session->flush();

    $response = app('App\Http\Controllers\AuthController')->login(request());
    $hasError = $session->has('errors') && $session->get('errors')->has('email');
    $errMsg = $hasError ? $session->get('errors')->first('email') : '';
    $status = !Auth::check() && $errMsg === 'Email atau password salah atau akun tidak aktif.';
    recordResult($results, 'TC-AUTH-004', 'Login Gagal — Password Salah', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Login ditolak dengan benar. Pesan error: '$errMsg'" : "Pesan error tidak sesuai: '$errMsg'"
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-004', 'Login Gagal — Password Salah', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-005: Login Gagal — Akun Nonaktif
// ----------------------------------------------------
try {
    $nonaktifUser = User::firstOrCreate(
        ['email' => 'nonaktif.test@example.com'],
        [
            'name' => 'User Nonaktif',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'pasien',
            'status' => 'nonaktif',
        ]
    );
    $nonaktifUser->update(['status' => 'nonaktif']);

    bindRequest('/login', 'POST', [
        'email' => $nonaktifUser->email,
        'password' => 'password',
    ]);
    Auth::logout();
    $session->flush();

    $response = app('App\Http\Controllers\AuthController')->login(request());
    $hasError = $session->has('errors') && $session->get('errors')->has('email');
    $errMsg = $hasError ? $session->get('errors')->first('email') : '';
    $status = !Auth::check() && $errMsg === 'Email atau password salah atau akun tidak aktif.';
    recordResult($results, 'TC-AUTH-005', 'Login Gagal — Akun Nonaktif', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Login akun nonaktif ditolak dengan benar. Pesan error: '$errMsg'" : "User nonaktif berhasil login atau pesan salah."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-005', 'Login Gagal — Akun Nonaktif', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-006: Login Gagal — Field Kosong
// ----------------------------------------------------
try {
    bindRequest('/login', 'POST', [
        'email' => '',
        'password' => '',
    ]);
    Auth::logout();
    $session->flush();

    $caughtValidation = false;
    try {
        app('App\Http\Controllers\AuthController')->login(request());
    } catch (\Illuminate\Validation\ValidationException $ve) {
        $caughtValidation = true;
        $errors = $ve->errors();
        $status = isset($errors['email']) && isset($errors['password']);
        recordResult($results, 'TC-AUTH-006', 'Login Gagal — Field Kosong', 
            $status ? 'PASSED' : 'FAILED', 
            $status ? "Validasi form menolak submit kosong untuk email dan password." : "Field kosong tidak tervalidasi lengkap."
        );
    }
    if (!$caughtValidation) {
        recordResult($results, 'TC-AUTH-006', 'Login Gagal — Field Kosong', 'FAILED', "Tidak memicu ValidationException.");
    }
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-006', 'Login Gagal — Field Kosong', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-AUTH-007: Logout
// ----------------------------------------------------
try {
    bindRequest('/logout', 'POST');
    Auth::login($pasienUser);
    $isLoggedInBefore = Auth::check();
    
    $response = app('App\Http\Controllers\AuthController')->logout(request());
    $isLoggedOutAfter = !Auth::check();
    $status = $isLoggedInBefore && $isLoggedOutAfter && $response->isRedirect(route('login'));
    recordResult($results, 'TC-AUTH-007', 'Logout', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Sesi berhasil dihapus, user ter-logout, redirect ke " . route('login') : "Logout gagal membersihkan sesi."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-AUTH-007', 'Logout', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-PAS-001: Akses Dashboard Pasien
// ----------------------------------------------------
try {
    bindRequest('/pasien/dashboard', 'GET');
    Auth::login($pasienUser);
    $pasienProfile = Pasien::where('user_id', $pasienUser->id)->first();
    $response = app('App\Http\Controllers\PasienController')->dashboard();
    $content = $response->render();
    
    $containsName = str_contains($content, $pasienUser->name);
    $status = $response instanceof \Illuminate\Contracts\View\View && $containsName;
    recordResult($results, 'TC-PAS-001', 'Akses Dashboard Pasien', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Dashboard pasien berhasil dirender tanpa error 500, nama pasien '{$pasienUser->name}' tampil via accessor." : "Dashboard gagal dimuat atau nama pasien tidak tampil."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-PAS-001', 'Akses Dashboard Pasien', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-PAS-002: Pendaftaran Kunjungan Berhasil
// ----------------------------------------------------
$createdKunjunganId = null;
try {
    $dokter = Dokter::whereNotNull('poli_id')->first();
    $poli = Poli::find($dokter->poli_id);
    
    bindRequest('/pasien/pendaftaran', 'POST', [
        'id_poli' => $poli->id,
        'id_dokter' => $dokter->id,
        'tanggal' => now()->toDateString(),
        'keluhan_awal' => 'Demam tinggi sejak 2 hari dan pusing berat',
    ]);
    Auth::login($pasienUser);
    
    $prevKunjunganCount = Kunjungan::count();
    $response = app('App\Http\Controllers\PasienController')->storeKunjungan(request());
    $newKunjunganCount = Kunjungan::count();
    
    $latestKunjungan = Kunjungan::where('pasien_id', $pasienProfile->id)->latest('id')->first();
    $createdKunjunganId = $latestKunjungan ? $latestKunjungan->id : null;
    $hasAntrean = $latestKunjungan && $latestKunjungan->antrean()->exists();
    
    $status = ($newKunjunganCount > $prevKunjunganCount) && $hasAntrean && $response->isRedirect(route('pasien.antrean'));
    recordResult($results, 'TC-PAS-002', 'Pendaftaran Kunjungan Berhasil', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Kunjungan ID #{$createdKunjunganId} berhasil dibuat dengan nomor antrean '{$latestKunjungan->antrean->nomor_antrean}', redirect ke " . route('pasien.antrean') : "Gagal membuat kunjungan atau antrean."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-PAS-002', 'Pendaftaran Kunjungan Berhasil', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-PAS-003: Pendaftaran Kunjungan Gagal — Field Wajib Kosong
// ----------------------------------------------------
try {
    bindRequest('/pasien/pendaftaran', 'POST', []);
    Auth::login($pasienUser);
    $caughtValidation = false;
    try {
        app('App\Http\Controllers\PasienController')->storeKunjungan(request());
    } catch (\Illuminate\Validation\ValidationException $ve) {
        $caughtValidation = true;
        $errors = $ve->errors();
        $hasRequiredFields = isset($errors['id_poli']) && isset($errors['id_dokter']) && isset($errors['tanggal']) && isset($errors['keluhan_awal']);
        $status = $hasRequiredFields;
        recordResult($results, 'TC-PAS-003', 'Pendaftaran Kunjungan Gagal — Field Wajib Kosong', 
            $status ? 'PASSED' : 'FAILED', 
            $status ? "Validasi form menolak submit kosong untuk 4 field wajib (id_poli, id_dokter, tanggal, keluhan_awal)." : "Validasi field kosong tidak lengkap."
        );
    }
    if (!$caughtValidation) {
        recordResult($results, 'TC-PAS-003', 'Pendaftaran Kunjungan Gagal — Field Wajib Kosong', 'FAILED', "Tidak memicu ValidationException.");
    }
} catch (\Throwable $e) {
    recordResult($results, 'TC-PAS-003', 'Pendaftaran Kunjungan Gagal — Field Wajib Kosong', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-PAS-004: Lihat Antrean
// ----------------------------------------------------
try {
    bindRequest('/pasien/antrean', 'GET');
    Auth::login($pasienUser);
    $response = app('App\Http\Controllers\PasienController')->antrean();
    $content = $response->render();
    $status = ($response instanceof \Illuminate\Contracts\View\View) && str_contains($content, 'Antrean Saya');
    recordResult($results, 'TC-PAS-004', 'Lihat Antrean', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Halaman antrean berhasil dimuat dan accessor nomor antrean berfungsi tanpa error." : "Gagal memuat halaman antrean."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-PAS-004', 'Lihat Antrean', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-PAS-005: Lihat Riwayat Kunjungan
// ----------------------------------------------------
try {
    bindRequest('/pasien/riwayat', 'GET');
    Auth::login($pasienUser);
    $response = app('App\Http\Controllers\PasienController')->riwayat();
    $content = $response->render();
    $status = ($response instanceof \Illuminate\Contracts\View\View) && str_contains($content, 'Riwayat Kunjungan');
    recordResult($results, 'TC-PAS-005', 'Lihat Riwayat Kunjungan', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Halaman riwayat kunjungan dimuat, accessor tanggal dan keluhan_awal bekerja." : "Gagal memuat halaman riwayat."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-PAS-005', 'Lihat Riwayat Kunjungan', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-DOK-001: Dashboard Dokter — Statistik
// ----------------------------------------------------
try {
    bindRequest('/dokter/dashboard', 'GET');
    Auth::login($dokterUser);
    $response = app('App\Http\Controllers\DokterController')->dashboard();
    $content = $response->render();
    $hasSedangDiperiksa = str_contains($content, 'Sedang Diperiksa');
    $status = ($response instanceof \Illuminate\Contracts\View\View) && $hasSedangDiperiksa;
    recordResult($results, 'TC-DOK-001', 'Dashboard Dokter — Statistik', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Dashboard dokter dimuat dan kartu statistik 'Sedang Diperiksa' tampil." : "Dashboard gagal dimuat atau kartu 'Sedang Diperiksa' hilang."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-DOK-001', 'Dashboard Dokter — Statistik', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-DOK-002: Pencarian Pasien
// ----------------------------------------------------
try {
    $searchTerm = explode(' ', $pasienUser->name)[0];
    bindRequest('/dokter/pasien', 'GET', ['cari' => $searchTerm]);
    Auth::login($dokterUser);
    $response = app('App\Http\Controllers\DokterController')->pasien(request());
    $content = $response->render();
    $status = ($response instanceof \Illuminate\Contracts\View\View) && str_contains($content, $searchTerm);
    recordResult($results, 'TC-DOK-002', 'Pencarian Pasien', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Pencarian pasien dengan query '$searchTerm' berhasil menampilkan data pasien terkait." : "Pencarian gagal memfilter data pasien."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-DOK-002', 'Pencarian Pasien', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-DOK-003: Simpan Pemeriksaan
// ----------------------------------------------------
try {
    Auth::login($dokterUser);
    $kunjunganToExamine = Kunjungan::where('status', 'menunggu')->latest('id')->first();
    if (!$kunjunganToExamine) {
        $kunjunganToExamine = Kunjungan::create([
            'pasien_id' => $pasienProfile->id,
            'dokter_id' => Dokter::first()->id,
            'poli_id' => Poli::first()->id,
            'tanggal_kunjungan' => now()->toDateString(),
            'keluhan' => 'Keluhan tes pemeriksaan',
            'status' => 'menunggu'
        ]);
    }

    bindRequest("/dokter/pemeriksaan/{$kunjunganToExamine->id}", 'POST', [
        'keluhan' => 'Demam dan batuk pilek',
        'hasil_pemeriksaan' => 'Suhu 38.2C, tonsil hiperemis',
        'riwayat_penyakit' => 'Alergi dingin',
    ]);

    $response = app('App\Http\Controllers\DokterController')->simpanPemeriksaan(request(), $kunjunganToExamine->id);

    $kunjunganToExamine->refresh();
    $pemeriksaanExists = DB::table('pemeriksaans')->where('kunjungan_id', $kunjunganToExamine->id)->exists();
    $status = $pemeriksaanExists && $kunjunganToExamine->status === 'diperiksa' && $response->isRedirect(route('dokter.pemeriksaan'));
    
    recordResult($results, 'TC-DOK-003', 'Simpan Pemeriksaan', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Pemeriksaan kunjungan #{$kunjunganToExamine->id} berhasil disimpan, status kunjungan berubah menjadi 'diperiksa'." : "Gagal menyimpan pemeriksaan."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-DOK-003', 'Simpan Pemeriksaan', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-DOK-004: Simpan Diagnosis
// ----------------------------------------------------
try {
    Auth::login($dokterUser);
    $kunjunganWithExam = DB::table('pemeriksaans')->latest('id')->first();
    $kunjunganId = $kunjunganWithExam ? $kunjunganWithExam->kunjungan_id : $createdKunjunganId;

    bindRequest("/dokter/diagnosis/{$kunjunganId}", 'POST', [
        'diagnosis' => 'Faringitis Akut',
        'tindakan' => 'Pemberian antibiotik dan vitamin C',
        'catatan' => 'Banyak minum air hangat',
    ]);

    $response = app('App\Http\Controllers\DokterController')->simpanDiagnosis(request(), $kunjunganId);

    $diagnosisExists = DB::table('diagnoses')->where('kunjungan_id', $kunjunganId)->exists();
    $status = $diagnosisExists && $response->isRedirect(route('dokter.diagnosis'));

    recordResult($results, 'TC-DOK-004', 'Simpan Diagnosis', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Diagnosis untuk kunjungan #{$kunjunganId} berhasil disimpan di database, redirect ke /dokter/diagnosis." : "Gagal menyimpan diagnosis."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-DOK-004', 'Simpan Diagnosis', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-ADM-001: Tambah Pengguna Baru — Sukses
// ----------------------------------------------------
try {
    $testNewEmail = 'qatest.' . time() . '@example.com';
    bindRequest('/admin/users', 'POST', [
        'name' => 'Pengguna QA Baru',
        'email' => $testNewEmail,
        'password' => 'password123',
        'role' => 'pasien',
        'status' => 'aktif',
    ]);
    Auth::login($adminUser);

    $response = app('App\Http\Controllers\UserManagementController')->store(request());

    $createdUser = User::where('email', $testNewEmail)->first();
    $status = $createdUser !== null && $response->isRedirect(route('admin.users.index'));
    recordResult($results, 'TC-ADM-001', 'Tambah Pengguna Baru — Sukses', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "User baru '{$testNewEmail}' berhasil dibuat di database dan redirect ke /admin/users." : "User gagal dibuat."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-ADM-001', 'Tambah Pengguna Baru — Sukses', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-ADM-002: Tambah Pengguna — Email Duplikat
// ----------------------------------------------------
try {
    bindRequest('/admin/users', 'POST', [
        'name' => 'Pengguna Duplikat',
        'email' => $adminUser->email,
        'password' => 'password123',
        'role' => 'pasien',
        'status' => 'aktif',
    ]);
    Auth::login($adminUser);
    $caughtValidation = false;
    try {
        app('App\Http\Controllers\UserManagementController')->store(request());
    } catch (\Illuminate\Validation\ValidationException $ve) {
        $caughtValidation = true;
        $errors = $ve->errors();
        $status = isset($errors['email']);
        recordResult($results, 'TC-ADM-002', 'Tambah Pengguna — Email Duplikat', 
            $status ? 'PASSED' : 'FAILED', 
            $status ? "Validasi menolak email duplikat ({$adminUser->email}) sesuai harapan." : "Validasi duplikat tidak terdeteksi."
        );
    }
    if (!$caughtValidation) {
        recordResult($results, 'TC-ADM-002', 'Tambah Pengguna — Email Duplikat', 'FAILED', "Tidak memicu ValidationException.");
    }
} catch (\Throwable $e) {
    recordResult($results, 'TC-ADM-002', 'Tambah Pengguna — Email Duplikat', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-ADM-003: Tambah Pengguna — Password Terlalu Pendek
// ----------------------------------------------------
try {
    bindRequest('/admin/users', 'POST', [
        'name' => 'Short Pass User',
        'email' => 'shortpass.' . time() . '@example.com',
        'password' => '1234567',
        'role' => 'pasien',
        'status' => 'aktif',
    ]);
    Auth::login($adminUser);
    $caughtValidation = false;
    try {
        app('App\Http\Controllers\UserManagementController')->store(request());
    } catch (\Illuminate\Validation\ValidationException $ve) {
        $caughtValidation = true;
        $errors = $ve->errors();
        $status = isset($errors['password']);
        recordResult($results, 'TC-ADM-003', 'Tambah Pengguna — Password Terlalu Pendek', 
            $status ? 'PASSED' : 'FAILED', 
            $status ? "Validasi menolak password < 8 karakter sesuai aturan keamanan." : "Validasi password minimum tidak terpicu."
        );
    }
    if (!$caughtValidation) {
        recordResult($results, 'TC-ADM-003', 'Tambah Pengguna — Password Terlalu Pendek', 'FAILED', "Tidak memicu ValidationException.");
    }
} catch (\Throwable $e) {
    recordResult($results, 'TC-ADM-003', 'Tambah Pengguna — Password Terlalu Pendek', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-ADM-004: Hapus Akun Sendiri (Proteksi Self-Delete)
// ----------------------------------------------------
try {
    bindRequest("/admin/users/{$adminUser->id}", 'DELETE');
    Auth::login($adminUser);
    $session->flush();

    $response = app('App\Http\Controllers\UserManagementController')->destroy($adminUser);
    $stillExists = User::find($adminUser->id) !== null;
    $hasError = $session->has('errors') && $session->get('errors')->has('user');
    $errMsg = $hasError ? $session->get('errors')->first('user') : '';
    
    $status = $stillExists && $errMsg === 'Akun yang sedang login tidak dapat dihapus.';
    recordResult($results, 'TC-ADM-004', 'Hapus Akun Sendiri (Proteksi Self-Delete)', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Proteksi self-delete aktif: akun admin tidak terhapus dan pesan error '$errMsg' muncul." : "Gagal memproteksi akun sendiri dari penghapusan."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-ADM-004', 'Hapus Akun Sendiri (Proteksi Self-Delete)', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-SEC-001: Akses Silang Role — Pasien ke Admin
// ----------------------------------------------------
try {
    bindRequest('/admin/dashboard', 'GET');
    Auth::login($pasienUser);
    $caught403 = false;
    $msg = '';
    try {
        $middleware = new App\Http\Middleware\RoleMiddleware();
        $middleware->handle(request(), function() {
            return response('OK');
        }, 'admin');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        if ($e->getStatusCode() === 403) {
            $caught403 = true;
            $msg = $e->getMessage();
        }
    }
    $status = $caught403 && $msg === 'Anda tidak memiliki akses ke halaman ini.';
    recordResult($results, 'TC-SEC-001', 'Akses Silang Role — Pasien ke Admin', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Akses silang role diblokir dengan HTTP 403 Forbidden: '$msg'." : "Pasien berhasil mengakses route admin tanpa 403."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-SEC-001', 'Akses Silang Role — Pasien ke Admin', 'FAILED', "Exception: " . $e->getMessage());
}

// ----------------------------------------------------
// TC-SEC-002: Akses Tanpa Login
// ----------------------------------------------------
try {
    Auth::logout();
    $middleware = new App\Http\Middleware\RoleMiddleware();
    
    bindRequest('/admin/dashboard', 'GET');
    $resAdmin = $middleware->handle(request(), function() { return response('OK'); }, 'admin');
    $isRedirectAdmin = $resAdmin->isRedirect(route('login'));

    bindRequest('/dokter/dashboard', 'GET');
    $resDokter = $middleware->handle(request(), function() { return response('OK'); }, 'dokter');
    $isRedirectDokter = $resDokter->isRedirect(route('login'));

    bindRequest('/pasien/dashboard', 'GET');
    $resPasien = $middleware->handle(request(), function() { return response('OK'); }, 'pasien');
    $isRedirectPasien = $resPasien->isRedirect(route('login'));

    $status = $isRedirectAdmin && $isRedirectDokter && $isRedirectPasien;
    recordResult($results, 'TC-SEC-002', 'Akses Tanpa Login', 
        $status ? 'PASSED' : 'FAILED', 
        $status ? "Semua route terproteksi (/admin/dashboard, /dokter/dashboard, /pasien/dashboard) meredirect request unauthenticated ke " . route('login') : "Sebagian route terproteksi tidak me-redirect ke login."
    );
} catch (\Throwable $e) {
    recordResult($results, 'TC-SEC-002', 'Akses Tanpa Login', 'FAILED', "Exception: " . $e->getMessage());
}

// Save detailed results to JSON
file_put_contents(__DIR__ . '/test_execution_results.json', json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "========================================================\n";
$total = count($results);
$passed = count(array_filter($results, fn($r) => $r['status'] === 'PASSED'));
$failed = $total - $passed;
$passRate = $total > 0 ? round(($passed / $total) * 100, 1) : 0;

echo "SUMMARY: TOTAL: $total | PASSED: $passed | FAILED: $failed | PASS RATE: $passRate%\n";
echo "========================================================\n";
