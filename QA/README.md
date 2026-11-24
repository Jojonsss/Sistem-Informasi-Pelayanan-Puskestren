# README — QA Documentation
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.1 | **Tanggal:** 2026-11-24

---

## Daftar Dokumen

| No | File | Deskripsi |
|---|---|---|
| 01 | [01_Application_Overview.md](./01_Application_Overview.md) | Profil aplikasi, teknologi, dan keterbatasan discovery |
| 02 | [02_Feature_Inventory.md](./02_Feature_Inventory.md) | Inventaris lengkap 30 fitur yang ditemukan per modul |
| 03 | [03_Role_Permission_Matrix.md](./03_Role_Permission_Matrix.md) | Matriks hak akses per role (Admin, Dokter, Pasien) |
| 04 | [04_Application_Flow.md](./04_Application_Flow.md) | Diagram alur bisnis, ERD, business rules, dan status kunjungan |
| 05 | [05_Data_Dictionary.md](./05_Data_Dictionary.md) | Kamus data lengkap untuk semua 10 tabel database |
| 06 | [06_QA_Requirement_Specification.md](./06_QA_Requirement_Specification.md) | 48 kebutuhan QA terstruktur per modul dan kategori |
| 07 | [07_Test_Case_Catalogue.md](./07_Test_Case_Catalogue.md) | 22 test case siap eksekusi dengan langkah detail |
| 08 | [08_QA_Testing_Report.md](./08_QA_Testing_Report.md) | Laporan QA lengkap: temuan, bug, risiko, rekomendasi |
| 09 | [09_User_Tutorial.md](./09_User_Tutorial.md) | Panduan penggunaan aplikasi per role (ID) |
| 10 | [10_Findings_dan_Rekomendasi.md](./10_Findings_dan_Rekomendasi.md) | Detail 8 temuan kode mendalam, rekomendasi, dan status verifikasi |

---

## Skill yang Digunakan

Dokumentasi ini dihasilkan berdasarkan dua skill:

1. **application-discovery-qa-documentation** — Discovery, pemetaan fitur, alur, data, dan kebutuhan QA
2. **website-qa-automation-architect** — Desain test case, klasifikasi bug, pelaporan QA

---

## Traceability Map

```
Project: Sistem Informasi Pelayanan Puskestren
└── MOD-AUTH (Autentikasi)
│   └── F-AUTH-01 ... F-AUTH-04
│       └── QA-AUTH-01 ... QA-AUTH-08
│           └── TC-AUTH-001 ... TC-AUTH-007
├── MOD-PAS (Pasien)
│   └── F-PAS-01 ... F-PAS-06
│       └── QA-PAS-01 ... QA-PAS-09
│           └── TC-PAS-001 ... TC-PAS-005
├── MOD-DOK (Dokter)
│   └── F-DOK-01 ... F-DOK-11
│       └── QA-DOK-01 ... QA-DOK-15
│           └── TC-DOK-001 ... TC-DOK-004
├── MOD-ADM (Admin)
│   └── F-ADM-01 ... F-ADM-07
│       └── QA-ADM-01 ... QA-ADM-12
│           └── TC-ADM-001 ... TC-ADM-004
└── Security
    └── QA-SEC-01 ... QA-SEC-06
        └── TC-SEC-001, TC-SEC-002
```

---

## Status Bug & Perbaikan

| Bug ID | Judul | Severity | Status |
|---|---|---|---|
| BUG-001 | Inkonsistensi FK di Model Kunjungan | High | ✅ **Fixed & Verified** |
| BUG-002 | Inkonsistensi FK di Model Pemeriksaan | High | ✅ **Fixed & Verified** |
| BUG-003 | VAPID key placeholder di .env | Medium | ✅ **Fixed & Verified** |
| FINDING-01 & 04 | Primary key & kolom Model Pasien | Critical | ✅ **Fixed & Verified** |
| FINDING-05 | Counter `diperiksa` di dashboard dokter | High | ✅ **Fixed & Verified** |
| FINDING-06 | Filter poli aktif di form pendaftaran | Medium | ✅ **Fixed & Verified** |
| Migration Pending | `push_subscriptions` migration error | High | ✅ **Fixed & Migrated** |

---

## Langkah Selanjutnya

1. **Jalankan test case browser** menggunakan Playwright atau pengujian manual untuk verifikasi UI end-to-end.
2. **Uji alur pelayanan lengkap**:
   - Login Pasien -> Mendaftar Kunjungan -> Mendapat Nomor Antrean
   - Login Dokter -> Memeriksa Pasien -> Menyimpan Hasil Pemeriksaan -> Menyimpan Diagnosis
   - Login Pasien -> Melihat Status Kunjungan Selesai & Riwayat
