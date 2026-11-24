# USER TUTORIAL
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24
**Bahasa:** Indonesia

---

## Pengantar

Sistem Informasi Pelayanan Puskestren adalah aplikasi web untuk memudahkan proses pelayanan kesehatan di lingkungan pondok pesantren. Panduan ini dibagi berdasarkan tiga peran pengguna: **Pasien**, **Dokter**, dan **Admin**.

---

# BAGIAN A: PANDUAN PASIEN

## A.1 Memulai Aplikasi

1. Buka browser (Chrome/Firefox/Edge)
2. Ketik alamat aplikasi: `http://localhost:8000` (atau alamat yang diberikan admin)
3. Anda akan diarahkan ke halaman **Login**

---

## A.2 Login sebagai Pasien

1. Pada halaman login, masukkan:
   - **Email**: alamat email yang diberikan admin saat registrasi
   - **Password**: password yang ditetapkan saat akun dibuat
2. Klik tombol **Masuk**
3. Jika berhasil, Anda akan diarahkan ke **Dashboard Pasien**

> **Catatan:** Pastikan akun Anda dalam status **aktif**. Jika tidak bisa masuk, hubungi admin.

---

## A.3 Dashboard Pasien

Setelah login, halaman Dashboard menampilkan ringkasan informasi akun dan pelayanan Anda.

---

## A.4 Mendaftarkan Kunjungan

Gunakan fitur ini untuk mendaftar ke poliklinik dan mendapat nomor antrean.

**Langkah-langkah:**
1. Klik menu **Pendaftaran** di navigasi
2. Pilih **Poli** yang dituju
3. Pilih **Dokter** yang tersedia
4. Isi kolom **Keluhan** (opsional namun dianjurkan)
5. Klik **Daftar** / **Submit**
6. Sistem akan secara otomatis membuat nomor antrean untuk Anda

---

## A.5 Melihat Nomor Antrean

1. Klik menu **Antrean** di navigasi
2. Nomor antrean dan status saat ini akan ditampilkan
3. Status antrean:
   - **Menunggu**: Anda belum dipanggil
   - **Dipanggil**: Silakan menuju poliklinik

---

## A.6 Melihat Riwayat Kunjungan

1. Klik menu **Riwayat** di navigasi
2. Daftar seluruh kunjungan Anda akan ditampilkan beserta:
   - Poli yang dikunjungi
   - Dokter yang menangani
   - Tanggal kunjungan
   - Status kunjungan

---

## A.7 Logout

1. Cari tombol **Logout** atau **Keluar** di sudut halaman (biasanya kanan atas)
2. Klik tombol tersebut
3. Anda akan diarahkan kembali ke halaman Login

---

# BAGIAN B: PANDUAN DOKTER

## B.1 Login sebagai Dokter

1. Buka halaman login aplikasi
2. Masukkan email dan password akun dokter
3. Klik **Masuk**
4. Anda akan diarahkan ke **Dashboard Dokter**

---

## B.2 Dashboard Dokter

Dashboard dokter menampilkan:
- **Total Pasien** terdaftar
- **Kunjungan Hari Ini**
- **Pasien Menunggu**
- **Pasien Selesai**
- **5 Kunjungan Terbaru**

---

## B.3 Mengelola Data Pasien

### Melihat Daftar Pasien
1. Klik menu **Pasien** di navigasi
2. Daftar pasien ditampilkan dengan 10 data per halaman
3. Gunakan **kotak pencarian** untuk mencari berdasarkan nama atau nomor identitas
4. Gunakan **dropdown Filter Jenis Pasien** untuk memfilter berdasarkan kategori

### Melihat Detail Pasien
1. Klik nama atau tombol **Detail** pada pasien yang ingin dilihat
2. Halaman detail menampilkan profil pasien beserta riwayat kunjungan

### Menambah Pasien Baru
1. Klik tombol **Tambah Pasien** / **+ Pasien Baru**
2. Isi form dengan data pasien
3. Klik **Simpan**

### Mengedit Data Pasien
1. Pada daftar pasien, klik tombol **Edit** pada baris pasien yang akan diubah
2. Perbarui data yang diperlukan
3. Klik **Update** / **Simpan Perubahan**

