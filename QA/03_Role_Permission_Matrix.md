# ROLE PERMISSION MATRIX
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24

---

## Deskripsi Role

| Role ID | Role | Deskripsi |
|---|---|---|
| R-01 | admin | Administrator sistem — mengelola akun pengguna |
| R-02 | dokter | Tenaga medis — mengelola pasien, pemeriksaan, diagnosis |
| R-03 | pasien | Pengguna layanan — mendaftar, melihat antrean, riwayat |

> **Catatan:** Role disimpan langsung pada kolom `role` tabel `users` (enum: `pasien`, `admin`, `dokter`). Status akun dikontrol via kolom `status` (enum: `aktif`, `nonaktif`). Login hanya diizinkan jika status = `aktif`.

---

## Matrix Hak Akses

| Fitur | Halaman / Route | admin | dokter | pasien | Public |
|---|---|---|---|---|---|
| Halaman Login | `/login` | ✓ | ✓ | ✓ | ✓ |
| Proses Login | POST `/login` | ✓ | ✓ | ✓ | ✓ |
| Logout | POST `/logout` | ✓ | ✓ | ✓ | ✗ |
| **Dashboard Admin** | `/admin/dashboard` | ✓ | ✗ | ✗ | ✗ |
| Daftar Pengguna | `/admin/users` | ✓ | ✗ | ✗ | ✗ |
| Tambah Pengguna | `/admin/users/create` | ✓ | ✗ | ✗ | ✗ |
| Edit Pengguna | `/admin/users/{id}/edit` | ✓ | ✗ | ✗ | ✗ |
| Update Pengguna | PUT `/admin/users/{id}` | ✓ | ✗ | ✗ | ✗ |
| Hapus Pengguna | DELETE `/admin/users/{id}` | ✓ | ✗ | ✗ | ✗ |
| **Dashboard Dokter** | `/dokter/dashboard` | ✗ | ✓ | ✗ | ✗ |
| Daftar Pasien | `/dokter/pasien` | ✗ | ✓ | ✗ | ✗ |
| Tambah Pasien | POST `/dokter/pasien` | ✗ | ✓ | ✗ | ✗ |
| Update Pasien | PUT `/dokter/pasien/{id}` | ✗ | ✓ | ✗ | ✗ |
| Hapus Pasien | DELETE `/dokter/pasien/{id}` | ✗ | ✓ | ✗ | ✗ |
| Detail Pasien | `/dokter/pasien/{id}` | ✗ | ✓ | ✗ | ✗ |
| Pemeriksaan | `/dokter/pemeriksaan` | ✗ | ✓ | ✗ | ✗ |
| Simpan Pemeriksaan | POST `/dokter/pemeriksaan/{id}` | ✗ | ✓ | ✗ | ✗ |
| Diagnosis | `/dokter/diagnosis` | ✗ | ✓ | ✗ | ✗ |
| Simpan Diagnosis | POST `/dokter/diagnosis/{id}` | ✗ | ✓ | ✗ | ✗ |
| Riwayat (Dokter) | `/dokter/riwayat` | ✗ | ✓ | ✗ | ✗ |
| **Dashboard Pasien** | `/pasien/dashboard` | ✗ | ✗ | ✓ | ✗ |
| Pendaftaran Kunjungan | `/pasien/pendaftaran` | ✗ | ✗ | ✓ | ✗ |
| Lihat Antrean | `/pasien/antrean` | ✗ | ✗ | ✓ | ✗ |
| Riwayat Kunjungan | `/pasien/riwayat` | ✗ | ✗ | ✓ | ✗ |
| Status Antrean (API) | GET `/pasien/status-antrean` | ✗ | ✗ | ✓ | ✗ |

**Keterangan:** ✓ = Diizinkan | ✗ = Ditolak (akan mendapat error 403 atau redirect login)

---

## Mekanisme Kontrol Akses

| Aspek | Implementasi |
|---|---|
| **Middleware Auth** | Laravel built-in `auth` middleware — redirect ke `/login` jika belum login |
| **Role Middleware** | Custom `RoleMiddleware` — cek `$user->role` lalu abort(403) jika tidak sesuai |
| **Status Akun** | Login ditolak jika `status != 'aktif'` |
| **Self-delete Protection** | Admin tidak dapat menghapus akun yang sedang digunakan (dicek di controller) |

---

## Catatan Keamanan

- **Frontend visibility vs Backend enforcement:** Pembatasan akses diterapkan di level route middleware (backend), bukan hanya disembunyikan dari UI.
- **Pemisahan data antarpasien:** Belum terverifikasi secara eksplisit melalui kode apakah pasien hanya bisa melihat data miliknya sendiri — perlu diuji.
- **Status "nonaktif":** Akun nonaktif tidak dapat login — dicek langsung di `AuthController::login()`.
