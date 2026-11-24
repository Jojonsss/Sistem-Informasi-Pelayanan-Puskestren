# TEST CASE CATALOGUE
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.1 | **Tanggal:** 2026-11-24 | **Environment:** Local (Laragon - PHP 8.3.35, MySQL 8.0.30)
**Hasil Eksekusi:** 22/22 PASSED (Pass Rate: 100%)

---

## Modul AUTH — Autentikasi

### TC-AUTH-001: Login Sukses sebagai Admin
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-001 |
| **Requirement ID** | QA-AUTH-01, QA-AUTH-06 |
| **Feature ID** | F-AUTH-01, F-AUTH-02, F-AUTH-04 |
| **Halaman** | /login |
| **Role / Actor** | Admin |
| **Tujuan** | Memastikan admin dapat login dan diarahkan ke /admin/dashboard |
| **Jenis Test** | Positive, Functional |
| **Preconditions** | Akun admin dengan status 'aktif' tersedia |
| **Test Data** | Email: wilkinson.earnest@example.com, Password: password |
| **Langkah** | 1. Buka /login. 2. Input email & password admin. 3. Klik Masuk. |
| **Expected Result** | Redirect ke /admin/dashboard. Sesi login aktif. |
| **Actual Result** | Berhasil login sebagai admin (wilkinson.earnest@example.com), sesi terautentikasi, redirect ke /admin/dashboard. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-AUTH-002: Login Sukses sebagai Dokter
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-002 |
| **Requirement ID** | QA-AUTH-01, QA-AUTH-06 |
| **Feature ID** | F-AUTH-01, F-AUTH-02, F-AUTH-04 |
| **Halaman** | /login |
| **Role / Actor** | Dokter |
| **Tujuan** | Memastikan dokter dapat login dan diarahkan ke /dokter/dashboard |
| **Jenis Test** | Positive, Functional |
| **Preconditions** | Akun dokter dengan status 'aktif' tersedia |
| **Test Data** | Email: misael.trantow@example.net, Password: password |
| **Langkah** | 1. Buka /login. 2. Input email & password dokter. 3. Klik Masuk. |
| **Expected Result** | Redirect ke /dokter/dashboard. Sesi login aktif. |
| **Actual Result** | Berhasil login sebagai dokter (misael.trantow@example.net), sesi terautentikasi, redirect ke /dokter/dashboard. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-AUTH-003: Login Sukses sebagai Pasien
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-003 |
| **Requirement ID** | QA-AUTH-01, QA-AUTH-06 |
| **Feature ID** | F-AUTH-01, F-AUTH-02, F-AUTH-04 |
| **Halaman** | /login |
| **Role / Actor** | Pasien |
| **Tujuan** | Memastikan pasien dapat login dan diarahkan ke /pasien/dashboard |
| **Jenis Test** | Positive, Functional |
| **Preconditions** | Akun pasien dengan status 'aktif' tersedia |
| **Test Data** | Email: lizzie.hills@example.net, Password: password |
| **Langkah** | 1. Buka /login. 2. Input email & password pasien. 3. Klik Masuk. |
| **Expected Result** | Redirect ke /pasien/dashboard. Sesi login aktif. |
| **Actual Result** | Berhasil login sebagai pasien (lizzie.hills@example.net), sesi terautentikasi, redirect ke /pasien/dashboard. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-AUTH-004: Login Gagal — Password Salah
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-004 |
| **Requirement ID** | QA-AUTH-02 |
| **Feature ID** | F-AUTH-02 |
| **Halaman** | /login |
| **Role / Actor** | Semua Role |
| **Tujuan** | Memastikan login ditolak dengan password salah |
| **Jenis Test** | Negative |
| **Preconditions** | Email terdaftar tersedia |
| **Test Data** | Email: wilkinson.earnest@example.com, Password: passwordsalah123 |
| **Langkah** | 1. Buka /login. 2. Input email valid + password salah. 3. Klik Masuk. |
| **Expected Result** | Halaman login dimuat ulang. Tampil pesan: "Email atau password salah atau akun tidak aktif." |
| **Actual Result** | Login ditolak dengan benar. Autentikasi tidak terbentuk. Muncul pesan error session: 'Email atau password salah atau akun tidak aktif.' |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-AUTH-005: Login Gagal — Akun Nonaktif
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-005 |
| **Requirement ID** | QA-AUTH-03 |
| **Feature ID** | F-AUTH-02 |
| **Halaman** | /login |
| **Role / Actor** | Semua Role |
| **Tujuan** | Memastikan akun berstatus nonaktif tidak bisa login |
| **Jenis Test** | Negative |
| **Preconditions** | Akun dengan status 'nonaktif' tersedia |
| **Test Data** | Email: nonaktif.test@example.com, Password: password |
| **Langkah** | 1. Buka /login. 2. Input email + password akun nonaktif. 3. Klik Masuk. |
| **Expected Result** | Login ditolak. Tampil pesan error. Tidak masuk ke sistem. |
| **Actual Result** | Login akun nonaktif ditolak dengan benar. Autentikasi gagal. Muncul pesan error: 'Email atau password salah atau akun tidak aktif.' |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-AUTH-006: Login Gagal — Field Kosong
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-006 |
| **Requirement ID** | QA-AUTH-05 |
| **Feature ID** | F-AUTH-02 |
| **Halaman** | /login |
| **Role / Actor** | Public |
| **Tujuan** | Memastikan form tidak dapat disubmit dengan field kosong |
| **Jenis Test** | Negative, Boundary |
| **Preconditions** | - |
| **Test Data** | Email: (kosong), Password: (kosong) |
| **Langkah** | 1. Buka /login. 2. Biarkan kedua field kosong. 3. Klik Masuk. |
| **Expected Result** | Tampil pesan validasi required pada field email dan password. |
| **Actual Result** | Validasi backend gagal (ValidationException terpicu). Error terdaftar untuk field 'email' dan 'password'. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-AUTH-007: Logout
| Field | Detail |
|---|---|
| **Test Case ID** | TC-AUTH-007 |
| **Requirement ID** | QA-AUTH-07 |
| **Feature ID** | F-AUTH-03 |
| **Halaman** | Semua halaman (dashboard) |
| **Role / Actor** | Semua Role (Auth) |
| **Tujuan** | Memastikan logout menghapus sesi dan redirect ke login |
| **Jenis Test** | Positive |
| **Preconditions** | User sedang login |
| **Test Data** | - |
| **Langkah** | 1. Login. 2. Klik tombol Logout. |
| **Expected Result** | Sesi dihapus. Redirect ke /login. Akses halaman yang dilindungi redirect ke login. |
| **Actual Result** | Sesi pengguna berhasil dihapus, token diregenerasi, status auth menjadi unauthenticated, dan redirect ke /login. |
| **Status** | PASSED |
| **Prioritas** | High |

