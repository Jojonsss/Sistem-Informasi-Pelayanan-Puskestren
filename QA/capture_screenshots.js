const puppeteer = require('puppeteer-core');
const fs = require('fs');
const path = require('path');

const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const screenshotDir = path.join(__dirname, 'screenshots');

if (!fs.existsSync(screenshotDir)) {
    fs.mkdirSync(screenshotDir, { recursive: true });
}

const BASE_URL = 'http://127.0.0.1:8000';

async function wait(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function run() {
    console.log('Menjalankan Chrome Headless via Puppeteer...');
    const browser = await puppeteer.launch({
        executablePath: chromePath,
        headless: 'new',
        args: [
            '--no-sandbox',
            '--disable-setuid-sandbox',
            '--disable-dev-shm-usage',
            '--disable-gpu',
            '--window-size=1280,800'
        ],
        defaultViewport: {
            width: 1280,
            height: 800
        }
    });

    const page = await browser.newPage();

    try {
        console.log('1. Mengambil screenshot Halaman Login...');
        await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '01_halaman_login.png') });

        // --- ALUR PASIEN ---
        console.log('2. Mengisi form login sebagai Pasien...');
        await page.type('input[name="email"]', 'lizzie.hills@example.net');
        await page.type('input[name="password"]', 'password');
        await page.screenshot({ path: path.join(screenshotDir, '02_input_login_pasien.png') });

        console.log('3. Submit login Pasien & Screenshot Dashboard Pasien...');
        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('button[type="submit"]')
        ]);
        await page.screenshot({ path: path.join(screenshotDir, '03_dashboard_pasien.png') });

        console.log('4. Membuka Halaman Pendaftaran Kunjungan Pasien...');
        await page.goto(`${BASE_URL}/pasien/pendaftaran`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '04_pendaftaran_kunjungan_pasien.png') });

        console.log('5. Mengisi form pendaftaran kunjungan...');
        // Pilih poli dan dokter
        const poliSelect = await page.$('select[name="id_poli"]');
        if (poliSelect) {
            await page.select('select[name="id_poli"]', '1');
            await wait(500);
            await page.select('select[name="id_dokter"]', '1');
            await page.type('textarea[name="keluhan_awal"]', 'Mengalami demam sejak malam kemarin dan pusing kepala.');
            await page.screenshot({ path: path.join(screenshotDir, '05_pendaftaran_terisi_pasien.png') });
        }

        console.log('6. Membuka Halaman Antrean Pasien...');
        await page.goto(`${BASE_URL}/pasien/antrean`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '06_antrean_pasien.png') });

        console.log('7. Membuka Halaman Riwayat Kunjungan Pasien...');
        await page.goto(`${BASE_URL}/pasien/riwayat`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '07_riwayat_pasien.png') });

        // --- LOGOUT & ALUR DOKTER ---
        console.log('8. Logout Pasien...');
        await page.evaluate(() => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/logout';
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrf) {
                const input = document.createElement('input');
                input.name = '_token';
                input.value = csrf;
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();
        });
        await wait(1000);

        console.log('9. Login sebagai Dokter...');
        await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
        await page.type('input[name="email"]', 'misael.trantow@example.net');
        await page.type('input[name="password"]', 'password');
        await page.screenshot({ path: path.join(screenshotDir, '08_input_login_dokter.png') });

        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('button[type="submit"]')
        ]);
        console.log('10. Screenshot Dashboard Dokter (dengan kartu Sedang Diperiksa)...');
        await page.screenshot({ path: path.join(screenshotDir, '09_dashboard_dokter.png') });

        console.log('11. Membuka Halaman Data Pasien Dokter...');
        await page.goto(`${BASE_URL}/dokter/pasien`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '10_data_pasien_dokter.png') });

        console.log('12. Membuka Halaman Pemeriksaan Dokter...');
        await page.goto(`${BASE_URL}/dokter/pemeriksaan`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '11_pemeriksaan_dokter.png') });

        console.log('13. Membuka Halaman Diagnosis Dokter...');
        await page.goto(`${BASE_URL}/dokter/diagnosis`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '12_diagnosis_dokter.png') });

        // --- LOGOUT & ALUR ADMIN ---
        console.log('14. Logout Dokter...');
        await page.evaluate(() => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/logout';
            document.body.appendChild(form);
            form.submit();
        });
        await wait(1000);

        console.log('15. Login sebagai Admin...');
        await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle0' });
        await page.type('input[name="email"]', 'wilkinson.earnest@example.com');
        await page.type('input[name="password"]', 'password');
        await page.screenshot({ path: path.join(screenshotDir, '13_input_login_admin.png') });

        await Promise.all([
            page.waitForNavigation({ waitUntil: 'networkidle0' }),
            page.click('button[type="submit"]')
        ]);
        console.log('16. Screenshot Dashboard Admin...');
        await page.screenshot({ path: path.join(screenshotDir, '14_dashboard_admin.png') });

        console.log('17. Membuka Halaman Manajemen User Admin...');
        await page.goto(`${BASE_URL}/admin/users`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '15_manajemen_users_admin.png') });

        console.log('18. Membuka Form Tambah User Admin...');
        await page.goto(`${BASE_URL}/admin/users/create`, { waitUntil: 'networkidle0' });
        await page.screenshot({ path: path.join(screenshotDir, '16_form_tambah_user_admin.png') });

        console.log('Seluruh tangkapan layar berhasil disimpan ke:', screenshotDir);
    } catch (err) {
        console.error('Error saat capture screenshots:', err);
    } finally {
        await browser.close();
    }
}

run();
