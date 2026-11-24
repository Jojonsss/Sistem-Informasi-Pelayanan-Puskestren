# DATA DICTIONARY
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24 | **Sumber:** Database Migrations + Models

---

## Tabel: users

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| name | varchar(255) | No | - | Nama lengkap pengguna |
| email | varchar(255) | No | UNIQUE | Email login (unik) |
| email_verified_at | timestamp | Yes | - | Waktu verifikasi email |
| password | varchar(255) | No | - | Password (hashed bcrypt) |
| role | enum | No | DEFAULT 'pasien' | Role: `pasien`, `admin`, `dokter` |
| status | enum | No | DEFAULT 'aktif' | Status akun: `aktif`, `nonaktif` |
| remember_token | varchar(100) | Yes | - | Token remember-me |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: pasiens

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id_pasien | bigint (auto) | No | PK | Primary key (custom PK) |
| user_id | bigint | No | FK → users.id | Relasi ke akun user |
| jenis_pasien | varchar(255) | No | - | Jenis pasien (santri/staf/dll) |
| nama | varchar(255) | No | - | Nama pasien |
| alamat | text | Yes | - | Alamat pasien |
| asrama | varchar(255) | Yes | - | Nama asrama (konteks pesantren) |
| no_identitas | varchar(255) | Yes | - | Nomor identitas (NIS/KTP) |
| tanggal_lahir | date | Yes | - | Tanggal lahir |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: dokters

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| user_id | bigint | No | FK → users.id | Relasi ke akun user |
| poli_id | bigint | No | FK → polis.id | Poli tempat dokter bertugas |
| nama | varchar(255) | No | - | Nama dokter |
| spesialisasi | varchar(255) | Yes | - | Spesialisasi medis |
| no_sip | varchar(255) | Yes | - | Nomor Surat Izin Praktik |
| no_hp | varchar(255) | Yes | - | Nomor handphone |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: admins

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| user_id | bigint | No | FK → users.id | Relasi ke akun user |
| nama | varchar(255) | No | - | Nama admin |
| no_hp | varchar(255) | Yes | - | Nomor handphone |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: polis

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| nama_poli | varchar(255) | No | - | Nama poliklinik |
| deskripsi | text | Yes | - | Deskripsi poli |
| status | enum | No | - | Status poli (aktif/nonaktif — perlu konfirmasi enum) |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: kunjungans

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| pasien_id | bigint | No | FK → pasiens.id_pasien | Pasien yang berkunjung |
| dokter_id | bigint | No | FK → dokters.id | Dokter yang menangani |
| poli_id | bigint | No | FK → polis.id | Poli tujuan kunjungan |
| tanggal_kunjungan | date | No | - | Tanggal kunjungan |
| status | varchar(255) | No | - | Status: `menunggu`, `selesai` |
| keluhan | text | Yes | - | Keluhan pasien |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: antreans

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| kunjungan_id | bigint | No | FK → kunjungans.id | Kunjungan terkait |
| nomor_antrian | int | No | - | Nomor urut antrean |
| status | enum | No | - | Status: `menunggu`, `dipanggil` |
| waktu_daftar | datetime | No | - | Waktu pendaftaran antrean |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: pemeriksaans

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| kunjungan_id | bigint | No | FK → kunjungans.id | Kunjungan terkait |
| keluhan | text | Yes | - | Keluhan yang disampaikan saat periksa |
| hasil_pemeriksaan | text | Yes | - | Hasil fisik pemeriksaan |
| riwayat_penyakit | text | Yes | - | Riwayat penyakit pasien |
| tanggal_periksa | datetime | No | - | Waktu pemeriksaan |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: diagnoses

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| kunjungan_id | bigint | No | FK UNIQUE → kunjungans.id (cascade delete) | Kunjungan terkait (1:1) |
| diagnosis | text | No | - | Teks diagnosis medis |
| tindakan | text | Yes | - | Tindakan medis yang dilakukan |
| catatan | text | Yes | - | Catatan tambahan dokter |
| tanggal_diagnosis | datetime | No | - | Waktu diagnosis dicatat |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: laporans

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| admin_id | bigint | No | FK → admins.id (restrict delete) | Admin pembuat laporan |
| jenis_laporan | varchar(255) | No | - | Jenis laporan |
| periode | varchar(255) | No | - | Periode laporan |
| tanggal_cetak | datetime | No | - | Waktu cetak laporan |
| file_laporan | varchar(255) | Yes | - | Path file laporan |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |

---

## Tabel: push_subscriptions

| Kolom | Tipe Data | Nullable | Constraint | Deskripsi |
|---|---|---|---|---|
| id | bigint (auto) | No | PK | Primary key |
| id_pasien | bigint | No | FK → pasiens.id_pasien (cascade delete) | Pasien pemilik subscription |
| endpoint | text | No | UNIQUE | Web Push endpoint URL |
| public_key | text | No | - | VAPID public key |
| auth_token | text | No | - | Auth token push |
| content_encoding | varchar(255) | No | DEFAULT 'aes128gcm' | Encoding konten |
| created_at | timestamp | Yes | - | Waktu dibuat |
| updated_at | timestamp | Yes | - | Waktu diperbarui |