---

## Modul PASIEN — Pelayanan Pasien

### TC-PAS-001: Akses Dashboard Pasien
| Field | Detail |
|---|---|
| **Test Case ID** | TC-PAS-001 |
| **Requirement ID** | QA-PAS-01 |
| **Feature ID** | F-PAS-01 |
| **Halaman** | /pasien/dashboard |
| **Role / Actor** | Pasien |
| **Tujuan** | Dashboard pasien dapat dimuat tanpa error |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai pasien |
| **Langkah** | 1. Login sebagai pasien. 2. Buka /pasien/dashboard. |
| **Expected Result** | Halaman dashboard tampil dengan informasi yang relevan. Tidak ada error 500. |
| **Actual Result** | Dashboard pasien berhasil dirender (HTTP 200). Accessor `auth()->user()->nama` mengembalikan nama pasien 'Prof. Willy Hermiston' tanpa error. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-PAS-002: Pendaftaran Kunjungan Berhasil
| Field | Detail |
|---|---|
| **Test Case ID** | TC-PAS-002 |
| **Requirement ID** | QA-PAS-03 |
| **Feature ID** | F-PAS-02, F-PAS-03 |
| **Halaman** | /pasien/pendaftaran |
| **Role / Actor** | Pasien |
| **Tujuan** | Pasien dapat mendaftarkan kunjungan dengan data valid |
| **Jenis Test** | Positive, Workflow |
| **Preconditions** | Login sebagai pasien. Data poli & dokter tersedia di database. |
| **Test Data** | Poli: Poli Umum, Dokter: Tracey Hoppe, Tanggal: Hari ini, Keluhan: "Demam tinggi sejak 2 hari dan pusing berat" |
| **Langkah** | 1. Login sebagai pasien. 2. Buka /pasien/pendaftaran. 3. Pilih poli. 4. Pilih dokter. 5. Isi keluhan. 6. Submit form. |
| **Expected Result** | Kunjungan tersimpan. Nomor antrean dibuat. Muncul notifikasi sukses atau redirect ke halaman antrean. |
| **Actual Result** | Kunjungan ID baru berhasil dibuat di database berserta relasi nomor antrean, dan redirect berhasil ke /pasien/antrean. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-PAS-003: Pendaftaran Kunjungan Gagal — Field Wajib Kosong
| Field | Detail |
|---|---|
| **Test Case ID** | TC-PAS-003 |
| **Requirement ID** | QA-PAS-04 |
| **Feature ID** | F-PAS-03 |
| **Halaman** | /pasien/pendaftaran |
| **Role / Actor** | Pasien |
| **Tujuan** | Memastikan form tidak dapat disubmit tanpa data wajib |
| **Jenis Test** | Negative |
| **Preconditions** | Login sebagai pasien |
| **Test Data** | Semua field dikosongkan |
| **Langkah** | 1. Login sebagai pasien. 2. Buka /pasien/pendaftaran. 3. Biarkan form kosong. 4. Submit. |
| **Expected Result** | Tampil pesan validasi error. Kunjungan tidak tersimpan. |
| **Actual Result** | Form ditolak dengan validasi error untuk ke-4 field wajib: 'id_poli', 'id_dokter', 'tanggal', dan 'keluhan_awal'. Tidak ada data kunjungan baru tersimpan. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-PAS-004: Lihat Antrean
| Field | Detail |
|---|---|
| **Test Case ID** | TC-PAS-004 |
| **Requirement ID** | QA-PAS-05 |
| **Feature ID** | F-PAS-04 |
| **Halaman** | /pasien/antrean |
| **Role / Actor** | Pasien |
| **Tujuan** | Pasien dapat melihat nomor antrean dan statusnya |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai pasien. Sudah ada kunjungan yang terdaftar. |
| **Langkah** | 1. Login sebagai pasien. 2. Buka /pasien/antrean. |
| **Expected Result** | Nomor antrean dan status (menunggu/dipanggil) tampil. |
| **Actual Result** | Halaman antrean berhasil dimuat (HTTP 200). Accessor `$antrean->nomor_antrean` dan relasi kunjungan/poli/dokter berfungsi tanpa error. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-PAS-005: Lihat Riwayat Kunjungan
| Field | Detail |
|---|---|
| **Test Case ID** | TC-PAS-005 |
| **Requirement ID** | QA-PAS-06 |
| **Feature ID** | F-PAS-05 |
| **Halaman** | /pasien/riwayat |
| **Role / Actor** | Pasien |
| **Tujuan** | Pasien dapat melihat riwayat kunjungan sebelumnya |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai pasien. Ada data kunjungan. |
| **Langkah** | 1. Login sebagai pasien. 2. Buka /pasien/riwayat. |
| **Expected Result** | Daftar kunjungan dengan poli, dokter, tanggal, dan status tampil. |
| **Actual Result** | Halaman riwayat kunjungan berhasil dirender. Accessor `$kunjungan->tanggal` (Carbon date) dan `$kunjungan->keluhan_awal` bekerja tanpa error. |
| **Status** | PASSED |
| **Prioritas** | Medium |

