<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIWARGA | Sistem Pengaduan Warga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold text-gray-900">SIWARGA RT 009 / RW 006</h1>
                <p class="text-xs text-gray-500">Perum Puri Delta Kiara, Kel. Kiara, Kec. Walantaka, Kota Serang</p>
            </div>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:underline">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-5xl mx-auto px-4 sm:px-6 py-10 w-full">
        <div class="bg-white border border-gray-200 rounded p-6 sm:p-8">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900 mb-3">
                Sistem Informasi Pengaduan &amp; Data Warga RT 009 / RW 006
            </h2>
            <p class="text-sm text-gray-600 mb-6 leading-relaxed">
                Aplikasi layanan warga <strong>Perum Puri Delta Kiara, RT 009 / RW 006, Kelurahan Kiara, Kecamatan Walantaka, Kota Serang, Banten</strong> untuk pencatatan data kepala keluarga, anggota keluarga, dan penyampaian pengaduan lingkungan.
            </p>

            <div class="border-t border-gray-200 pt-5 mt-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Fitur Utama Aplikasi:</h3>
                <ul class="list-disc list-inside text-sm text-gray-600 space-y-1.5">
                    <li>Registrasi akun Kepala Keluarga menggunakan NIK, No. KK, dan Blok Rumah.</li>
                    <li>Pengelolaan data anggota keluarga (tambah, ubah, dan hapus data).</li>
                    <li>Pembuatan laporan pengaduan warga beserta foto bukti dan riwayat tindak lanjut pengurus RT.</li>
                </ul>
            </div>

            <div class="flex flex-wrap items-center gap-3 mt-6 pt-5 border-t border-gray-200">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2 text-sm font-medium bg-gray-800 text-white rounded hover:bg-gray-700">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-medium bg-gray-800 text-white rounded hover:bg-gray-700">
                        Masuk ke Akun
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50">
                        Daftar Warga Baru
                    </a>
                @endauth
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        &copy; {{ date('Y') }} Pengurus RT 009 / RW 006 Perum Puri Delta Kiara, Kota Serang, Banten.
    </footer>
</body>
</html>
