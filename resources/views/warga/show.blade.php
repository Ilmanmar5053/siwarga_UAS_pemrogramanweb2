<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Keluarga: {{ $user->name }}
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    {{ $user->blok_rumah ?? '-' }} &bull; No. KK: {{ $user->no_kk ?? '-' }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('warga.index') }}" class="px-3 py-2 text-sm border border-gray-300 bg-white text-gray-700 rounded-md hover:bg-gray-50">
                    &larr; Kembali
                </a>
                <a href="{{ route('warga.edit', $user) }}" class="px-3 py-2 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700">
                    Edit
                </a>
                <form action="{{ route('warga.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data warga ini beserta anggota keluarga dan pengaduannya?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-2 text-sm bg-red-600 text-white rounded-md hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-3">Data Kepala Keluarga</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Nama</dt>
                        <dd class="font-medium text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">NIK</dt>
                        <dd class="font-mono text-gray-900">{{ $user->nik ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">No. KK</dt>
                        <dd class="font-mono text-gray-900">{{ $user->no_kk ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Blok Rumah</dt>
                        <dd class="font-medium text-gray-900">{{ $user->blok_rumah ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">No. HP / WA</dt>
                        <dd class="font-medium text-gray-900">{{ $user->no_hp ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $user->email }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-base font-semibold text-gray-900">Daftar Anggota Keluarga ({{ $user->anggotaKeluarga->count() }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">NIK</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nama Lengkap</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Hubungan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">L/P</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Tanggal Lahir</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Pekerjaan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($user->anggotaKeluarga as $anggota)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs text-gray-700">{{ $anggota->nik }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $anggota->nama_lengkap }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $anggota->hubungan_keluarga }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $anggota->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $anggota->tanggal_lahir->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $anggota->pekerjaan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data anggota keluarga.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