---

## Modul DOKTER — Manajemen Medis

### TC-DOK-001: Dashboard Dokter — Statistik
| Field | Detail |
|---|---|
| **Test Case ID** | TC-DOK-001 |
| **Requirement ID** | QA-DOK-01 |
| **Feature ID** | F-DOK-01 |
| **Halaman** | /dokter/dashboard |
| **Role / Actor** | Dokter |
| **Tujuan** | Dashboard dokter menampilkan statistik yang benar |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai dokter |
| **Langkah** | 1. Login sebagai dokter. 2. Buka /dokter/dashboard. |
| **Expected Result** | Total pasien, kunjungan hari ini, menunggu, selesai, dan kunjungan terbaru tampil. Tidak ada error. |
| **Actual Result** | Dashboard dokter berhasil dirender (HTTP 200). Kartu statistik perbaikan 'Sedang Diperiksa' (counter `$diperiksa`) dan counter lainnya tampil lengkap tanpa error. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-DOK-002: Pencarian Pasien
| Field | Detail |
|---|---|
| **Test Case ID** | TC-DOK-002 |
| **Requirement ID** | QA-DOK-03 |
| **Feature ID** | F-DOK-02 |
| **Halaman** | /dokter/pasien |
| **Role / Actor** | Dokter |
| **Tujuan** | Fitur pencarian pasien berfungsi berdasarkan nama |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai dokter. Ada data pasien. |
| **Test Data** | Kata kunci: 'Prof.' (nama pasien terdaftar) |
| **Langkah** | 1. Login sebagai dokter. 2. Buka /dokter/pasien. 3. Input nama di field pencarian. 4. Submit search. |
| **Expected Result** | Daftar pasien terfilter sesuai nama yang dicari. |
| **Actual Result** | Halaman data pasien terfilter dengan benar menampilkan data pasien yang mengandung keyword 'Prof.' (Prof. Willy Hermiston). |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-DOK-003: Simpan Pemeriksaan
| Field | Detail |
|---|---|
| **Test Case ID** | TC-DOK-003 |
| **Requirement ID** | QA-DOK-10 |
| **Feature ID** | F-DOK-07, F-DOK-08 |
| **Halaman** | /dokter/pemeriksaan |
| **Role / Actor** | Dokter |
| **Tujuan** | Dokter dapat menyimpan hasil pemeriksaan untuk kunjungan |
| **Jenis Test** | Positive, Workflow |
| **Preconditions** | Login sebagai dokter. Ada kunjungan dengan status 'menunggu'. |
| **Test Data** | Keluhan: "Demam dan batuk pilek", Hasil Pemeriksaan: "Suhu 38.2C, tonsil hiperemis", Riwayat: "Alergi dingin" |
| **Langkah** | 1. Login sebagai dokter. 2. Buka /dokter/pemeriksaan. 3. Pilih kunjungan. 4. Isi form pemeriksaan. 5. Simpan. |
| **Expected Result** | Pemeriksaan tersimpan. Data terhubung ke kunjungan yang benar. |
| **Actual Result** | Data pemeriksaan berhasil disimpan di tabel `pemeriksaans` dengan FK `kunjungan_id`, status kunjungan terupdate menjadi 'diperiksa', dan redirect ke /dokter/pemeriksaan. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-DOK-004: Simpan Diagnosis
| Field | Detail |
|---|---|
| **Test Case ID** | TC-DOK-004 |
| **Requirement ID** | QA-DOK-12 |
| **Feature ID** | F-DOK-09, F-DOK-10 |
| **Halaman** | /dokter/diagnosis |
| **Role / Actor** | Dokter |
| **Tujuan** | Dokter dapat menyimpan diagnosis untuk kunjungan |
| **Jenis Test** | Positive, Workflow |
| **Preconditions** | Login sebagai dokter. Ada kunjungan yang sudah diperiksa. |
| **Test Data** | Diagnosis: "Faringitis Akut", Tindakan: "Pemberian antibiotik dan vitamin C", Catatan: "Banyak minum air hangat" |
| **Langkah** | 1. Login sebagai dokter. 2. Buka /dokter/diagnosis. 3. Pilih kunjungan. 4. Isi form diagnosis. 5. Simpan. |
| **Expected Result** | Diagnosis tersimpan. Status kunjungan berubah (jika ada logika tersebut). |
| **Actual Result** | Data diagnosis berhasil disimpan di tabel `diagnoses` dengan FK `kunjungan_id` yang valid, dan redirect berhasil ke /dokter/diagnosis. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

