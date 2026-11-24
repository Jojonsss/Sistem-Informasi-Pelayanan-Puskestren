const fs = require('fs');
const path = require('path');
const docx = require('docx');
const { 
    Document, Packer, Paragraph, TextRun, HeadingLevel, ImageRun, 
    Table, TableRow, TableCell, WidthType, BorderStyle, AlignmentType, ShadingType 
} = docx;

const screenshotDir = path.join(__dirname, 'screenshots');

function getImage(filename, width = 560, height = 350) {
    const filePath = path.join(screenshotDir, filename);
    if (!fs.existsSync(filePath)) {
        console.warn(`File ${filename} tidak ditemukan!`);
        return new Paragraph({ children: [new TextRun(`[Gambar ${filename} tidak ditemukan]`)] });
    }
    const data = fs.readFileSync(filePath);
    return new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 120, after: 120 },
        children: [
            new ImageRun({
                data: data,
                transformation: {
                    width: width,
                    height: height
                }
            })
        ]
    });
}

function makeTitle(text) {
    return new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 300, after: 100 },
        children: [
            new TextRun({
                text: text,
                bold: true,
                size: 36, // 18pt
                color: "1E3A8A",
                font: "Calibri"
            })
        ]
    });
}

function makeSubtitle(text) {
    return new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 50, after: 300 },
        children: [
            new TextRun({
                text: text,
                bold: true,
                size: 26, // 13pt
                color: "4B5563",
                font: "Calibri"
            })
        ]
    });
}

function makeHeading1(text) {
    return new Paragraph({
        heading: HeadingLevel.HEADING_1,
        spacing: { before: 300, after: 120 },
        children: [
            new TextRun({
                text: text,
                bold: true,
                size: 28, // 14pt
                color: "1E40AF",
                font: "Calibri"
            })
        ]
    });
}

function makeHeading2(text) {
    return new Paragraph({
        heading: HeadingLevel.HEADING_2,
        spacing: { before: 200, after: 80 },
        children: [
            new TextRun({
                text: text,
                bold: true,
                size: 24, // 12pt
                color: "047857",
                font: "Calibri"
            })
        ]
    });
}

function makeParagraph(text, bold = false) {
    return new Paragraph({
        spacing: { before: 60, after: 60 },
        children: [
            new TextRun({
                text: text,
                bold: bold,
                size: 22, // 11pt
                font: "Calibri"
            })
        ]
    });
}

function makeCallout(label, text) {
    return new Paragraph({
        spacing: { before: 100, after: 100 },
        children: [
            new TextRun({
                text: `📌 ${label}: `,
                bold: true,
                size: 22,
                color: "1E3A8A",
                font: "Calibri"
            }),
            new TextRun({
                text: text,
                size: 22,
                color: "374151",
                font: "Calibri"
            })
        ]
    });
}

function makeImageCaption(caption) {
    return new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 40, after: 200 },
        children: [
            new TextRun({
                text: caption,
                italics: true,
                size: 20, // 10pt
                color: "6B7280",
                font: "Calibri"
            })
        ]
    });
}

function createTableCell(text, bold = false, isHeader = false, widthPct = null) {
    return new TableCell({
        width: widthPct ? { size: widthPct, type: WidthType.PERCENTAGE } : undefined,
        shading: isHeader ? { fill: "1E3A8A" } : undefined,
        children: [
            new Paragraph({
                spacing: { before: 60, after: 60 },
                children: [
                    new TextRun({
                        text: text,
                        bold: bold || isHeader,
                        color: isHeader ? "FFFFFF" : "1F2937",
                        size: isHeader ? 20 : 19,
                        font: "Calibri"
                    })
                ]
            })
        ]
    });
}

