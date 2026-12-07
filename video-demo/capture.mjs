import { chromium } from 'playwright';
import fs from 'node:fs';
import path from 'node:path';

const BASE_URL = 'http://127.0.0.1:8085';
const OUT_DIR = path.resolve('public/captures');
fs.mkdirSync(OUT_DIR, { recursive: true });

async function run() {
  const browser = await chromium.launch({ headless: true });
  const context = await browser.newContext({
    viewport: { width: 1440, height: 900 },
    deviceScaleFactor: 2,
  });
  const page = await context.newPage();

  // 1. Landing Page
  await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '01-landing.png'), fullPage: false });

  // 2. Register Page (filled preview)
  await page.goto(`${BASE_URL}/register`, { waitUntil: 'networkidle' });
  await page.fill('input[name="name"]', 'Dedi Kurniawan');
  await page.fill('input[name="nik"]', '3673041205890005');
  await page.fill('input[name="no_kk"]', '3673041205180012');
  await page.fill('input[name="blok_rumah"]', 'Blok C3 No. 07');
  await page.fill('input[name="no_hp"]', '081299887766');
  await page.fill('input[name="email"]', 'dedi@warga.test');
  await page.screenshot({ path: path.join(OUT_DIR, '02-register.png'), fullPage: true });

  // 3. Login Page (Warga)
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
  await page.fill('input[name="email"]', 'budi@laravel.com');
  await page.fill('input[name="password"]', 'password');
  await page.screenshot({ path: path.join(OUT_DIR, '03-login.png'), fullPage: false });

  // Submit login as Warga
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle' }),
    page.click('button[type="submit"]'),
  ]);

  // 4. Dashboard Warga
  await page.screenshot({ path: path.join(OUT_DIR, '04-warga-dashboard.png'), fullPage: true });

  // 5. Anggota Keluarga Index
  await page.goto(`${BASE_URL}/anggota-keluarga`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '05-warga-keluarga-list.png'), fullPage: false });

  // 6. Anggota Keluarga Create (filled preview)
  await page.goto(`${BASE_URL}/anggota-keluarga/create`, { waitUntil: 'networkidle' });
  await page.fill('input[name="nik"]', '3673041807210004');
  await page.fill('input[name="nama_lengkap"]', 'Nadia Putri');
  await page.selectOption('select[name="hubungan_keluarga"]', 'Anak');
  await page.selectOption('select[name="jenis_kelamin"]', 'P');
  await page.fill('input[name="tanggal_lahir"]', '2021-07-18');
  await page.fill('input[name="pekerjaan"]', 'Belum Sekolah');
  await page.screenshot({ path: path.join(OUT_DIR, '06-warga-keluarga-create.png'), fullPage: false });

  // 7. Pengaduan List (Warga)
  await page.goto(`${BASE_URL}/pengaduan`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '07-warga-pengaduan-list.png'), fullPage: false });

  // 8. Pengaduan Create (filled preview)
  await page.goto(`${BASE_URL}/pengaduan/create`, { waitUntil: 'networkidle' });
  await page.fill('input[name="judul"]', 'Jalan Paving Blok A2 Amblas');
  await page.selectOption('select[name="kategori"]', 'Infrastruktur & Jalan');
  await page.fill('input[name="lokasi_kejadian"]', 'Depan Blok A2 No. 12');
  await page.fill(
    'textarea[name="isi_laporan"]',
    'Terdapat bagian paving block yang amblas sekitar 1 meter akibat genangan air hujan, berisiko bagi pengendara motor.'
  );
  await page.screenshot({ path: path.join(OUT_DIR, '08-warga-pengaduan-create.png'), fullPage: false });

  // 9. Pengaduan Detail + Timeline (Warga)
  await page.goto(`${BASE_URL}/pengaduan/1`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '09-warga-pengaduan-detail.png'), fullPage: true });

  // Logout Warga
  await page.evaluate(() => {
    const form = document.querySelector('form[action$="/logout"]');
    if (form) form.submit();
  });
  await page.waitForLoadState('networkidle');

  // Login as Admin (Pengurus RT)
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
  await page.fill('input[name="email"]', 'admin@rt009.test');
  await page.fill('input[name="password"]', 'password');
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle' }),
    page.click('button[type="submit"]'),
  ]);

  // 10. Dashboard Admin
  await page.screenshot({ path: path.join(OUT_DIR, '10-admin-dashboard.png'), fullPage: true });

  // 11. Pengaduan Detail + Panel Tindak Lanjut Admin
  await page.goto(`${BASE_URL}/pengaduan`, { waitUntil: 'networkidle' });
  const firstPengaduanLink = page.locator('table a[href*="/pengaduan/"]').first();
  if (await firstPengaduanLink.count()) {
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle' }),
      firstPengaduanLink.click(),
    ]);
  } else {
    await page.goto(`${BASE_URL}/pengaduan/1`, { waitUntil: 'networkidle' });
  }
  await page.screenshot({ path: path.join(OUT_DIR, '11-admin-pengaduan-detail.png'), fullPage: true });

  // 12. Data Warga & KK
  await page.goto(`${BASE_URL}/warga`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '12-admin-warga-list.png'), fullPage: false });

  // 13. Detail KK Warga
  await page.goto(`${BASE_URL}/warga/2`, { waitUntil: 'networkidle' });
  await page.screenshot({ path: path.join(OUT_DIR, '13-admin-warga-detail.png'), fullPage: false });

  await browser.close();
  console.log('All 13 screenshots captured successfully in', OUT_DIR);
}

run().catch((err) => {
  console.error(err);
  process.exit(1);
});