## Modul ADMIN — Manajemen Pengguna

### TC-ADM-001: Tambah Pengguna Baru — Sukses
| Field | Detail |
|---|---|
| **Test Case ID** | TC-ADM-001 |
| **Requirement ID** | QA-ADM-03 |
| **Feature ID** | F-ADM-03, F-ADM-04 |
| **Halaman** | /admin/users/create |
| **Role / Actor** | Admin |
| **Tujuan** | Admin dapat menambah pengguna baru dengan data valid |
| **Jenis Test** | Positive |
| **Preconditions** | Login sebagai admin |
| **Test Data** | Name: "Pengguna QA Baru", Email: (unik), Password: "password123", Role: "pasien", Status: "aktif" |
| **Langkah** | 1. Login sebagai admin. 2. Buka /admin/users/create. 3. Isi form. 4. Submit. |
| **Expected Result** | Pengguna baru tersimpan. Redirect ke /admin/users. Tampil pesan sukses. |
| **Actual Result** | User baru berhasil disimpan ke database `users` dengan password ter-hash bcrypt, status 'aktif', dan redirect ke /admin/users dengan flash success. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-ADM-002: Tambah Pengguna — Email Duplikat
| Field | Detail |
|---|---|
| **Test Case ID** | TC-ADM-002 |
| **Requirement ID** | QA-ADM-04 |
| **Feature ID** | F-ADM-04 |
| **Halaman** | /admin/users/create |
| **Role / Actor** | Admin |
| **Tujuan** | Memastikan email duplikat ditolak |
| **Jenis Test** | Negative |
| **Preconditions** | Login sebagai admin. Ada user dengan email tertentu. |
| **Test Data** | Email: wilkinson.earnest@example.com (email admin terdaftar) |
| **Langkah** | 1. Login sebagai admin. 2. Buka /admin/users/create. 3. Isi email yang sudah ada. 4. Submit. |
| **Expected Result** | Validasi gagal. Tampil pesan "Email sudah digunakan" atau sejenisnya. |
| **Actual Result** | Validasi form gagal menolak email duplikat. Muncul validation error untuk field 'email'. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-ADM-003: Tambah Pengguna — Password Terlalu Pendek
| Field | Detail |
|---|---|
| **Test Case ID** | TC-ADM-003 |
| **Requirement ID** | QA-ADM-05 |
| **Feature ID** | F-ADM-04 |
| **Halaman** | /admin/users/create |
| **Role / Actor** | Admin |
| **Tujuan** | Memastikan password di bawah 8 karakter ditolak |
| **Jenis Test** | Negative, Boundary |
| **Preconditions** | Login sebagai admin |
| **Test Data** | Password: "1234567" (7 karakter) |
| **Langkah** | 1. Login sebagai admin. 2. Buka /admin/users/create. 3. Isi password 7 karakter. 4. Submit. |
| **Expected Result** | Validasi gagal. Tampil pesan minimum 8 karakter. |
| **Actual Result** | Validasi form menolak submit dengan password 7 karakter (< 8 karakter). Muncul validation error untuk field 'password'. |
| **Status** | PASSED |
| **Prioritas** | High |

