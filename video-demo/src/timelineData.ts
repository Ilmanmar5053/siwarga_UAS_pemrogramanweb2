export interface CaptionCue {
  startSec: number;
  endSec: number;
  text: string;
}

export interface SceneSlide {
  id: string;
  startSec: number;
  endSec: number;
  badge: string;
  title: string;
  subtitle: string;
  type: 'intro' | 'outro' | 'screenshot';
  image?: string;
  imageSecondary?: string;
  splitAtSec?: number;
  focusZoom?: number;
  focusOrigin?: string;
}

export const FPS = 60;
export const TOTAL_DURATION_SEC = 330; // 5 menit 30 detik (maksimal 6 menit)
export const TOTAL_FRAMES = TOTAL_DURATION_SEC * FPS;

export const SCENES: SceneSlide[] = [
  {
    id: 'intro',
    startSec: 0,
    endSec: 25,
    badge: 'UAS PEMROGRAMAN WEB 2',
    title: 'Sistem Pengaduan Warga (SIWARGA) RT 009 / RW 006',
    subtitle: 'Aplikasi Web Multi-User (Admin Pengurus RT & Warga) — Laravel + Tailwind CSS + MySQL',
    type: 'intro',
  },
  {
    id: 'landing',
    startSec: 25,
    endSec: 55,
    badge: '01 • HALAMAN AWAL',
    title: 'Landing Page & Informasi Objek Penelitian',
    subtitle: 'Perum Puri Delta Kiara, RT 009 / RW 006, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten',
    type: 'screenshot',
    image: 'captures/01-landing.png',
    focusZoom: 1.08,
    focusOrigin: '50% 65%',
  },
  {
    id: 'register',
    startSec: 55,
    endSec: 90,
    badge: '02 • REGISTRASI WARGA',
    title: 'Pendaftaran Kepala Keluarga & Validasi Input',
    subtitle: 'Validasi NIK 16 Digit, No. KK 16 Digit, Blok Rumah, No. HP, Email & Password',
    type: 'screenshot',
    image: 'captures/02-register.png',
    focusZoom: 1.12,
    focusOrigin: '50% 45%',
  },
  {
    id: 'warga-dashboard',
    startSec: 90,
    endSec: 130,
    badge: '03 • ROLE WARGA (KEPALA KELUARGA)',
    title: 'Login & Dashboard Timeline Warga',
    subtitle: 'Ringkasan status pengaduan pribadi & timeline progres penanganan secara real-time',
    type: 'screenshot',
    image: 'captures/03-login.png',
    imageSecondary: 'captures/04-warga-dashboard.png',
    splitAtSec: 102,
    focusZoom: 1.06,
    focusOrigin: '50% 60%',
  },
  {
    id: 'keluarga-crud',
    startSec: 130,
    endSec: 175,
    badge: '04 • CRUD ANGGOTA KELUARGA',
    title: 'Kelola Data Anggota Keluarga (Create, Read, Update, Delete)',
    subtitle: 'Setiap Kepala Keluarga mengelola data anggota keluarganya sendiri dengan proteksi akses',
    type: 'screenshot',
    image: 'captures/05-warga-keluarga-list.png',
    imageSecondary: 'captures/06-warga-keluarga-create.png',
    splitAtSec: 152,
    focusZoom: 1.08,
    focusOrigin: '50% 42%',
  },
  {
    id: 'pengaduan-create',
    startSec: 175,
    endSec: 215,
    badge: '05 • TRANSAKSI PENGADUAN',
    title: 'Daftar Laporan, Filter Pencarian & Buat Pengaduan Baru',
    subtitle: 'Validasi form laporan, upload foto bukti opsional & kode tiket otomatis (ADU-YYYYMM-XXX)',
    type: 'screenshot',
    image: 'captures/07-warga-pengaduan-list.png',
    imageSecondary: 'captures/08-warga-pengaduan-create.png',
    splitAtSec: 193,
    focusZoom: 1.08,
    focusOrigin: '50% 45%',
  },
  {
    id: 'pengaduan-timeline',
    startSec: 215,
    endSec: 245,
    badge: '06 • TIMELINE PENGADUAN',
    title: 'Detail Laporan & Timeline Progres Penanganan',
    subtitle: 'Warga memantau urutan status Diajukan → Diproses RT → Selesai beserta catatan pengurus',
    type: 'screenshot',
    image: 'captures/09-warga-pengaduan-detail.png',
    focusZoom: 1.1,
    focusOrigin: '35% 75%',
  },
  {
    id: 'admin-rt',
    startSec: 245,
    endSec: 280,
    badge: '07 • ROLE ADMIN (PENGURUS RT 009)',
    title: 'Dashboard Pengurus RT & Panel Tindak Lanjut',
    subtitle: 'Hak akses khusus Admin untuk memantau semua laporan dan memperbarui status timeline',
    type: 'screenshot',
    image: 'captures/10-admin-dashboard.png',
    imageSecondary: 'captures/11-admin-pengaduan-detail.png',
    splitAtSec: 260,
    focusZoom: 1.08,
    focusOrigin: '75% 45%',
  },
  {
    id: 'admin-warga',
    startSec: 280,
    endSec: 308,
    badge: '08 • DATA WARGA & KK (ADMIN)',
    title: 'Manajemen Data Kepala Keluarga & Anggota Keluarga',
    subtitle: 'Pengurus RT dapat mencari warga berdasarkan nama, blok rumah, NIK, atau Nomor KK',
    type: 'screenshot',
    image: 'captures/12-admin-warga-list.png',
    imageSecondary: 'captures/13-admin-warga-detail.png',
    splitAtSec: 294,
    focusZoom: 1.06,
    focusOrigin: '50% 45%',
  },
  {
    id: 'outro',
    startSec: 308,
    endSec: 330,
    badge: 'PENUTUP',
    title: 'Terima Kasih',
    subtitle: 'SIWARGA RT 009 / RW 006 — Perum Puri Delta Kiara, Kota Serang, Banten',
    type: 'outro',
  },
];

