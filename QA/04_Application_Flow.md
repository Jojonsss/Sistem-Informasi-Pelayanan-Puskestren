# APPLICATION FLOW & BUSINESS PROCESS
## Sistem Informasi Pelayanan Puskestren

**Versi:** 1.0 | **Tanggal:** 2026-11-24

---

## 1. Authentication Flow

```mermaid
flowchart TD
    A([Start]) --> B[Buka /login]
    B --> C[Input Email & Password]
    C --> D{Validasi Credentials}
    D -->|Email/Password Salah| E[Tampil Error Message]
    E --> C
    D -->|Status nonaktif| E
    D -->|Valid & Aktif| F{Cek Role}
    F -->|admin| G[Redirect /admin/dashboard]
    F -->|dokter| H[Redirect /dokter/dashboard]
    F -->|pasien| I[Redirect /pasien/dashboard]
    F -->|role tidak valid| J[Logout + Error 403]
```

---

## 2. Alur Utama Pelayanan Pasien

```mermaid
flowchart TD
    A([Pasien Login]) --> B[Dashboard Pasien]
    B --> C[Menu Pendaftaran]
    C --> D[Isi Form Kunjungan\npilih Poli & Dokter, isi Keluhan]
    D --> E{Simpan Kunjungan}
    E -->|Berhasil| F[Sistem Buat Nomor Antrean]
    F --> G[Pasien Lihat Antrean]
    G --> H{Status Antrean}
    H -->|Menunggu| G
    H -->|Dipanggil| I[Pasien Datang ke Poli]
    I --> J[Dokter Lakukan Pemeriksaan]
    J --> K[Dokter Catat Diagnosis]
    K --> L[Status Kunjungan = Selesai]
    L --> M[Pasien Lihat Riwayat]
```

---

## 3. Alur Kerja Dokter

```mermaid
flowchart TD
    A([Dokter Login]) --> B[Dashboard Dokter\nLihat statistik & kunjungan terbaru]
    B --> C{Pilih Menu}
    C --> D[Pasien\nDaftar, Search, Filter]
    C --> E[Pemeriksaan\nDaftar antrian menunggu]
    C --> F[Diagnosis\nDaftar kunjungan untuk diagnosis]
    C --> G[Riwayat\nSeluruh riwayat kunjungan]
    D --> D1[Detail Pasien]
    D --> D2[Tambah Pasien]
    D --> D3[Edit Pasien]
    D --> D4[Hapus Pasien]
    E --> E1[Pilih Kunjungan\nSimpan Pemeriksaan]
    F --> F1[Pilih Kunjungan\nSimpan Diagnosis]
```

---

## 4. Alur Manajemen Pengguna (Admin)

```mermaid
flowchart TD
    A([Admin Login]) --> B[Dashboard Admin]
    B --> C[Menu Users]
    C --> D[Daftar Semua Pengguna]
    D --> E{Aksi}
    E -->|Tambah| F[Form Tambah Pengguna\nnama, email, password, role, status]
    E -->|Edit| G[Form Edit Pengguna\nnama, email, role, status, password opsional]
    E -->|Hapus| H{Cek Self-Delete}
    F --> I[Simpan Pengguna Baru]
    G --> J[Update Data Pengguna]
    H -->|Akun Sendiri| K[Error: Tidak Dapat Dihapus]
    H -->|Akun Lain| L[Hapus Pengguna]
```

---

## 5. Data Relationship

```mermaid
erDiagram
    users {
        int id PK
        string name
        string email
        string password
        enum role
        enum status
    }
    pasiens {
        int id_pasien PK
        int user_id FK
        string jenis_pasien
        string nama
        string alamat
        string asrama
        string no_identitas
        date tanggal_lahir
    }
    dokters {
        int id PK
        int user_id FK
        int poli_id FK
        string nama
        string spesialisasi
        string no_sip
    }
    admins {
        int id PK
        int user_id FK
        string nama
        string no_hp
    }
    polis {
        int id PK
        string nama_poli
        string deskripsi
        enum status
    }
    kunjungans {
        int id PK
        int pasien_id FK
        int dokter_id FK
        int poli_id FK
        date tanggal_kunjungan
        enum status
        text keluhan
    }
    antreans {
        int id PK
        int kunjungan_id FK
        int nomor_antrian
        enum status
        datetime waktu_daftar
    }
    pemeriksaans {
        int id PK
        int kunjungan_id FK
        text keluhan
        text hasil_pemeriksaan
        text riwayat_penyakit
        datetime tanggal_periksa
    }
    diagnoses {
        int id PK
        int kunjungan_id FK
        text diagnosis
        text tindakan
        text catatan
        datetime tanggal_diagnosis
    }
    laporans {
        int id PK
        int admin_id FK
        string jenis_laporan
        string periode
        datetime tanggal_cetak
    }

    users ||--o| pasiens : "is"
    users ||--o| dokters : "is"
    users ||--o| admins : "is"
    polis ||--o{ dokters : "has"
    pasiens ||--o{ kunjungans : "has"
    dokters ||--o{ kunjungans : "handles"
    polis ||--o{ kunjungans : "in"
    kunjungans ||--o| antreans : "has"
    kunjungans ||--o| pemeriksaans : "has"
    kunjungans ||--o| diagnoses : "has"
    admins ||--o{ laporans : "creates"
```

---

## 6. Status Kunjungan

| Status | Deskripsi |
|---|---|
| `menunggu` | Pasien telah mendaftar, belum dipanggil/diperiksa |
| `selesai` | Proses pemeriksaan dan diagnosis telah dilakukan |

> **Catatan:** Status kunjungan tambahan seperti `dipanggil`, `batal` belum terverifikasi melalui kode controller. Kolom antrean memiliki status `menunggu` dan `dipanggil`.

---

## 7. Business Rules yang Ditemukan

| Rule ID | Deskripsi | Sumber |
|---|---|---|
| BR-01 | Login hanya berhasil jika `status = 'aktif'` | AuthController |
| BR-02 | Role harus salah satu dari: `pasien`, `admin`, `dokter` | Migration + Controller |
| BR-03 | Email bersifat unik di tabel users | Migration + Validation |
| BR-04 | Password minimal 8 karakter saat membuat pengguna baru | UserManagementController |
| BR-05 | Admin tidak dapat menghapus akun sendiri | UserManagementController |
| BR-06 | Satu kunjungan hanya memiliki satu pemeriksaan | Relasi HasOne di Model |
| BR-07 | Satu kunjungan hanya memiliki satu diagnosis | Relasi HasOne di Model |
| BR-08 | Satu kunjungan hanya memiliki satu nomor antrean | Relasi HasOne di Model |
| BR-09 | Diagnosis terhapus jika kunjungan dihapus (cascadeOnDelete) | Migration diagnoses |
| BR-10 | Laporan admin tidak bisa dihapus jika admin terhapus (restrictOnDelete) | Migration laporans |
