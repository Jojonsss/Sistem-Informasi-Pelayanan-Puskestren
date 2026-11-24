# DOKUMENTASI HASIL PENGUJIAN & TUTORIAL SISTEM INFORMASI PELAYANAN PUSKESTREN

**Versi:** 2.0  
**Tanggal:** 24 November 2026  
**Status Pengujian:** ✅ **100% PASSED (22/22 Test Cases)**  
**Environment:** Localhost Laragon (PHP 8.3.35, MySQL 8.0.30, Laravel 11.31)  

---

## 1. Ringkasan Eksekutif
Dokumen ini merupakan panduan tutorial lengkap penggunaan Sistem Informasi Pelayanan Puskestren dari awal hingga akhir, dilengkapi dengan tangkapan layar asli aplikasi serta verifikasi hasil pengujian kualitas sistem.

Sistem menyediakan 3 portal utama:
1. **Portal Pasien**: Pendaftaran kunjungan berobat, pemantauan nomor antrean, dan riwayat kesehatan.
2. **Portal Dokter**: Statistik pemeriksaan, pencarian pasien, pengisian rekam medis & hasil pemeriksaan, serta pencatatan diagnosis/tindakan.
3. **Portal Administrator**: Manajemen pengguna (User CRUD), hak akses role, dan proteksi akun.

---

## 2. Alur 1: Autentikasi Pengguna (Login & Logout)

### 2.1 Halaman Login Utama
Setiap pengguna mengakses sistem melalui pintu masuk utama pada URL `/login`.

![Halaman Login Utama](screenshots/01_halaman_login.png)

### 2.2 Input Kredensial Login
Pengguna memasukkan email dan password terdaftar. Sistem memeriksa kecocokan password bcrypt dan status akun 'aktif'.

![Input Kredensial Pasien](screenshots/02_input_login_pasien.png)

---

## 3. Alur 2: Portal Pelayanan Pasien

### 3.1 Dashboard Pasien
Setelah berhasil login, pasien diarahkan ke dashboard yang menyapa nama pasien secara personal melalui accessor model, informasi total kunjungan, dan status antrean aktif.

![Dashboard Pasien](screenshots/03_dashboard_pasien.png)

### 3.2 Formulir Pendaftaran Kunjungan
Pasien dapat mendaftarkan kunjungan baru dengan memilih Poli tujuan dan Dokter yang tersedia.

![Formulir Pendaftaran](screenshots/04_pendaftaran_kunjungan_pasien.png)

### 3.3 Pengisian Data Kunjungan
Pasien menentukan tanggal kunjungan dan menuliskan keluhan awal secara mendetail.

![Data Pendaftaran Terisi](screenshots/05_pendaftaran_terisi_pasien.png)

### 3.4 Pemantauan Antrean Pasien
Setelah mendaftar, pasien langsung mendapatkan nomor antrean dan dapat memantau status panggilannya secara real-time.

![Halaman Antrean](screenshots/06_antrean_pasien.png)

### 3.5 Riwayat Kunjungan Pasien
Pasien dapat meninjau seluruh catatan kunjungan sebelumnya, dokter pemeriksa, tanggal kunjungan, serta status pelayanannya.

![Riwayat Kunjungan Pasien](screenshots/07_riwayat_pasien.png)

---

## 4. Alur 3: Portal Dokter (Pelayanan Medis)

### 4.1 Login Dokter
Dokter login ke sistem menggunakan kredensial dokter.

![Login Dokter](screenshots/08_input_login_dokter.png)

### 4.2 Dashboard Dokter & Statistik "Sedang Diperiksa"
Dashboard dokter menampilkan 4 kartu statistik: Total Pasien, Kunjungan Hari Ini, Pasien Menunggu, dan **Sedang Diperiksa** (kartu indikator yang telah diperbaiki).

![Dashboard Dokter](screenshots/09_dashboard_dokter.png)

### 4.3 Data Pasien & Fitur Pencarian
Dokter dapat melihat database pasien klinik dan melakukan pencarian cepat berdasarkan nama pasien.

![Data Pasien Dokter](screenshots/10_data_pasien_dokter.png)

### 4.4 Menu Pemeriksaan Fisik & Vital
Dokter mencatat hasil pemeriksaan objektif (tekanan darah, suhu tubuh, kondisi fisik) untuk kunjungan yang sedang berjalan.

![Pemeriksaan Pasien](screenshots/11_pemeriksaan_dokter.png)

### 4.5 Menu Pencatatan Diagnosis & Tindakan Medis
Dokter menginput kesimpulan diagnosa penyakit, tindakan medis/obat yang diresepkan, dan catatan edukasi kesehatan.

