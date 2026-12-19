<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Warga &amp; KK - RT 009 / RW 006</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0 0 4px 0; font-size: 15px; }
        .header p { margin: 0; font-size: 11px; color: #555; }
        .meta { margin-bottom: 10px; font-size: 10px; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #999; padding: 6px 7px; text-align: left; vertical-align: top; }
        th { background-color: #f0f0f0; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 18px; font-size: 10px; color: #555; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA KEPALA KELUARGA &amp; WARGA</h2>
        <p>RT 009 / RW 006 Perum Puri Delta Kiara, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
        @if(!empty($filterSearch))
            &nbsp;|&nbsp; <strong>Pencarian:</strong> "{{ $filterSearch }}"
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Kepala Keluarga</th>
                <th style="width: 100px;">Blok Rumah</th>
                <th style="width: 130px;">NIK</th>
                <th style="width: 130px;">No. KK</th>
                <th style="width: 95px;">No. HP</th>
                <th class="text-center" style="width: 55px;">Anggota</th>
                <th class="text-center" style="width: 65px;">Pengaduan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($warga as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $item->name }}</strong><br>
                        <span style="color: #555;">{{ $item->email }}</span>
                    </td>
                    <td>{{ $item->blok_rumah ?? '-' }}</td>
                    <td>{{ $item->nik ?? '-' }}</td>
                    <td>{{ $item->no_kk ?? '-' }}</td>
                    <td>{{ $item->no_hp ?? '-' }}</td>
                    <td class="text-center">{{ $item->anggota_keluarga_count }}</td>
                    <td class="text-center">{{ $item->pengaduan_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data warga terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Kepala Keluarga: {{ $warga->count() }} KK
    </div>
</body>
</html>
