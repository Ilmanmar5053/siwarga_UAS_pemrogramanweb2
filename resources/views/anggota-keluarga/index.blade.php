<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Data Anggota Keluarga
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Kepala Keluarga: {{ Auth::user()->name }} (No. KK: {{ Auth::user()->no_kk ?? '-' }} | {{ Auth::user()->blok_rumah ?? '-' }})
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('anggota-keluarga.export-pdf') }}" target="_blank" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                    Export PDF
                </a>
                <a href="{{ route('anggota-keluarga.create') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                    + Tambah Anggota
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">No</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">NIK</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nama Lengkap</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Hubungan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">L/P</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal Lahir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Pekerjaan</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($anggota as $index => $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $item->nik }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama_lengkap }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->hubungan_keluarga }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->tanggal_lahir->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $item->pekerjaan ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('anggota-keluarga.edit', $item) }}" class="text-blue-600 hover:underline font-medium">Edit</a>
                                        <form action="{{ route('anggota-keluarga.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus anggota keluarga ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                        Belum ada data anggota keluarga yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
