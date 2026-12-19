<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Tambah Data Warga &amp; Keluarga
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Input data kepala keluarga beserta anggota keluarganya secara mandiri oleh Pengurus RT.
                </p>
            </div>
            <a href="{{ route('warga.index') }}" class="px-3 py-2 text-sm border border-gray-300 bg-white text-gray-700 rounded-md hover:bg-gray-50">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @php
                $initialAnggota = old('anggota', []);
            @endphp

            <form method="POST" action="{{ route('warga.store') }}" class="space-y-6"
                  x-data="{
                      anggota: @js(array_values($initialAnggota)),
                      addRow() {
                          this.anggota.push({
                              nik: '',
                              nama_lengkap: '',
                              hubungan_keluarga: '',
                              jenis_kelamin: '',
                              tanggal_lahir: '',
                              pekerjaan: ''
                          });
                      },
                      removeRow(index) {
                          this.anggota.splice(index, 1);
                      }
                  }">
                @csrf

                <!-- Data Kepala Keluarga -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-4">
                    <h3 class="text-base font-semibold text-gray-900 pb-2 border-b border-gray-100">
                        Data Kepala Keluarga
                    </h3>

                    <div>
                        <x-input-label for="name" value="Nama Kepala Keluarga" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required autofocus placeholder="Contoh: Budi Santoso" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="nik" value="NIK (16 Digit)" />
                            <x-text-input id="nik" name="nik" type="text" class="mt-1 block w-full" :value="old('nik')" required maxlength="16" placeholder="3673xxxxxxxxxxxx" />
                            <x-input-error :messages="$errors->get('nik')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="no_kk" value="No. Kartu Keluarga (16 Digit)" />
                            <x-text-input id="no_kk" name="no_kk" type="text" class="mt-1 block w-full" :value="old('no_kk')" required maxlength="16" placeholder="3673xxxxxxxxxxxx" />
                            <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="blok_rumah" value="Blok / Nomor Rumah" />
                            <x-text-input id="blok_rumah" name="blok_rumah" type="text" class="mt-1 block w-full" :value="old('blok_rumah')" required placeholder="Contoh: Blok A2 No. 12" />
                            <x-input-error :messages="$errors->get('blok_rumah')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="no_hp" value="No. HP / WhatsApp" />
                            <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp')" required placeholder="0812xxxxxxxx" />
                            <x-input-error :messages="$errors->get('no_hp')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="email" value="Email Akun Warga" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="password" value="Password Akun" />
                            <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <!-- Data Anggota Keluarga -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Data Anggota Keluarga</h3>
                            <p class="text-xs text-gray-500">Tambahkan anggota keluarga (istri/suami/anak/famili) jika ada.</p>
                        </div>
                        <button type="button" @click="addRow()" class="px-3 py-1.5 text-sm bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            + Tambah Anggota
                        </button>
                    </div>

                    @if($errors->has('anggota.*'))
                        <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded text-sm">
                            Periksa kembali isian anggota keluarga. Pastikan NIK 16 digit, tidak duplikat, dan seluruh kolom wajib terisi.
                        </div>
                    @endif

                    <template x-if="anggota.length === 0">
                        <p class="text-sm text-gray-500 text-center py-4">
                            Belum ada anggota keluarga ditambahkan. Klik "+ Tambah Anggota" untuk menambahkan.
                        </p>
                    </template>

                    <div class="space-y-4">
                        <template x-for="(item, index) in anggota" :key="index">
                            <div class="border border-gray-200 rounded-md p-4 bg-gray-50 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-800" x-text="'Anggota #' + (index + 1)"></span>
                                    <button type="button" @click="removeRow(index)" class="text-xs text-red-600 hover:underline font-medium">
                                        Hapus Baris
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">NIK (16 Digit)</label>
                                        <input type="text" :name="'anggota[' + index + '][nik]'" x-model="item.nik" maxlength="16" required placeholder="3673xxxxxxxxxxxx" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                                    </div>
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">Nama Lengkap</label>
                                        <input type="text" :name="'anggota[' + index + '][nama_lengkap]'" x-model="item.nama_lengkap" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">Hubungan</label>
                                        <select :name="'anggota[' + index + '][hubungan_keluarga]'" x-model="item.hubungan_keluarga" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                            <option value="">-- Pilih --</option>
                                            @foreach($hubunganOptions as $opt)
                                                <option value="{{ $opt }}">{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">Jenis Kelamin</label>
                                        <select :name="'anggota[' + index + '][jenis_kelamin]'" x-model="item.jenis_kelamin" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                            <option value="">-- Pilih --</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">Tanggal Lahir</label>
                                        <input type="date" :name="'anggota[' + index + '][tanggal_lahir]'" x-model="item.tanggal_lahir" required class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                                    </div>
                                    <div>
                                        <label class="block font-medium text-sm text-gray-700">Pekerjaan (Opsional)</label>
                                        <input type="text" :name="'anggota[' + index + '][pekerjaan]'" x-model="item.pekerjaan" placeholder="IRT / Pelajar" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('warga.index') }}" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 bg-white rounded-md hover:bg-gray-50">
                        Batal
                    </a>
                    <x-primary-button>
                        Simpan Data Warga
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
