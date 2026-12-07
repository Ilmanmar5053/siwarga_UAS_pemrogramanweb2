<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Pengaduan Baru
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="judul" value="Judul Pengaduan" />
                        <x-text-input id="judul" name="judul" type="text" class="mt-1 block w-full" :value="old('judul')" required placeholder="Contoh: Lampu Jalan Blok A2 Mati" />
                        <x-input-error :messages="$errors->get('judul')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="kategori" value="Kategori Pengaduan" />
                            <select id="kategori" name="kategori" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoriOptions as $opt)
                                    <option value="{{ $opt }}" @selected(old('kategori') === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('kategori')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="lokasi_kejadian" value="Lokasi Kejadian" />
                            <x-text-input id="lokasi_kejadian" name="lokasi_kejadian" type="text" class="mt-1 block w-full" :value="old('lokasi_kejadian')" required placeholder="Contoh: Depan Blok A2 No. 12" />
                            <x-input-error :messages="$errors->get('lokasi_kejadian')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="isi_laporan" value="Isi Laporan / Keluhan" />
                        <textarea id="isi_laporan" name="isi_laporan" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Jelaskan kronologi atau kondisi permasalahan secara singkat dan jelas...">{{ old('isi_laporan') }}</textarea>
                        <x-input-error :messages="$errors->get('isi_laporan')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="foto_bukti" value="Foto Bukti (Opsional, Maks 2MB)" />
                        <input id="foto_bukti" name="foto_bukti" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200" />
                        <x-input-error :messages="$errors->get('foto_bukti')" class="mt-1" />
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('pengaduan.index') }}" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                            Batal
                        </a>
                        <x-primary-button>
                            Kirim Pengaduan
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