### Menghapus Data Pasien
1. Pada daftar pasien, klik tombol **Hapus** pada baris pasien
2. Konfirmasi penghapusan

---

## B.4 Melakukan Pemeriksaan

1. Klik menu **Pemeriksaan** di navigasi
2. Daftar pasien yang menunggu pemeriksaan akan ditampilkan
3. Pilih pasien yang akan diperiksa
4. Isi form pemeriksaan:
   - **Keluhan**: keluhan yang disampaikan pasien
   - **Hasil Pemeriksaan**: hasil observasi fisik dokter
   - **Riwayat Penyakit**: riwayat penyakit yang relevan
5. Klik **Simpan Pemeriksaan**

---

## B.5 Mencatat Diagnosis

1. Klik menu **Diagnosis** di navigasi
2. Pilih kunjungan pasien yang akan didiagnosis
3. Isi form diagnosis:
   - **Diagnosis**: teks diagnosis medis
   - **Tindakan**: tindakan medis yang dilakukan (opsional)
   - **Catatan**: catatan tambahan dokter (opsional)
4. Klik **Simpan Diagnosis**

---

## B.6 Melihat Riwayat Pasien

1. Klik menu **Riwayat** di navigasi
2. Seluruh riwayat kunjungan dari semua pasien ditampilkan

---

# BAGIAN C: PANDUAN ADMIN

## C.1 Login sebagai Admin

1. Buka halaman login aplikasi
2. Masukkan email dan password akun admin
3. Klik **Masuk**
4. Anda akan diarahkan ke **Dashboard Admin**

---

## C.2 Mengelola Pengguna

Fitur utama admin adalah manajemen akun pengguna sistem.

### Melihat Daftar Pengguna
1. Klik menu **Users** / **Pengguna** di navigasi
2. Semua pengguna terdaftar (pasien, dokter, admin) akan ditampilkan

### Menambah Pengguna Baru
1. Klik tombol **+ Tambah Pengguna**
2. Isi form berikut:
   - **Name**: nama lengkap pengguna
   - **Email**: alamat email (harus unik)
   - **Password**: minimal **8 karakter**
   - **Role**: pilih `pasien`, `dokter`, atau `admin`
   - **Status**: pilih `aktif` atau `nonaktif`
3. Klik **Simpan**

> **Penting:** Hanya pengguna dengan status **aktif** yang dapat login ke sistem.

### Mengedit Data Pengguna
1. Pada daftar pengguna, klik tombol **Edit**
2. Ubah data yang diperlukan
3. Kolom **Password** bersifat opsional — kosongkan jika tidak ingin mengubah password
4. Klik **Update**

### Menonaktifkan Pengguna
1. Klik **Edit** pada pengguna yang akan dinonaktifkan
2. Ubah **Status** menjadi `nonaktif`
3. Klik **Update**
4. Pengguna tidak dapat login selama berstatus nonaktif

### Menghapus Pengguna
1. Pada daftar pengguna, klik tombol **Hapus**
2. Konfirmasi penghapusan

> **Catatan:** Admin tidak dapat menghapus akun yang sedang digunakan untuk login.

---

# BAGIAN D: TROUBLESHOOTING

| Masalah | Kemungkinan Penyebab | Solusi |
|---|---|---|
| Tidak bisa login | Email/password salah | Periksa ulang email dan password |
| Tidak bisa login | Akun nonaktif | Hubungi admin untuk mengaktifkan akun |
| Halaman error 403 | Mengakses halaman bukan milik role Anda | Gunakan menu yang sesuai dengan role |
| Halaman redirect ke login | Sesi habis | Login kembali |
| Nomor antrean tidak muncul | Belum mendaftar kunjungan | Daftarkan kunjungan terlebih dahulu |
| Data tidak tersimpan | Validasi form gagal | Periksa pesan error yang muncul dan isi ulang |

---

*Tutorial ini dibuat berdasarkan analisis source code aplikasi. Beberapa tampilan UI mungkin berbeda dengan versi terbaru aplikasi.*
