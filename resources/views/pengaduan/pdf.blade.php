<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan Warga - RT 009 / RW 006</title>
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
        <h2>LAPORAN DATA PENGADUAN WARGA</h2>
        <p>RT 009 / RW 006 Perum Puri Delta Kiara, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten</p>
    </div>

    <div class="meta">
        <strong>Dicetak oleh:</strong> {{ $user->name }} ({{ $user->isAdmin() ? 'Pengurus RT' : 'Warga' }})
        &nbsp;|&nbsp;
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} WIB
        @if(!empty($filterStatus))
            &nbsp;|&nbsp; <strong>Filter Status:</strong> {{ \App\Models\Pengaduan::STATUS_LABELS[$filterStatus] ?? $filterStatus }}
        @endif
        @if(!empty($filterSearch))
            &nbsp;|&nbsp; <strong>Pencarian:</strong> "{{ $filterSearch }}"
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th style="width: 105px;">Kode Tiket</th>
                <th>Judul &amp; Lokasi</th>
                <th style="width: 110px;">Kategori</th>
                @if($user->isAdmin())
                    <th style="width: 120px;">Pelapor</th>
                @endif
                <th style="width: 85px;">Status</th>
                <th style="width: 90px;">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengaduan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->kode_tiket }}</td>
                    <td>
                        <strong>{{ $item->judul }}</strong><br>
                        <span style="color: #555;">Lokasi: {{ $item->lokasi_kejadian }}</span>
                    </td>
                    <td>{{ $item->kategori }}</td>
                    @if($user->isAdmin())
                        <td>
                            {{ $item->pelapor->name ?? '-' }}<br>
                            <span style="color: #555;">{{ $item->pelapor->blok_rumah ?? '' }}</span>
                        </td>
                    @endif
                    <td>{{ $item->statusLabel() }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $user->isAdmin() ? 7 : 6 }}" class="text-center">Tidak ada data pengaduan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Data: {{ $pengaduan->count() }} pengaduan
    </div>
</body>
</html>
