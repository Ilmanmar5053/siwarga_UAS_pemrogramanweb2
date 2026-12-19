<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Anggota Keluarga - RT 009 / RW 006</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0 0 4px 0; font-size: 15px; }
        .header p { margin: 0; font-size: 11px; color: #555; }
        .meta { margin-bottom: 10px; font-size: 10px; color: #444; line-height: 1.5; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #999; padding: 6px 7px; text-align: left; vertical-align: top; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 18px; font-size: 10px; color: #555; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA ANGGOTA KELUARGA</h2>
        <p>RT 009 / RW 006 Perum Puri Delta Kiara, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten</p>
    </div>

    <div class="meta">
        <strong>Kepala Keluarga:</strong> {{ $user->name }}<br>
        <strong>No. KK:</strong> {{ $user->no_kk ?? '-' }} &nbsp;|&nbsp;
        <strong>Blok Rumah:</strong> {{ $user->blok_rumah ?? '-' }} &nbsp;|&nbsp;
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 120px;">NIK</th>
                <th>Nama Lengkap</th>
                <th style="width: 85px;">Hubungan</th>
                <th style="width: 75px;">Jenis Kelamin</th>
                <th style="width: 80px;">Tgl. Lahir</th>
                <th>Pekerjaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggota as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nik }}</td>
                    <td>{{ $item->nama_lengkap }}</td>
                    <td>{{ $item->hubungan_keluarga }}</td>
                    <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ $item->tanggal_lahir->format('d/m/Y') }}</td>
                    <td>{{ $item->pekerjaan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data anggota keluarga.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Anggota Keluarga: {{ $anggota->count() }} orang
    </div>
</body>
</html>
