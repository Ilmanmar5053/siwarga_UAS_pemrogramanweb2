<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Daftar Pengaduan Warga
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    RT 009 / RW 006 Perum Puri Delta Kiara
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                <a href="{{ route('pengaduan.export-pdf', request()->only(['search', 'status'])) }}" target="_blank" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                    Export PDF
                </a>
                @if(Auth::user()->isWarga())
                    <a href="{{ route('pengaduan.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        + Buat Pengaduan Baru
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filter & Pencarian -->
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <form method="GET" action="{{ route('pengaduan.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode tiket, judul, atau lokasi..." class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                    <select name="status" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('pengaduan.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-md hover:bg-gray-50 text-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Tabel Pengaduan -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">No</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Kode Tiket</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Judul &amp; Lokasi</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Kategori</th>
                                @if(Auth::user()->isAdmin())
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Pelapor</th>
                                @endif
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($pengaduan as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">{{ $pengaduan->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-700 whitespace-nowrap">{{ $item->kode_tiket }}</td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('pengaduan.show', $item) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                            {{ $item->judul }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $item->lokasi_kejadian }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $item->kategori }}</td>
                                    @if(Auth::user()->isAdmin())
                                        <td class="px-4 py-3 text-gray-700">
                                            {{ $item->pelapor->name ?? '-' }}
                                            <span class="block text-xs text-gray-500">{{ $item->pelapor->blok_rumah ?? '' }}</span>
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-2 py-0.5 text-xs font-medium rounded {{ $item->statusBadgeClass() }}">
                                            {{ $item->statusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('pengaduan.show', $item) }}" class="text-blue-600 hover:underline font-medium">
                                            Timeline
                                        </a>
                                        @if(Auth::id() === $item->user_id)
                                            <a href="{{ route('pengaduan.edit', $item) }}" class="text-gray-600 hover:underline">Edit</a>
                                        @endif
                                        @if(Auth::user()->isAdmin() || Auth::id() === $item->user_id)
                                            <form action="{{ route('pengaduan.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ Auth::user()->isAdmin() ? 8 : 7 }}" class="px-4 py-8 text-center text-gray-500">
                                        Tidak ada data pengaduan yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($pengaduan->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $pengaduan->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
