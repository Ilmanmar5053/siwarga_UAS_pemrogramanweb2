<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold text-gray-600">{{ $pengaduan->kode_tiket }}</span>
                    <span class="text-xs px-2 py-0.5 rounded font-medium {{ $pengaduan->statusBadgeClass() }}">
                        {{ $pengaduan->statusLabel() }}
                    </span>
                </div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mt-1">
                    {{ $pengaduan->judul }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('pengaduan.index') }}" class="px-3 py-2 text-sm border border-gray-300 bg-white text-gray-700 rounded-md hover:bg-gray-50">
                    &larr; Kembali
                </a>
                @if(Auth::id() === $pengaduan->user_id)
                    <a href="{{ route('pengaduan.edit', $pengaduan) }}" class="px-3 py-2 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700">
                        Edit
                    </a>
                @endif
                @if(Auth::user()->isAdmin() || Auth::id() === $pengaduan->user_id)
                    <form action="{{ route('pengaduan.destroy', $pengaduan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 text-sm bg-red-600 text-white rounded-md hover:bg-red-700">
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Detail Pengaduan -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                        <h3 class="text-base font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Informasi Laporan</h3>
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div>
                                <dt class="text-gray-500">Pelapor</dt>
                                <dd class="font-medium text-gray-900">{{ $pengaduan->pelapor->name ?? '-' }} ({{ $pengaduan->pelapor->blok_rumah ?? '-' }})</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">No. HP Pelapor</dt>
                                <dd class="font-medium text-gray-900">{{ $pengaduan->pelapor->no_hp ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Kategori</dt>
                                <dd class="font-medium text-gray-900">{{ $pengaduan->kategori }}</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">Lokasi Kejadian</dt>
                                <dd class="font-medium text-gray-900">{{ $pengaduan->lokasi_kejadian }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-gray-500 mb-1">Isi Laporan</dt>
                                <dd class="text-gray-800 bg-gray-50 p-3 rounded border border-gray-200 whitespace-pre-line">{{ $pengaduan->isi_laporan }}</dd>
                            </div>
                            @if($pengaduan->foto_bukti)
                                <div class="sm:col-span-2">
                                    <dt class="text-gray-500 mb-1">Foto Bukti</dt>
                                    <dd>
                                        <img src="{{ asset('storage/' . $pengaduan->foto_bukti) }}" alt="Foto Bukti" class="max-h-72 rounded border border-gray-200">
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Timeline Penanganan -->
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                        <h3 class="text-base font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">
                            Timeline Progres Pengaduan
                        </h3>
                        <div class="border-l-2 border-gray-300 pl-4 space-y-4">
                            @foreach($pengaduan->timelines as $log)
                                <div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ $log->statusLabel() }}
                                        </span>
                                        <time class="text-xs text-gray-400">
                                            {{ $log->created_at->format('d M Y, H:i') }} WIB
                                        </time>
                                    </div>
                                    <p class="text-xs text-gray-500 mb-1">Oleh: {{ $log->aktor->name ?? 'Sistem' }}</p>
                                    <p class="text-sm text-gray-700 bg-gray-50 border border-gray-200 rounded p-3">
                                        {{ $log->catatan }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Panel Tindak Lanjut Pengurus RT -->
                <div class="space-y-6">
                    @if(Auth::user()->isAdmin())
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                            <h3 class="text-base font-semibold text-gray-900 mb-1">Tindak Lanjut Pengurus RT</h3>
                            <p class="text-xs text-gray-500 mb-4">Perbarui status dan tambahkan catatan ke timeline warga.</p>

                            <form method="POST" action="{{ route('pengaduan.update-status', $pengaduan) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <x-input-label for="status" value="Status Terbaru" />
                                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>
                                        @foreach($statusLabels as $key => $label)
                                            <option value="{{ $key }}" @selected(old('status', $pengaduan->status) === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-1" />
                                </div>

                                <div>
                                    <x-input-label for="catatan" value="Catatan Tindak Lanjut" />
                                    <textarea id="catatan" name="catatan" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required placeholder="Contoh: Sudah dicek oleh pengurus RT dan sedang dalam perbaikan...">{{ old('catatan') }}</textarea>
                                    <x-input-error :messages="$errors->get('catatan')" class="mt-1" />
                                </div>

                                <x-primary-button class="w-full justify-center">
                                    Simpan Update Timeline
                                </x-primary-button>
                            </form>
                        </div>
                    @else
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 text-sm text-blue-900">
                            <h4 class="font-semibold mb-1">Informasi Pengaduan</h4>
                            <p class="text-xs leading-relaxed text-blue-800">
                                Pengaduan Anda akan ditinjau oleh Pengurus RT 009 / RW 006 Perum Puri Delta Kiara. Setiap perubahan status dan catatan penanganan akan muncul otomatis di Timeline di sebelah kiri.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