---

### TC-ADM-004: Hapus Akun Sendiri (Proteksi Self-Delete)
| Field | Detail |
|---|---|
| **Test Case ID** | TC-ADM-004 |
| **Requirement ID** | QA-ADM-10 |
| **Feature ID** | F-ADM-07 |
| **Halaman** | /admin/users |
| **Role / Actor** | Admin |
| **Tujuan** | Memastikan admin tidak dapat menghapus akun sendiri |
| **Jenis Test** | Negative |
| **Preconditions** | Login sebagai admin |
| **Langkah** | 1. Login sebagai admin. 2. Buka /admin/users. 3. Cari akun sendiri. 4. Klik hapus. |
| **Expected Result** | Muncul pesan error: "Akun yang sedang login tidak dapat dihapus." Data tidak terhapus. |
| **Actual Result** | Proteksi self-delete aktif: akun admin tidak terhapus dari database dan session errors mengembalikan pesan 'Akun yang sedang login tidak dapat dihapus.'. |
| **Status** | PASSED |
| **Prioritas** | High |

---

## Access Control Test Cases

### TC-SEC-001: Akses Silang Role — Pasien ke Admin
| Field | Detail |
|---|---|
| **Test Case ID** | TC-SEC-001 |
| **Requirement ID** | QA-SEC-01 |
| **Halaman** | /admin/dashboard |
| **Role / Actor** | Pasien |
| **Tujuan** | Pasien tidak dapat mengakses halaman admin |
| **Jenis Test** | Security, Authorization |
| **Preconditions** | Login sebagai pasien |
| **Langkah** | 1. Login sebagai pasien. 2. Akses URL /admin/dashboard secara langsung. |
| **Expected Result** | Error 403 — "Anda tidak memiliki akses ke halaman ini." |
| **Actual Result** | RoleMiddleware menolak request pasien ke route admin dengan HTTP 403 Forbidden: 'Anda tidak memiliki akses ke halaman ini.'. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

