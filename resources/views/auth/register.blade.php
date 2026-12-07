<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-lg font-bold text-gray-900">Registrasi Kepala Keluarga</h2>
        <p class="text-xs text-gray-500">RT 009 / RW 006 Perum Puri Delta Kiara, Kota Serang</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <x-input-label for="name" value="Nama Kepala Keluarga" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Contoh: Budi Santoso" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- NIK & No KK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
            <div>
                <x-input-label for="nik" value="NIK (16 Digit)" />
                <x-text-input id="nik" class="block mt-1 w-full" type="text" name="nik" :value="old('nik')" required maxlength="16" placeholder="3673xxxxxxxxxxxx" />
                <x-input-error :messages="$errors->get('nik')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="no_kk" value="No. Kartu Keluarga (16 Digit)" />
                <x-text-input id="no_kk" class="block mt-1 w-full" type="text" name="no_kk" :value="old('no_kk')" required maxlength="16" placeholder="3673xxxxxxxxxxxx" />
                <x-input-error :messages="$errors->get('no_kk')" class="mt-1" />
            </div>
        </div>

        <!-- Blok Rumah & No HP -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-4">
            <div>
                <x-input-label for="blok_rumah" value="Blok / Nomor Rumah" />
                <x-text-input id="blok_rumah" class="block mt-1 w-full" type="text" name="blok_rumah" :value="old('blok_rumah')" required placeholder="Contoh: Blok A2 No. 12" />
                <x-input-error :messages="$errors->get('blok_rumah')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="no_hp" value="No. HP / WhatsApp" />
                <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" :value="old('no_hp')" required placeholder="0812xxxxxxxx" />
                <x-input-error :messages="$errors->get('no_hp')" class="mt-1" />
            </div>
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="flex items-center justify-between mt-5">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                Sudah punya akun? Masuk
            </a>

            <x-primary-button>
                Daftar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
