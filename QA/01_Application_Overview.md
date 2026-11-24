# APPLICATION OVERVIEW
## Sistem Informasi Pelayanan Puskestren

---

| Atribut | Detail |
|---|---|
| **Nama Proyek** | Sistem Informasi Pelayanan Puskestren |
| **Jenis Aplikasi** | Healthcare Information System — Administration System |
| **Framework** | Laravel (PHP) + Blade Template Engine |
| **Database** | MySQL (database: `puskestren`) |
| **Environment** | Local Development (Laragon) |
| **URL Aplikasi** | http://localhost:8000 |
| **Tanggal Discovery** | 2026-11-24 |
| **Versi Discovery** | v1.0 |

---

## 1. Deskripsi Aplikasi

Sistem Informasi Pelayanan Puskestren adalah aplikasi web berbasis Laravel yang dirancang untuk mengelola proses pelayanan kesehatan di lingkungan pondok pesantren (puskestren). Aplikasi ini mencakup proses pendaftaran pasien, antrean, pemeriksaan medis, diagnosis, dan manajemen pengguna.

## 2. Tujuan Utama

- Memudahkan pasien (santri/staf pesantren) mendaftar pelayanan kesehatan secara mandiri.
- Membantu dokter mengelola data pasien, melakukan pemeriksaan, dan mencatat diagnosis.
- Memberikan admin kontrol atas manajemen akun pengguna sistem.

## 3. Target Pengguna

| Role | Deskripsi |
|---|---|
| **Pasien** | Santri atau warga pesantren yang membutuhkan layanan kesehatan |
| **Dokter** | Tenaga medis yang melakukan pemeriksaan dan diagnosis |
| **Admin** | Administrator sistem yang mengelola akun pengguna |

## 4. Proses Bisnis Utama

```
Pasien mendaftar kunjungan → Sistem membuat nomor antrean → 
Dokter memanggil pasien → Dokter melakukan pemeriksaan → 
Dokter mencatat diagnosis → Kunjungan selesai
```

## 5. Technology Stack

| Komponen | Teknologi |
|---|---|
| **Backend Framework** | Laravel (PHP) |
| **Template Engine** | Blade |
| **Database** | MySQL |
| **Frontend** | HTML, CSS, JavaScript (Vite) |
| **Push Notification** | Web Push (minishlink/webpush) |
| **Queue** | Database Queue |
| **Session** | File-based Session |
| **Authentication** | Laravel Auth (Email + Password) |

## 6. Keterbatasan Discovery

- Pengujian browser aktual tidak dilakukan karena tidak ada remote browser/Playwright yang terkonfigurasi.
- Discovery dilakukan melalui analisis source code (routes, controllers, models, migrations, views).
- Screenshot aktual tidak tersedia — semua bukti berasal dari analisis kode.
- Beberapa fitur dalam model (seperti Laporan) belum memiliki route dan controller yang terimplementasi.
