<?php

namespace Database\Seeders;

use App\Models\AnggotaKeluarga;
use App\Models\Pengaduan;
use App\Models\PengaduanTimeline;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Hendra Gunawan (Ketua RT 009)',
            'email' => 'admin@rt009.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'nik' => '3673041005780001',
            'no_kk' => '3673041005080001',
            'blok_rumah' => 'Blok A1 No. 01',
            'no_hp' => '081234567890',
        ]);

        $warga1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@warga.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_WARGA,
            'nik' => '3673041508850002',
            'no_kk' => '3673041508120004',
            'blok_rumah' => 'Blok A2 No. 12',
            'no_hp' => '081398765432',
        ]);

        $warga2 = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'andi@warga.test',
            'password' => Hash::make('password'),
            'role' => User::ROLE_WARGA,
            'nik' => '3673042203900003',
            'no_kk' => '3673042203180007',
            'blok_rumah' => 'Blok B1 No. 05',
            'no_hp' => '085211223344',
        ]);

        AnggotaKeluarga::create([
            'user_id' => $warga1->id,
            'nik' => '3673045204880001',
            'nama_lengkap' => 'Siti Aminah',
            'hubungan_keluarga' => 'Istri',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1988-04-12',
            'pekerjaan' => 'Ibu Rumah Tangga',
        ]);

        AnggotaKeluarga::create([
            'user_id' => $warga1->id,
            'nik' => '3673041011140002',
            'nama_lengkap' => 'Rizky Pratama',
            'hubungan_keluarga' => 'Anak',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2014-11-10',
            'pekerjaan' => 'Pelajar',
        ]);

        AnggotaKeluarga::create([
            'user_id' => $warga2->id,
            'nik' => '3673046509920003',
            'nama_lengkap' => 'Dewi Lestari',
            'hubungan_keluarga' => 'Istri',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1992-09-25',
            'pekerjaan' => 'Karyawan Swasta',
        ]);

        // Pengaduan 1: Selesai
        $adu1 = Pengaduan::create([
            'user_id' => $warga1->id,
            'kode_tiket' => 'ADU-' . now()->format('Ym') . '-001',
            'judul' => 'Lampu PJU Mati di Pertigaan Blok A2',
            'kategori' => 'Penerangan Jalan',
            'lokasi_kejadian' => 'Pertigaan Blok A2 RT 009',
            'isi_laporan' => 'Lampu penerangan jalan umum di pertigaan Blok A2 sudah mati selama 3 malam sehingga kondisi jalan gelap saat malam hari.',
            'status' => Pengaduan::STATUS_SELESAI,
            'created_at' => now()->subDays(5),
            'updated_at' => now()->subDays(2),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu1->id,
            'user_id' => $warga1->id,
            'status' => Pengaduan::STATUS_DIAJUKAN,
            'catatan' => 'Laporan pengaduan dikirim oleh warga.',
            'created_at' => now()->subDays(5),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu1->id,
            'user_id' => $admin->id,
            'status' => Pengaduan::STATUS_DIPROSES,
            'catatan' => 'Laporan diterima pengurus RT 009. Teknisi lingkungan dijadwalkan mengecek fitting & bohlam besok pagi.',
            'created_at' => now()->subDays(4),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu1->id,
            'user_id' => $admin->id,
            'status' => Pengaduan::STATUS_SELESAI,
            'catatan' => 'Bohlam LED PJU 40W telah diganti dan lampu sudah menyala normal kembali.',
            'created_at' => now()->subDays(2),
        ]);

        // Pengaduan 2: Diproses
        $adu2 = Pengaduan::create([
            'user_id' => $warga1->id,
            'kode_tiket' => 'ADU-' . now()->format('Ym') . '-002',
            'judul' => 'Saluran Got Tersumbat Saat Hujan Deras',
            'kategori' => 'Saluran Air & Drainase',
            'lokasi_kejadian' => 'Depan Blok A2 No. 10 - 14',
            'isi_laporan' => 'Air meluap ke jalan ketika hujan deras karena banyak endapan lumpur dan sampah daun di saluran drainase.',
            'status' => Pengaduan::STATUS_DIPROSES,
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDay(),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu2->id,
            'user_id' => $warga1->id,
            'status' => Pengaduan::STATUS_DIAJUKAN,
            'catatan' => 'Laporan pengaduan dikirim oleh warga.',
            'created_at' => now()->subDays(2),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu2->id,
            'user_id' => $admin->id,
            'status' => Pengaduan::STATUS_DIPROSES,
            'catatan' => 'Sudah dicek ke lokasi. Akan diagendakan kerja bakti pengerukan got RT 009 pada hari Minggu pagi.',
            'created_at' => now()->subDay(),
        ]);

        // Pengaduan 3: Diajukan
        $adu3 = Pengaduan::create([
            'user_id' => $warga2->id,
            'kode_tiket' => 'ADU-' . now()->format('Ym') . '-003',
            'judul' => 'Pengangkutan Sampah Blok B1 Terlambat',
            'kategori' => 'Kebersihan & Sampah',
            'lokasi_kejadian' => 'Area Blok B1 RT 009',
            'isi_laporan' => 'Gerobak sampah belum mengambil sampah rumah tangga di area Blok B1 sejak 2 hari terakhir.',
            'status' => Pengaduan::STATUS_DIAJUKAN,
            'created_at' => now()->subHours(6),
            'updated_at' => now()->subHours(6),
        ]);

        PengaduanTimeline::create([
            'pengaduan_id' => $adu3->id,
            'user_id' => $warga2->id,
            'status' => Pengaduan::STATUS_DIAJUKAN,
            'catatan' => 'Laporan pengaduan dikirim oleh warga.',
            'created_at' => now()->subHours(6),
        ]);
    }
}