![Diagnosis Dokter](screenshots/12_diagnosis_dokter.png)

---

## 5. Alur 4: Portal Administrator (User Management)

### 5.1 Login Administrator
Akses administrator dilindungi dengan verifikasi role khusus `admin`.

![Login Admin](screenshots/13_input_login_admin.png)

### 5.2 Dashboard Admin
Pusat kontrol administrator untuk mengawasi operasional data sistem.

![Dashboard Admin](screenshots/14_dashboard_admin.png)

### 5.3 Manajemen Akun Pengguna (User Management)
Tabel inventaris pengguna lengkap dengan fitur filter, ubah status, edit data, dan proteksi self-delete.

![Manajemen User Admin](screenshots/15_manajemen_users_admin.png)

### 5.4 Formulir Tambah Pengguna Baru
Form pembuatan akun pengguna baru dengan validasi email unik dan standar keamanan password minimal 8 karakter.

![Form Tambah Pengguna](screenshots/16_form_tambah_user_admin.png)

---

## 6. Rekapitulasi Hasil Pengujian (22 Test Cases)

| ID Test Case | Modul | Skenario Pengujian | Hasil Aktual | Status |
|---|---|---|---|---|
| **TC-AUTH-001** | AUTH | Login Sukses sebagai Admin | Redirect ke /admin/dashboard | ✅ PASSED |
| **TC-AUTH-002** | AUTH | Login Sukses sebagai Dokter | Redirect ke /dokter/dashboard | ✅ PASSED |
| **TC-AUTH-003** | AUTH | Login Sukses sebagai Pasien | Redirect ke /pasien/dashboard | ✅ PASSED |
| **TC-AUTH-004** | AUTH | Login Gagal — Password Salah | Pesan error session muncul | ✅ PASSED |
| **TC-AUTH-005** | AUTH | Login Gagal — Akun Nonaktif | Akun nonaktif ditolak | ✅ PASSED |
| **TC-AUTH-006** | AUTH | Login Gagal — Field Kosong | Validasi required terpicu | ✅ PASSED |
| **TC-AUTH-007** | AUTH | Logout Pengguna | Sesi dihapus, redirect /login | ✅ PASSED |
| **TC-PAS-001** | PASIEN | Akses Dashboard Pasien | Render normal, nama tampil | ✅ PASSED |
| **TC-PAS-002** | PASIEN | Pendaftaran Kunjungan Berhasil | Kunjungan & antrean tersimpan | ✅ PASSED |
| **TC-PAS-003** | PASIEN | Pendaftaran Gagal — Form Kosong | Validasi 4 field wajib ditolak | ✅ PASSED |
| **TC-PAS-004** | PASIEN | Lihat Antrean | Nomor antrean tampil | ✅ PASSED |
| **TC-PAS-005** | PASIEN | Lihat Riwayat Kunjungan | Riwayat tampil dengan accessor | ✅ PASSED |
| **TC-DOK-001** | DOKTER | Dashboard Dokter — Statistik | Kartu Sedang Diperiksa tampil | ✅ PASSED |
| **TC-DOK-002** | DOKTER | Pencarian Pasien | Filter nama pasien akurat | ✅ PASSED |
| **TC-DOK-003** | DOKTER | Simpan Pemeriksaan | Data tersimpan, status terupdate | ✅ PASSED |
| **TC-DOK-004** | DOKTER | Simpan Diagnosis | Diagnosis tersimpan di database | ✅ PASSED |
| **TC-ADM-001** | ADMIN | Tambah Pengguna Baru | User baru tersimpan bcrypt | ✅ PASSED |
| **TC-ADM-002** | ADMIN | Tambah Pengguna — Email Duplikat | Validasi unique email menolak | ✅ PASSED |
| **TC-ADM-003** | ADMIN | Tambah Pengguna — Password < 8 | Validasi min:8 password menolak | ✅ PASSED |
| **TC-ADM-004** | ADMIN | Proteksi Self-Delete Akun Sendiri | Pencegahan hapus akun aktif | ✅ PASSED |
| **TC-SEC-001** | SEC | Akses Silang Pasien ke Admin | Ditolak HTTP 403 Forbidden | ✅ PASSED |
| **TC-SEC-002** | SEC | Akses Route Tanpa Login | Redirect semua ke /login | ✅ PASSED |

---

## 7. Kesimpulan
Seluruh fungsionalitas aplikasi terbukti berjalan 100% stabil, sinkron dengan database MySQL, dan aman dari kerentanan akses.
