<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Anggota Keluarga
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <form method="POST" action="{{ route('anggota-keluarga.update', $anggotaKeluarga) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nik" value="NIK (16 Digit)" />
                        <x-text-input id="nik" name="nik" type="text" class="mt-1 block w-full" :value="old('nik', $anggotaKeluarga->nik)" required maxlength="16" />
                        <x-input-error :messages="$errors->get('nik')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="nama_lengkap" value="Nama Lengkap" />
                        <x-text-input id="nama_lengkap" name="nama_lengkap" type="text" class="mt-1 block w-full" :value="old('nama_lengkap', $anggotaKeluarga->nama_lengkap)" required />
                        <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="hubungan_keluarga" value="Hubungan Keluarga" />
                            <select id="hubungan_keluarga" name="hubungan_keluarga" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                @foreach($hubunganOptions as $opt)
                                    <option value="{{ $opt }}" @selected(old('hubungan_keluarga', $anggotaKeluarga->hubungan_keluarga) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('hubungan_keluarga')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
                            <select id="jenis_kelamin" name="jenis_kelamin" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="L" @selected(old('jenis_kelamin', $anggotaKeluarga->jenis_kelamin) === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin', $anggotaKeluarga->jenis_kelamin) === 'P')>Perempuan</option>
                            </select>
                            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="tanggal_lahir" value="Tanggal Lahir" />
                            <x-text-input id="tanggal_lahir" name="tanggal_lahir" type="date" class="mt-1 block w-full" :value="old('tanggal_lahir', $anggotaKeluarga->tanggal_lahir->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="pekerjaan" value="Pekerjaan (Opsional)" />
                            <x-text-input id="pekerjaan" name="pekerjaan" type="text" class="mt-1 block w-full" :value="old('pekerjaan', $anggotaKeluarga->pekerjaan)" />
                            <x-input-error :messages="$errors->get('pekerjaan')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('anggota-keluarga.index') }}" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50">
                            Batal
                        </a>
                        <x-primary-button>
                            Perbarui Data
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
