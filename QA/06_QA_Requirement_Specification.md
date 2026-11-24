# QA REQUIREMENT SPECIFICATION
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24

---

## Jenis Pengujian yang Relevan

Berdasarkan analisis fitur aplikasi, jenis pengujian yang dipilih adalah:

1. **Functional Testing** — Memastikan setiap fitur berfungsi sesuai logika bisnis.
2. **Authentication & Authorization Testing** — Memastikan kontrol akses berjalan benar per role.
3. **Workflow Testing** — Memastikan alur pendaftaran → antrean → pemeriksaan → diagnosis berjalan end-to-end.
4. **UI Testing** — Memastikan form, navigasi, dan tampilan bekerja dengan benar.
5. **Data Validation Testing** — Memastikan validasi input bekerja (required, format, unik, min length).
6. **Negative Testing** — Memastikan sistem menolak input tidak valid dengan pesan yang tepat.

---

## QA Requirements per Modul

### MOD-AUTH: Authentication

| Req ID | Feature ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|---|
| QA-AUTH-01 | F-AUTH-01 | Login dengan kredensial valid dan status aktif | Redirect ke dashboard sesuai role | Critical |
| QA-AUTH-02 | F-AUTH-02 | Login dengan password salah | Tampil error "Email atau password salah atau akun tidak aktif" | Critical |
| QA-AUTH-03 | F-AUTH-02 | Login dengan akun berstatus nonaktif | Tampil error yang sama, tidak masuk ke sistem | Critical |
| QA-AUTH-04 | F-AUTH-02 | Login dengan email format tidak valid | Validasi form mencegah submit | High |
| QA-AUTH-05 | F-AUTH-02 | Login dengan field kosong | Validasi form mencegah submit | High |
| QA-AUTH-06 | F-AUTH-04 | Redirect sesuai role setelah login | Admin → /admin/dashboard, Dokter → /dokter/dashboard, Pasien → /pasien/dashboard | Critical |
| QA-AUTH-07 | F-AUTH-03 | Logout | Session dihapus, redirect ke halaman login | High |
| QA-AUTH-08 | F-AUTH-01 | Akses halaman login saat sudah login | Periksa apakah langsung redirect ke dashboard | Medium |

---

### MOD-PAS: Pasien

| Req ID | Feature ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|---|
| QA-PAS-01 | F-PAS-01 | Dashboard pasien menampilkan data yang relevan | Dashboard tampil tanpa error | High |
| QA-PAS-02 | F-PAS-02 | Form pendaftaran kunjungan menampilkan pilihan poli & dokter | Form tampil lengkap dengan data poli & dokter | High |
| QA-PAS-03 | F-PAS-03 | Simpan kunjungan dengan data valid | Kunjungan tersimpan, antrean terbuat, tampil konfirmasi | Critical |
| QA-PAS-04 | F-PAS-03 | Simpan kunjungan tanpa memilih poli/dokter | Validasi gagal, tampil pesan error | High |
| QA-PAS-05 | F-PAS-04 | Lihat halaman antrean | Nomor antrean dan status tampil dengan benar | High |
| QA-PAS-06 | F-PAS-05 | Lihat riwayat kunjungan | Riwayat kunjungan pasien tampil dengan benar | Medium |
| QA-PAS-07 | F-PAS-06 | API status antrean | Respons JSON dengan data antrean yang menunggu/dipanggil | Medium |
| QA-PAS-08 | F-PAS-01 | Akses halaman pasien tanpa login | Redirect ke halaman login | Critical |
| QA-PAS-09 | F-PAS-01 | Akses halaman pasien dengan role dokter/admin | Error 403 | Critical |

---

### MOD-DOK: Dokter