### TC-SEC-002: Akses Tanpa Login
| Field | Detail |
|---|---|
| **Test Case ID** | TC-SEC-002 |
| **Requirement ID** | QA-SEC-05 |
| **Halaman** | /admin/dashboard, /dokter/dashboard, /pasien/dashboard |
| **Role / Actor** | Public (tidak login) |
| **Tujuan** | Semua halaman terproteksi redirect ke login jika tidak terautentikasi |
| **Jenis Test** | Security |
| **Preconditions** | Tidak ada sesi aktif |
| **Langkah** | 1. Buka browser baru (tanpa login). 2. Akses /admin/dashboard. 3. Ulangi untuk /dokter/dashboard dan /pasien/dashboard. |
| **Expected Result** | Semua URL redirect ke /login. |
| **Actual Result** | Ketiga route yang dilindungi middleware auth (/admin/dashboard, /dokter/dashboard, /pasien/dashboard) meredirect request unauthenticated ke /login. |
| **Status** | PASSED |
| **Prioritas** | Critical |

---

## Ringkasan Test Cases & Status Eksekusi

| Modul | Total TC | Critical | High | Medium | Passed | Failed | Pass Rate |
|---|---|---|---|---|---|---|---|
| **AUTH** | 7 | 4 | 3 | 0 | 7 | 0 | 100% |
| **PASIEN** | 5 | 1 | 3 | 1 | 5 | 0 | 100% |
| **DOKTER** | 4 | 2 | 2 | 0 | 4 | 0 | 100% |
| **ADMIN** | 4 | 0 | 4 | 0 | 4 | 0 | 100% |
| **Security** | 2 | 2 | 0 | 0 | 2 | 0 | 100% |
| **TOTAL** | **22** | **9** | **12** | **1** | **22** | **0** | **100%** |