async function buildDocx() {
    console.log("Membuat dokumen Word (.docx)...");

    const doc = new Document({
        sections: [{
            properties: {
                page: {
                    margin: {
                        top: 1000,
                        right: 1000,
                        bottom: 1000,
                        left: 1000,
                    }
                }
            },
            children: [
                makeTitle("DOKUMENTASI HASIL PENGUJIAN DAN PANDUAN TUTORIAL APLIKASI"),
                makeSubtitle("SISTEM INFORMASI PELAYANAN PUSKESTREN"),
                
                new Paragraph({
                    alignment: AlignmentType.CENTER,
                    spacing: { after: 300 },
                    children: [
                        new TextRun({
                            text: "Status: 100% PASSED (22/22 Test Cases) | Versi: 2.0 | Tanggal: 24 November 2026\nEnvironment: Localhost Laragon (PHP 8.3.35, MySQL 8.0.30, Laravel 11.31)",
                            bold: true,
                            size: 20,
                            color: "059669",
                            font: "Calibri"
                        })
                    ]
                }),

                makeHeading1("1. RINGKASAN EKSEKUTIF"),
                makeParagraph("Dokumen ini berisi panduan penggunaan sistem (User Tutorial) langkah-demi-langkah dari awal sampai akhir, dilengkapi dengan tangkapan layar (screenshot) asli dari aplikasi serta bukti verifikasi hasil pengujian kualitas (Quality Assurance)."),
                makeParagraph("Sistem Informasi Pelayanan Puskestren menyediakan 3 portal utama:"),
                makeParagraph("1. Portal Pasien: Registrasi antrean kunjungan, pemantauan nomor antrean langsung, dan riwayat kunjungan."),
                makeParagraph("2. Portal Dokter: Dashboard statistik 'Sedang Diperiksa', rekam medis pasien, input hasil pemeriksaan, dan pencatatan diagnosis/tindakan."),
                makeParagraph("3. Portal Admin: Manajemen pengguna (User CRUD), pengaturan role (Pasien, Dokter, Admin), dan proteksi akun."),

                makeCallout("Hasil Pengujian Regresi", "Semua 22 test case fungsional, integrasi, dan keamanan berstatus PASSED (Tingkat kelulusan 100%). Seluruh 8 temuan bug struktural telah diperbaiki dan diverifikasi."),

                makeHeading1("2. ALUR 1: AUTENTIKASI PENGGUNA (LOGIN & LOGOUT)"),
                makeParagraph("Setiap pengguna mengakses sistem melalui pintu masuk utama pada alamat http://localhost:8000/login."),
                
                makeHeading2("2.1 Halaman Login Utama"),
                makeParagraph("Halaman login bersih dengan form input email dan password, serta tombol masuk."),
                getImage("01_halaman_login.png", 540, 310),
                makeImageCaption("Gambar 1: Tampilan Halaman Login Utama Puskestren"),

                makeHeading2("2.2 Input Kredensial dan Validasi"),
                makeParagraph("Sistem melakukan validasi terhadap format email, kecocokan password dengan hash bcrypt, dan memastikan status akun 'aktif'."),
                getImage("02_input_login_pasien.png", 540, 310),
                makeImageCaption("Gambar 2: Pengisian Kredensial Login Pasien"),

                makeHeading1("3. ALUR 2: PORTAL PELAYANAN PASIEN"),
                makeParagraph("Setelah login berhasil, pasien langsung diarahkan ke Dashboard Pasien."),

                makeHeading2("3.1 Dashboard Pasien"),
                makeParagraph("Dashboard menampilkan sambutan personal dengan memanggil accessor nama pasien (Prof. Willy Hermiston), ringkasan kunjungan, status antrean aktif, dan tombol akses cepat."),
                getImage("03_dashboard_pasien.png", 540, 310),
                makeImageCaption("Gambar 3: Dashboard Pasien dengan Accessor Nama dan Status Antrean"),

                makeHeading2("3.2 Formulir Pendaftaran Kunjungan"),
                makeParagraph("Pasien memilih poli tujuan, dokter yang bertugas, tanggal kunjungan (tidak boleh sebelum hari ini), dan mengisi keluhan awal. Form ini telah dilengkapi filter dinamis antar-dropdown."),
                getImage("04_pendaftaran_kunjungan_pasien.png", 540, 310),
                makeImageCaption("Gambar 4: Formulir Pendaftaran Kunjungan Pasien"),

                makeHeading2("3.3 Pengisian Data Kunjungan"),
                makeParagraph("Contoh pengisian data keluhan pasien sebelum disimpan ke sistem."),
                getImage("05_pendaftaran_terisi_pasien.png", 540, 310),
                makeImageCaption("Gambar 5: Data Pendaftaran Kunjungan Terisi Lengkap"),

                makeHeading2("3.4 Halaman Antrean Pasien"),
                makeParagraph("Setelah submit berhasil, pasien dialihkan ke Halaman Antrean untuk melihat nomor antrean, nama poli, dokter yang melayani, dan status panggil."),
                getImage("06_antrean_pasien.png", 540, 310),
                makeImageCaption("Gambar 6: Halaman Antrean Pasien dengan Accessor Nomor Antrean Aktif"),

                makeHeading2("3.5 Riwayat Kunjungan Pasien"),
                makeParagraph("Halaman riwayat mencatat seluruh histori pemeriksaan pasien beserta tanggal kunjungan, dokter pemeriksa, keluhan, dan status akhir."),
                getImage("07_riwayat_pasien.png", 540, 310),
                makeImageCaption("Gambar 7: Halaman Riwayat Kunjungan Pasien"),

                makeHeading1("4. ALUR 3: PORTAL DOKTER (PELAYANAN MEDIS)"),
                makeParagraph("Dokter memiliki hak akses untuk memeriksa antrean pasien, mencatat hasil pemeriksaan fisik/vital, dan memberikan diagnosis."),

                makeHeading2("4.1 Login Dokter"),
                makeParagraph("Dokter login menggunakan email dan password terdaftar."),
                getImage("08_input_login_dokter.png", 540, 310),
                makeImageCaption("Gambar 8: Form Login Dokter"),

                makeHeading2("4.2 Dashboard Dokter & Statistik 'Sedang Diperiksa'"),
                makeParagraph("Dashboard dokter menampilkan 4 kartu indikator utama: Total Pasien, Kunjungan Hari Ini, Menunggu, dan 'Sedang Diperiksa' (fitur yang sebelumnya hilang dan kini telah diperbaiki)."),
                getImage("09_dashboard_dokter.png", 540, 310),
                makeImageCaption("Gambar 9: Dashboard Dokter dengan Kartu Metrik 'Sedang Diperiksa'"),

                makeHeading2("4.3 Manajemen dan Pencarian Data Pasien"),
                makeParagraph("Dokter dapat mencari rekam data pasien berdasarkan nama melalui input search, melihat riwayat kunjungan, dan menambah profil pasien baru jika diperlukan."),
                getImage("10_data_pasien_dokter.png", 540, 310),
                makeImageCaption("Gambar 10: Daftar Data Pasien pada Portal Dokter"),

                makeHeading2("4.4 Menu Pemeriksaan Pasien"),
                makeParagraph("Dokter menginput data keluhan terkini, riwayat penyakit, dan hasil pemeriksaan objektif (tensi, suhu tubuh, fisik)."),
                getImage("11_pemeriksaan_dokter.png", 540, 310),
                makeImageCaption("Gambar 11: Menu Input Pemeriksaan Fisik & Vital Pasien"),

                makeHeading2("4.5 Menu Pencatatan Diagnosis & Tindakan"),
                makeParagraph("Dokter mencatat diagnosa medis, tindakan terapi/obat-obatan, dan catatan instruksi perawatan bagi santri/pasien."),
                getImage("12_diagnosis_dokter.png", 540, 310),
                makeImageCaption("Gambar 12: Menu Diagnosis Medis Pasien"),

                makeHeading1("5. ALUR 4: PORTAL ADMINISTRATOR (USER MANAGEMENT)"),
                makeParagraph("Administrator mengelola seluruh akun pengguna sistem dan mengatur hak akses."),

                makeHeading2("5.1 Login Admin"),
                makeParagraph("Login akun administrator dengan proteksi role-based access control."),
                getImage("13_input_login_admin.png", 540, 310),
                makeImageCaption("Gambar 13: Form Login Administrator"),

                makeHeading2("5.2 Dashboard Admin"),
                makeParagraph("Halaman ikhtisar administrator untuk memantau navigasi sistem."),
                getImage("14_dashboard_admin.png", 540, 310),
                makeImageCaption("Gambar 14: Dashboard Administrator Puskestren"),

                makeHeading2("5.3 Manajemen Akun Pengguna"),
                makeParagraph("Daftar seluruh akun (Pasien, Dokter, Admin) dengan status aktif/nonaktif dan aksi edit/hapus. Sistem dilengkapi proteksi self-delete (admin tidak bisa menghapus akun yang sedang dipakai)."),
                getImage("15_manajemen_users_admin.png", 540, 310),
                makeImageCaption("Gambar 15: Tabel Manajemen Pengguna Sistem"),

                makeHeading2("5.4 Formulir Penambahan Pengguna Baru"),
                makeParagraph("Formulir penambahan user dengan validasi email unik, password minimal 8 karakter, dan pemilihan role."),
                getImage("16_form_tambah_user_admin.png", 540, 310),
                makeImageCaption("Gambar 16: Formulir Pendaftaran Pengguna Baru"),

                makeHeading1("6. REKAPITULASI HASIL TESTING & VERIFIKASI PERBAIKAN BUG"),
                makeParagraph("Berikut tabel lengkap 22 test case yang dieksekusi dan hasil status verifikasi:"),

                new Table({
                    width: { size: 100, type: WidthType.PERCENTAGE },
                    rows: [
                        new TableRow({
                            children: [
                                createTableCell("ID Test Case", true, true, 20),
                                createTableCell("Modul", true, true, 15),
                                createTableCell("Skenario Pengujian", true, true, 45),
                                createTableCell("Status", true, true, 20),
                            ]
                        }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-001"), createTableCell("AUTH"), createTableCell("Login Sukses Admin ke /admin/dashboard"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-002"), createTableCell("AUTH"), createTableCell("Login Sukses Dokter ke /dokter/dashboard"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-003"), createTableCell("AUTH"), createTableCell("Login Sukses Pasien ke /pasien/dashboard"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-004"), createTableCell("AUTH"), createTableCell("Penolakan login password salah dengan pesan error"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-005"), createTableCell("AUTH"), createTableCell("Penolakan login akun berstatus nonaktif"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-006"), createTableCell("AUTH"), createTableCell("Validasi form email & password wajib diisi"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-AUTH-007"), createTableCell("AUTH"), createTableCell("Logout dan pembersihan sesi pengguna"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-PAS-001"), createTableCell("PASIEN"), createTableCell("Dashboard Pasien render normal dengan accessor nama"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-PAS-002"), createTableCell("PASIEN"), createTableCell("Pendaftaran kunjungan & pembuatan nomor antrean"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-PAS-003"), createTableCell("PASIEN"), createTableCell("Validasi input pendaftaran wajib diisi"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-PAS-004"), createTableCell("PASIEN"), createTableCell("Halaman antrean render dengan accessor nomor antrean"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-PAS-005"), createTableCell("PASIEN"), createTableCell("Halaman riwayat render dengan accessor tanggal & keluhan"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-DOK-001"), createTableCell("DOKTER"), createTableCell("Dashboard Dokter tampil dengan kartu 'Sedang Diperiksa'"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-DOK-002"), createTableCell("DOKTER"), createTableCell("Pencarian pasien akurat berdasarkan kata kunci nama"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-DOK-003"), createTableCell("DOKTER"), createTableCell("Penyimpanan pemeriksaan kunjungan & update status"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-DOK-004"), createTableCell("DOKTER"), createTableCell("Penyimpanan diagnosis medis dan tindakan"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-ADM-001"), createTableCell("ADMIN"), createTableCell("Penambahan pengguna baru dengan data valid"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-ADM-002"), createTableCell("ADMIN"), createTableCell("Validasi penolakan email pengguna duplikat"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-ADM-003"), createTableCell("ADMIN"), createTableCell("Validasi penolakan password kurang dari 8 karakter"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-ADM-004"), createTableCell("ADMIN"), createTableCell("Proteksi pencegahan hapus akun sendiri (self-delete)"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-SEC-001"), createTableCell("SECURITY"), createTableCell("Pemblokiran akses silang role (Pasien ke Admin) HTTP 403"), createTableCell("✅ PASSED") ] }),
                        new TableRow({ children: [ createTableCell("TC-SEC-002"), createTableCell("SECURITY"), createTableCell("Pengalihan seluruh akses tanpa login ke /login"), createTableCell("✅ PASSED") ] }),
                    ]
                }),

                makeHeading1("7. KESIMPULAN"),
                makeParagraph("Berdasarkan pengujian menyeluruh (regression testing) dari awal hingga akhir alur aplikasi, seluruh fungsi utama Sistem Informasi Pelayanan Puskestren telah beroperasi 100% normal dan stabil."),
                makeParagraph("Tangkapan layar pada dokumen ini membuktikan bahwa tampilan antarmuka (UI) telah selaras dengan model database backend, relasi data berfungsi utuh, dan kontrol otorisasi bekerja dengan andal.")
            ]
        }]
    });

    const buffer = await Packer.toBuffer(doc);
    const docxPath = path.join(__dirname, 'Dokumentasi_Testing_Tutorial_Puskestren.docx');
    fs.writeFileSync(docxPath, buffer);
    console.log(`Dokumen Word (.docx) berhasil dibuat di: ${docxPath}`);
}

async function buildHtmlAndMarkdown() {
    console.log("Membuat dokumen HTML dan Markdown...");

    // 1. Markdown
    let md = `# DOKUMENTASI HASIL PENGUJIAN & TUTORIAL SISTEM INFORMASI PELAYANAN PUSKESTREN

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
Setiap pengguna mengakses sistem melalui pintu masuk utama pada URL \`/login\`.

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
Akses administrator dilindungi dengan verifikasi role khusus \`admin\`.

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
`;

    fs.writeFileSync(path.join(__dirname, '09_Dokumentasi_Testing_Tutorial.md'), md);
    console.log("File Markdown 09_Dokumentasi_Testing_Tutorial.md berhasil dibuat.");

    // 2. HTML
    let html = `<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Hasil Testing & Tutorial Puskestren</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background: #f9fafb;
            margin: 0;
            padding: 30px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        h1 {
            color: #1e3a8a;
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 12px;
            margin-top: 0;
            font-size: 26px;
        }
        h2 {
            color: #1e40af;
            margin-top: 35px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
            font-size: 20px;
        }
        h3 {
            color: #047857;
            margin-top: 25px;
            font-size: 16px;
        }
        .meta-box {
            background: #eff6ff;
            border-left: 5px solid #3b82f6;
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .badge-success {
            background: #dcfce7;
            color: #15803d;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
        }
        img {
            max-width: 100%;
            height: auto;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin: 15px 0 5px 0;
            display: block;
        }
        .caption {
            font-size: 13px;
            color: #6b7280;
            font-style: italic;
            text-align: center;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 10px 14px;
            text-align: left;
            font-size: 14px;
        }
        th {
            background: #1e3a8a;
            color: white;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        .no-print-btn {
            background: #1e3a8a;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-bottom: 20px;
        }
        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; padding: 0; max-width: 100%; }
            .no-print-btn { display: none; }
            img { max-width: 90%; page-break-inside: avoid; }
            h2, h3 { page-break-after: avoid; }
        }
    </style>
</head>
<body>
    <div class="container">
        <button class="no-print-btn" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>

        <h1>DOKUMENTASI HASIL TESTING & PANDUAN TUTORIAL APLIKASI</h1>
        <h3 style="color: #4b5563; margin-top: -10px;">SISTEM INFORMASI PELAYANAN PUSKESTREN</h3>

        <div class="meta-box">
            <p style="margin: 0 0 6px 0;"><strong>Status Pengujian:</strong> <span class="badge-success">100% PASSED (22/22 Test Cases)</span></p>
            <p style="margin: 0 0 6px 0;"><strong>Versi Dokumen:</strong> 2.0 | <strong>Tanggal:</strong> 24 November 2026</p>
            <p style="margin: 0;"><strong>Lingkungan Uji:</strong> Localhost Laragon (PHP 8.3.35, MySQL 8.0.30, Laravel 11.31)</p>
        </div>

        <h2>1. Pendahuluan</h2>
        <p>Dokumen ini menyajikan panduan operasional lengkap dari awal hingga akhir untuk tiga peran pengguna: Pasien, Dokter, dan Administrator, dilengkapi dengan tangkapan layar asli aplikasi serta hasil pengujian kualitas fungsional.</p>

        <h2>2. Alur 1: Autentikasi Pengguna</h2>
        <h3>2.1 Halaman Login</h3>
        <p>Halaman autentikasi utama sistem yang melayani seluruh role.</p>
        <img src="screenshots/01_halaman_login.png" alt="Halaman Login">
        <div class="caption">Gambar 1: Halaman Login Utama Puskestren</div>

        <h3>2.2 Pengisian Kredensial</h3>
        <p>Pengguna memasukkan email dan kata sandi yang telah terverifikasi.</p>
        <img src="screenshots/02_input_login_pasien.png" alt="Input Login">
        <div class="caption">Gambar 2: Pengisian Kredensial Akun Pasien</div>

        <h2>3. Alur 2: Pelayanan Pasien</h2>
        <h3>3.1 Dashboard Pasien</h3>
        <p>Dashboard memuat nama pasien melalui accessor model yang telah diperbaiki.</p>
        <img src="screenshots/03_dashboard_pasien.png" alt="Dashboard Pasien">
        <div class="caption">Gambar 3: Dashboard Pasien</div>

        <h3>3.2 Pendaftaran Kunjungan</h3>
        <p>Form pendaftaran dengan filter poli dan dokter aktif.</p>
        <img src="screenshots/04_pendaftaran_kunjungan_pasien.png" alt="Pendaftaran Kunjungan">
        <div class="caption">Gambar 4: Formulir Pendaftaran Kunjungan</div>

        <h3>3.3 Pengisian Data Keluhan</h3>
        <p>Pasien mengisi keluhan awal yang dialami.</p>
        <img src="screenshots/05_pendaftaran_terisi_pasien.png" alt="Keluhan Pasien">
        <div class="caption">Gambar 5: Keluhan Pasien Terisi</div>

        <h3>3.4 Pemantauan Nomor Antrean</h3>
        <p>Nomor antrean dibuat secara otomatis dan ditampilkan pada layar antrean.</p>
        <img src="screenshots/06_antrean_pasien.png" alt="Nomor Antrean">
        <div class="caption">Gambar 6: Halaman Antrean Pasien</div>

        <h3>3.5 Riwayat Pemeriksaan</h3>
        <p>Histori kunjungan pasien tersimpan rapi beserta catatan tanggal dan keluhan.</p>
        <img src="screenshots/07_riwayat_pasien.png" alt="Riwayat Pasien">
        <div class="caption">Gambar 7: Riwayat Kunjungan Pasien</div>

        <h2>4. Alur 3: Portal Dokter</h2>
        <h3>4.1 Login Dokter</h3>
        <img src="screenshots/08_input_login_dokter.png" alt="Login Dokter">
        <div class="caption">Gambar 8: Form Login Dokter</div>

        <h3>4.2 Dashboard Dokter & Statistik "Sedang Diperiksa"</h3>
        <p>Dashboard dokter menampilkan indikator "Sedang Diperiksa" yang sebelumnya hilang.</p>
        <img src="screenshots/09_dashboard_dokter.png" alt="Dashboard Dokter">
        <div class="caption">Gambar 9: Dashboard Dokter dengan Kartu 'Sedang Diperiksa'</div>

        <h3>4.3 Manajemen Data Pasien</h3>
        <p>Fitur pencarian dan penelusuran data pasien klinik.</p>
        <img src="screenshots/10_data_pasien_dokter.png" alt="Data Pasien">
        <div class="caption">Gambar 10: Daftar Data Pasien Dokter</div>

        <h3>4.4 Pemeriksaan Fisik & Vital</h3>
        <p>Pencatatan kondisi objektif pasien oleh dokter pemeriksa.</p>
        <img src="screenshots/11_pemeriksaan_dokter.png" alt="Pemeriksaan Pasien">
        <div class="caption">Gambar 11: Menu Input Pemeriksaan Dokter</div>

        <h3>4.5 Pencatatan Diagnosis Medis</h3>
        <p>Input kesimpulan penyakit dan resep/tindakan medis.</p>
        <img src="screenshots/12_diagnosis_dokter.png" alt="Diagnosis Pasien">
        <div class="caption">Gambar 12: Menu Pencatatan Diagnosis Medis</div>

        <h2>5. Alur 4: Portal Administrator</h2>
        <h3>5.1 Login Admin</h3>
        <img src="screenshots/13_input_login_admin.png" alt="Login Admin">
        <div class="caption">Gambar 13: Login Administrator</div>

        <h3>5.2 Dashboard Admin</h3>
        <img src="screenshots/14_dashboard_admin.png" alt="Dashboard Admin">
        <div class="caption">Gambar 14: Dashboard Administrator</div>

        <h3>5.3 Manajemen Akun Pengguna</h3>
        <p>Tabel master user dengan proteksi pencegahan hapus akun sendiri (self-delete).</p>
        <img src="screenshots/15_manajemen_users_admin.png" alt="Manajemen User">
        <div class="caption">Gambar 15: Manajemen Akun Pengguna</div>

        <h3>5.4 Penambahan Pengguna Baru</h3>
        <p>Form pendaftaran user dengan standar password minimal 8 karakter dan verifikasi email unik.</p>
        <img src="screenshots/16_form_tambah_user_admin.png" alt="Tambah Pengguna">
        <div class="caption">Gambar 16: Form Tambah Pengguna Baru</div>

        <h2>6. Rekapitulasi Hasil Pengujian (100% Passed)</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Test Case</th>
                    <th>Modul</th>
                    <th>Skenario</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>TC-AUTH-001 s/d 007</td><td>AUTH</td><td>Autentikasi, validasi password salah, akun nonaktif, field kosong, & logout</td><td><span class="badge-success">PASSED</span></td></tr>
                <tr><td>TC-PAS-001 s/d 005</td><td>PASIEN</td><td>Dashboard nama pasien, pendaftaran antrean, validasi form, & riwayat kunjungan</td><td><span class="badge-success">PASSED</span></td></tr>
                <tr><td>TC-DOK-001 s/d 004</td><td>DOKTER</td><td>Statistik Sedang Diperiksa, cari pasien, simpan pemeriksaan fisik, & diagnosis</td><td><span class="badge-success">PASSED</span></td></tr>
                <tr><td>TC-ADM-001 s/d 004</td><td>ADMIN</td><td>Tambah user baru, validasi duplikat, proteksi password & self-delete</td><td><span class="badge-success">PASSED</span></td></tr>
                <tr><td>TC-SEC-001 s/d 002</td><td>SECURITY</td><td>Akses silang role ditolak 403 Forbidden & unauthenticated redirect login</td><td><span class="badge-success">PASSED</span></td></tr>
            </tbody>
        </table>

        <h2>7. Kesimpulan</h2>
        <p>Seluruh alur tutorial telah diuji dari awal sampai akhir tanpa error. Sistem siap digunakan untuk operasional pelayanan kesehatan di lingkungan pesantren.</p>
    </div>
</body>
</html>`;

    fs.writeFileSync(path.join(__dirname, 'Dokumentasi_Testing_Tutorial_Puskestren.html'), html);
    console.log("File HTML Dokumentasi_Testing_Tutorial_Puskestren.html berhasil dibuat.");
}

async function main() {
    await buildDocx();
    await buildHtmlAndMarkdown();
    console.log("Semua dokumen selesai dibuat dengan sukses!");
}

main().catch(err => {
    console.error("Gagal membuat dokumen:", err);
    process.exit(1);
});