| Req ID | Feature ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|---|
| QA-DOK-01 | F-DOK-01 | Dashboard dokter menampilkan statistik | Total pasien, kunjungan hari ini, menunggu, selesai tampil | High |
| QA-DOK-02 | F-DOK-02 | Daftar pasien tampil dengan pagination | 10 pasien per halaman, pagination berfungsi | High |
| QA-DOK-03 | F-DOK-02 | Pencarian pasien berdasarkan nama | Hasil filter sesuai kata kunci | High |
| QA-DOK-04 | F-DOK-02 | Filter pasien berdasarkan jenis pasien | Hasil filter sesuai jenis | Medium |
| QA-DOK-05 | F-DOK-03 | Tambah pasien baru dengan data valid | Pasien tersimpan, tampil di daftar | High |
| QA-DOK-06 | F-DOK-04 | Update data pasien dengan data valid | Data berhasil diperbarui | High |
| QA-DOK-07 | F-DOK-05 | Hapus data pasien | Pasien terhapus dari daftar | Medium |
| QA-DOK-08 | F-DOK-06 | Detail pasien & riwayat kunjungan | Detail pasien dan riwayat kunjungan tampil | High |
| QA-DOK-09 | F-DOK-07 | Daftar antrean pemeriksaan | Daftar kunjungan dengan status menunggu tampil | Critical |
| QA-DOK-10 | F-DOK-08 | Simpan hasil pemeriksaan | Pemeriksaan tersimpan pada kunjungan terkait | Critical |
| QA-DOK-11 | F-DOK-09 | Daftar kunjungan untuk diagnosis | Daftar tampil | High |
| QA-DOK-12 | F-DOK-10 | Simpan diagnosis | Diagnosis tersimpan, kunjungan bisa diperbarui ke selesai | Critical |
| QA-DOK-13 | F-DOK-11 | Riwayat semua pasien | Riwayat tampil | Medium |
| QA-DOK-14 | F-DOK-01 | Akses halaman dokter tanpa login | Redirect ke halaman login | Critical |
| QA-DOK-15 | F-DOK-01 | Akses halaman dokter dengan role pasien/admin | Error 403 | Critical |

---

### MOD-ADM: Admin

| Req ID | Feature ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|---|
| QA-ADM-01 | F-ADM-01 | Dashboard admin tampil | Halaman dashboard berhasil dimuat | Medium |
| QA-ADM-02 | F-ADM-02 | Daftar pengguna tampil | Semua pengguna terdaftar tampil | High |
| QA-ADM-03 | F-ADM-04 | Tambah pengguna dengan data valid | Pengguna baru tersimpan | High |
| QA-ADM-04 | F-ADM-04 | Tambah pengguna dengan email duplikat | Validasi gagal, tampil pesan error unik | High |
| QA-ADM-05 | F-ADM-04 | Tambah pengguna dengan password < 8 karakter | Validasi gagal, tampil pesan error | High |
| QA-ADM-06 | F-ADM-04 | Tambah pengguna dengan role tidak valid | Validasi backend gagal | Medium |
| QA-ADM-07 | F-ADM-06 | Update pengguna dengan data valid | Data berhasil diperbarui | High |
| QA-ADM-08 | F-ADM-06 | Update password pengguna (opsional) | Password berubah hanya jika field diisi | Medium |
| QA-ADM-09 | F-ADM-07 | Hapus pengguna lain | Pengguna terhapus dari daftar | Medium |
| QA-ADM-10 | F-ADM-07 | Hapus akun sendiri | Error "Akun yang sedang login tidak dapat dihapus" | High |
| QA-ADM-11 | F-ADM-01 | Akses halaman admin tanpa login | Redirect ke halaman login | Critical |
| QA-ADM-12 | F-ADM-01 | Akses halaman admin dengan role dokter/pasien | Error 403 | Critical |

---

## Skenario Tambahan

### Cross-Role Access Testing

| Req ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|
| QA-SEC-01 | Pasien mengakses `/admin/dashboard` | Error 403 | Critical |
| QA-SEC-02 | Pasien mengakses `/dokter/pemeriksaan` | Error 403 | Critical |
| QA-SEC-03 | Dokter mengakses `/admin/users` | Error 403 | Critical |
| QA-SEC-04 | Admin mengakses `/pasien/dashboard` | Error 403 | Critical |
| QA-SEC-05 | Akses URL apapun tanpa autentikasi | Redirect ke `/login` | Critical |

### Pemisahan Data Pasien

| Req ID | Deskripsi | Expected Behavior | Prioritas |
|---|---|---|---|
| QA-SEC-06 | Pasien A mencoba melihat data pasien B | Perlu diverifikasi — saat ini NEEDS BUSINESS CONFIRMATION | High |

---

## Prioritas Testing

| Prioritas | Jumlah Requirements |
|---|---|
| Critical | 18 |
| High | 20 |
| Medium | 10 |
| **Total** | **48** |