export const CAPTIONS: CaptionCue[] = [
  { startSec: 1, endSec: 8, text: 'Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan saya Ilman, NIM 231091750030, kelas 06SISE001.' },
  { startSec: 8, endSec: 16, text: 'Video ini adalah demo Project UAS Pemrograman Web 2 dengan dosen pengampu Bapak Leo Sandy, S.Kom., M.Kom.' },
  { startSec: 16, endSec: 24, text: 'Aplikasi SIWARGA RT 009 merupakan sistem multi-user dengan role Admin Pengurus RT dan Role Warga (Kepala Keluarga).' },
  { startSec: 25, endSec: 35, text: 'Ini adalah halaman awal aplikasi untuk Perum Puri Delta Kiara RT 009 / RW 006, Kel. Kiara, Kec. Walantaka, Kota Serang.' },
  { startSec: 35, endSec: 45, text: 'Di bagian tengah ditampilkan ringkasan alur layanan: registrasi kepala keluarga, kelola data keluarga, dan pengaduan timeline.' },
  { startSec: 45, endSec: 54, text: 'Di bagian bawah tersedia tombol Masuk dan Daftar Warga agar pengguna bisa langsung memilih aksi.' },
  { startSec: 55, endSec: 66, text: 'Pada halaman Registrasi, Kepala Keluarga mendaftarkan akun baru dengan mengisi Nama, NIK, dan Nomor KK.' },
  { startSec: 66, endSec: 78, text: 'Sistem menerapkan validasi ketat: NIK dan Nomor KK wajib tepat 16 digit angka, serta Blok Rumah dan No. HP wajib diisi.' },
  { startSec: 78, endSec: 89, text: 'Setiap warga yang mendaftar otomatis mendapatkan role Warga dan langsung diarahkan ke dashboard.' },
  { startSec: 90, endSec: 102, text: 'Sekarang kita coba masuk menggunakan akun Warga (Kepala Keluarga) melalui halaman Login Laravel Breeze.' },
  { startSec: 102, endSec: 116, text: 'Di Dashboard Warga terdapat 4 kartu statistik pengaduan pribadi serta informasi ringkas Kepala Keluarga dan jumlah anggota.' },
  { startSec: 116, endSec: 129, text: 'Di bawahnya langsung tampil Timeline Progres Pengaduan Terbaru sehingga warga mudah membaca status laporannya.' },
  { startSec: 130, endSec: 143, text: 'Masuk ke menu Data Keluarga: di sini Kepala Keluarga dapat melakukan CRUD penuh untuk data anggota keluarganya.' },
  { startSec: 143, endSec: 155, text: 'Data anggota keluarga berelasi langsung dengan user Kepala Keluarga dan dilindungi otorisasi agar tidak bisa diakses warga lain.' },
  { startSec: 155, endSec: 174, text: 'Pada form Tambah Anggota Keluarga, input NIK 16 digit, hubungan keluarga, jenis kelamin, dan tanggal lahir tervalidasi otomatis.' },
  { startSec: 175, endSec: 192, text: 'Selanjutnya pada menu Pengaduan, warga dapat mencari laporan berdasarkan kode tiket, judul, lokasi, atau memfilter status.' },
  { startSec: 192, endSec: 205, text: 'Saat membuat pengaduan baru, warga mengisi judul, kategori, lokasi kejadian, isi laporan, dan foto bukti opsional maksimal 2 MB.' },
  { startSec: 205, endSec: 214, text: 'Sistem otomatis membuat kode tiket unik seperti ADU-202612-001 dan mencatat status awal Diajukan pada timeline.' },
  { startSec: 215, endSec: 230, text: 'Di halaman Detail Pengaduan, warga bisa membaca rincian laporan beserta Timeline Progres secara kronologis dari atas ke bawah.' },
  { startSec: 230, endSec: 244, text: 'Selama status masih Diajukan, warga masih dapat mengedit atau membatalkan laporan; jika sudah diproses, laporan terkunci.' },
  { startSec: 245, endSec: 260, text: 'Sekarang kita beralih ke sisi Role Admin (Pengurus RT 009). Di Dashboard Admin tampil rekap total seluruh pengaduan dan jumlah KK.' },
  { startSec: 260, endSec: 279, text: 'Pada detail pengaduan, Admin memiliki panel Tindak Lanjut Pengurus RT untuk mengubah status dan menulis catatan ke timeline warga.' },
  { startSec: 280, endSec: 294, text: 'Selain itu, Role Admin memiliki menu Data Warga & KK untuk melihat seluruh Kepala Keluarga yang terdaftar di RT 009.' },
  { startSec: 294, endSec: 307, text: 'Pengurus RT dapat membuka detail tiap Kartu Keluarga untuk memverifikasi daftar anggota keluarga yang sudah diinput warga.' },
  { startSec: 308, endSec: 320, text: 'Demikian demo aplikasi SIWARGA RT 009 dengan arsitektur multi-user Admin & Warga, CRUD lengkap, validasi, dan timeline pengaduan.' },
  { startSec: 320, endSec: 329, text: 'Terima kasih kepada Bapak Leo Sandy, S.Kom., M.Kom. atas bimbingannya. Wassalamualaikum warahmatullahi wabarakatuh.' },
];
