<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Data Kepala Keluarga RT 009 / RW 006
            </h2>
            <p class="text-xs text-gray-500 mt-0.5">
                Perum Puri Delta Kiara, Kel. Kiara, Kec. Walantaka, Kota Serang, Banten
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <form method="GET" action="{{ route('warga.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, blok rumah, NIK, atau No. KK..." class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('warga.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-md hover:bg-gray-50 text-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nama Kepala Keluarga</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Blok Rumah</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">NIK / No. KK</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">No. HP</th>
                                <th class="px-4 py-3 text-center font-medium text-gray-600">Anggota</th>
                                <th class="px-4 py-3 text-center font-medium text-gray-600">Pengaduan</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($warga as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">
                                        {{ $item->name }}
                                        <span class="block text-xs text-gray-500">{{ $item->email }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->blok_rumah ?? '-' }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-700">
                                        NIK: {{ $item->nik ?? '-' }}<br>
                                        KK: {{ $item->no_kk ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->no_hp ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $item->anggota_keluarga_count }}</td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $item->pengaduan_count }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('warga.show', $item) }}" class="text-blue-600 hover:underline font-medium">
                                            Detail KK &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada warga terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($warga->hasPages())
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $warga->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
