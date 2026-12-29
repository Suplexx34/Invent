<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-gray-900">Daftarkan Toko Anda</h1>
        <p class="mt-1 text-sm text-gray-600">
            Anda akan terdaftar sebagai <strong>CEO / Manajer</strong> dengan akses penuh untuk mengelola stok, peran, dan token karyawan.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" x-data="{ businessType: '{{ old('business_type', 'Warung Kelontong') }}' }">
        @csrf

        <!-- Nama Toko -->
        <div>
            <x-input-label for="tenant_name" value="Nama Toko / Warung" />
            <x-text-input id="tenant_name" class="block mt-1 w-full" type="text" name="tenant_name"
                :value="old('tenant_name')" required autofocus placeholder="Contoh: Warung Berkah Jaya" />
            <x-input-error :messages="$errors->get('tenant_name')" class="mt-2" />
        </div>

        <!-- Jenis Toko -->
        <div class="mt-4">
            <x-input-label for="business_type" value="Jenis Toko" />
            <select id="business_type" name="business_type" x-model="businessType" required
                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                @foreach ($businessTypes as $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                @endforeach
                <option value="Lainnya">Lainnya (Tulis Manual)</option>
            </select>
            <p class="mt-1 text-xs text-gray-500">
                Kategori dan satuan barang awal akan disiapkan otomatis sesuai jenis toko.
            </p>
            <x-input-error :messages="$errors->get('business_type')" class="mt-2" />
        </div>

        <!-- Jenis Toko Manual -->
        <div class="mt-3" x-show="businessType === 'Lainnya'" x-cloak>
            <x-input-label for="custom_business_type" value="Sebutkan Jenis Toko Anda" />
            <x-text-input id="custom_business_type" class="block mt-1 w-full" type="text" name="custom_business_type"
                :value="old('custom_business_type')" placeholder="Contoh: Toko Elektronik / Pet Shop" />
            <x-input-error :messages="$errors->get('custom_business_type')" class="mt-2" />
        </div>

        <hr class="my-5 border-gray-200">

        <!-- Nama Pemilik -->
        <div>
            <x-input-label for="name" value="Nama Lengkap Pemilik (CEO / Manajer)" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                :value="old('name')" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
               href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <x-primary-button class="ms-4">
                Daftar & Buat Toko
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>