<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Dashboard {{ $user->isAdmin() ? 'Pengurus RT 009' : 'Warga RT 009' }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Perum Puri Delta Kiara RT 009 / RW 006, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten
                </p>
            </div>
            @if($user->isWarga())
                <div class="flex gap-2">
                    <a href="{{ route('pengaduan.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        + Buat Pengaduan
                    </a>
                    <a href="{{ route('anggota-keluarga.create') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                        + Tambah Anggota Keluarga
                    </a>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Ringkasan Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-200 rounded p-4">
                    <p class="text-xs text-gray-500">Total Pengaduan</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_pengaduan'] }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded p-4">
                    <p class="text-xs text-gray-500">Menunggu (Diajukan)</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['diajukan'] }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded p-4">
                    <p class="text-xs text-gray-500">Sedang Diproses</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['diproses'] }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded p-4">
                    <p class="text-xs text-gray-500">Selesai</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['selesai'] }}</p>
                </div>
            </div>

            @if($user->isAdmin())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-medium">Kepala Keluarga Terdaftar</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $stats['total_kk'] }} KK</p>
                        </div>
                        <a href="{{ route('warga.index') }}" class="text-sm text-blue-600 hover:underline">Lihat Data &rarr;</a>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-medium">Total Anggota Keluarga</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $stats['total_anggota'] }} Jiwa</p>
                        </div>
                        <a href="{{ route('pengaduan.index') }}" class="text-sm text-blue-600 hover:underline">Kelola Pengaduan &rarr;</a>
                    </div>
                </div>
            @else
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div class="text-sm text-gray-700">
                        <span class="font-semibold">Kepala Keluarga:</span> {{ $user->name }}
                        @if($user->blok_rumah)
                            &bull; <span class="font-semibold">Alamat:</span> {{ $user->blok_rumah }}
                        @endif
                        &bull; <span class="font-semibold">Anggota Keluarga:</span> {{ $stats['total_anggota'] }} orang
                    </div>
                    <a href="{{ route('anggota-keluarga.index') }}" class="text-sm text-blue-600 hover:underline font-medium">
                        Kelola Anggota Keluarga &rarr;
                    </a>
                </div>
            @endif

            <!-- Dashboard Timeline Pengaduan -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Timeline Progres Pengaduan Terbaru</h3>
                        <p class="text-xs text-gray-500">Pantau tahapan penanganan laporan secara berurutan.</p>
                    </div>
                    <a href="{{ route('pengaduan.index') }}" class="text-sm text-blue-600 hover:underline font-medium">
                        Semua Pengaduan &rarr;
                    </a>
                </div>

                <div class="p-6 space-y-6">
                    @forelse($pengaduanTerbaru as $item)
                        <div class="border border-gray-200 rounded-lg p-4" @if($user->isAdmin()) x-data="{ open: false }" @endif>
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2{{ $user->isAdmin() ? '' : ' pb-3 border-b border-gray-100' }}" @if($user->isAdmin()) :class="{ 'pb-3 border-b border-gray-100': open }" @endif>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap text-xs">
                                        <span class="font-semibold text-gray-600">{{ $item->kode_tiket }}</span>
                                        <span class="px-2 py-0.5 rounded font-medium {{ $item->statusBadgeClass() }}">
                                            {{ $item->statusLabel() }}
                                        </span>
                                        <span class="text-gray-500">- {{ $item->kategori }}</span>
                                    </div>
                                    <h4 class="font-semibold text-gray-900 mt-1">
                                        <a href="{{ route('pengaduan.show', $item) }}" class="hover:text-blue-600">
                                            {{ $item->judul }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-gray-500">
                                        Lokasi: {{ $item->lokasi_kejadian }}
                                        @if($user->isAdmin() && $item->pelapor)
                                            &bull; Pelapor: {{ $item->pelapor->name }} ({{ $item->pelapor->blok_rumah ?? '-' }})
                                        @endif
                                    </p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <a href="{{ route('pengaduan.show', $item) }}" class="text-xs font-medium text-blue-600 hover:underline">
                                        Detail Lengkap &rarr;
                                    </a>
                                    @if($user->isAdmin())
                                        <button type="button" @click="open = !open" class="inline-flex items-center gap-1 px-2 py-1 text-xs text-gray-600 border border-gray-300 rounded hover:bg-gray-50" :aria-expanded="open.toString()">
                                            <span x-text="open ? 'Tutup' : 'Timeline ({{ $item->timelines->count() }})'"></span>
                                            <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- Timeline Steps -->
                            <div class="mt-3 space-y-2 border-l-2 border-gray-300 pl-3" @if($user->isAdmin()) x-show="open" @endif>
                                @foreach($item->timelines as $log)
                                    <div>
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                            <span class="text-xs font-semibold text-gray-800">
                                                {{ $log->statusLabel() }}
                                                <span class="font-normal text-gray-500">({{ $log->aktor->name ?? 'Sistem' }})</span>
                                            </span>
                                            <time class="text-xs text-gray-400">
                                                {{ $log->created_at->format('d M Y, H:i') }}
                                            </time>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-0.5">{{ $log->catatan }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 text-sm">
                            Belum ada data pengaduan.
                            @if($user->isWarga())
                                <a href="{{ route('pengaduan.create') }}" class="text-blue-600 hover:underline">Buat pengaduan pertama Anda</a>.
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
