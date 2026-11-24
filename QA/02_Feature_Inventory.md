# FEATURE INVENTORY
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24

---

## Modul AUTH (MOD-AUTH)

| Feature ID | Nama Fitur | Halaman / Route | Actor | Status |
|---|---|---|---|---|
| F-AUTH-01 | Tampil Halaman Login | GET `/login` | Public | Discovered |
| F-AUTH-02 | Proses Login | POST `/login` | Public | Discovered |
| F-AUTH-03 | Logout | POST `/logout` | Semua Role (Auth) | Discovered |
| F-AUTH-04 | Redirect berdasarkan Role | POST `/login` → redirect | System | Discovered |

---

## Modul PASIEN (MOD-PAS)

| Feature ID | Nama Fitur | Halaman / Route | Actor | Status |
|---|---|---|---|---|
| F-PAS-01 | Dashboard Pasien | GET `/pasien/dashboard` | Pasien | Discovered |
| F-PAS-02 | Form Pendaftaran Kunjungan | GET `/pasien/pendaftaran` | Pasien | Discovered |
| F-PAS-03 | Simpan Pendaftaran Kunjungan | POST `/pasien/pendaftaran` | Pasien | Discovered |
| F-PAS-04 | Lihat Antrean | GET `/pasien/antrean` | Pasien | Discovered |
| F-PAS-05 | Lihat Riwayat Kunjungan | GET `/pasien/riwayat` | Pasien | Discovered |
| F-PAS-06 | Cek Status Antrean (API) | GET `/pasien/status-antrean` | Pasien | Discovered |

---

## Modul DOKTER (MOD-DOK)

| Feature ID | Nama Fitur | Halaman / Route | Actor | Status |
|---|---|---|---|---|
| F-DOK-01 | Dashboard Dokter | GET `/dokter/dashboard` | Dokter | Discovered |
| F-DOK-02 | Daftar Pasien + Search + Filter | GET `/dokter/pasien` | Dokter | Discovered |
| F-DOK-03 | Tambah Pasien Baru | POST `/dokter/pasien` | Dokter | Discovered |
| F-DOK-04 | Update Data Pasien | PUT `/dokter/pasien/{id}` | Dokter | Discovered |
| F-DOK-05 | Hapus Data Pasien | DELETE `/dokter/pasien/{id}` | Dokter | Discovered |
| F-DOK-06 | Detail Pasien & Riwayat | GET `/dokter/pasien/{id}` | Dokter | Discovered |
| F-DOK-07 | Daftar Antrian Pemeriksaan | GET `/dokter/pemeriksaan` | Dokter | Discovered |
| F-DOK-08 | Simpan Hasil Pemeriksaan | POST `/dokter/pemeriksaan/{kunjunganId}` | Dokter | Discovered |
| F-DOK-09 | Daftar Diagnosis | GET `/dokter/diagnosis` | Dokter | Discovered |
| F-DOK-10 | Simpan Diagnosis | POST `/dokter/diagnosis/{kunjunganId}` | Dokter | Discovered |
| F-DOK-11 | Riwayat Pasien | GET `/dokter/riwayat` | Dokter | Discovered |

---

## Modul ADMIN (MOD-ADM)

| Feature ID | Nama Fitur | Halaman / Route | Actor | Status |
|---|---|---|---|---|
| F-ADM-01 | Dashboard Admin | GET `/admin/dashboard` | Admin | Discovered |
| F-ADM-02 | Daftar Pengguna | GET `/admin/users` | Admin | Discovered |
| F-ADM-03 | Form Tambah Pengguna | GET `/admin/users/create` | Admin | Discovered |
| F-ADM-04 | Simpan Pengguna Baru | POST `/admin/users` | Admin | Discovered |
| F-ADM-05 | Form Edit Pengguna | GET `/admin/users/{id}/edit` | Admin | Discovered |
| F-ADM-06 | Update Data Pengguna | PUT `/admin/users/{id}` | Admin | Discovered |
| F-ADM-07 | Hapus Pengguna | DELETE `/admin/users/{id}` | Admin | Discovered |

---

## Fitur Undocumented / Partially Implemented

| Feature ID | Nama | Keterangan |
|---|---|---|
| F-NOTIF-01 | Push Notification | Model `push_subscriptions` tersedia, tapi tidak ada route/controller yang terdeteksi aktif |
| F-LAP-01 | Laporan | Model `Laporan` tersedia, tapi tidak ada route/controller yang ditemukan |

---

## Ringkasan Coverage

| Modul | Total Fitur | Discovered | Partial | Not Implemented |
|---|---|---|---|---|
| AUTH | 4 | 4 | 0 | 0 |
| PASIEN | 6 | 6 | 0 | 0 |
| DOKTER | 11 | 11 | 0 | 0 |
| ADMIN | 7 | 7 | 0 | 0 |
| Lain-lain | 2 | 0 | 1 | 1 |
| **Total** | **30** | **28** | **1** | **1** |
