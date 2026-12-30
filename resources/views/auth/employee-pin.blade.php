<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-lg font-semibold text-white">Halo, {{ $employee->name }}</h2>
        @if ($hasPin)
            <p class="text-xs text-white/75 mt-1">Masukkan PIN 4–6 digit Anda untuk melanjutkan.</p>
        @else
            <p class="text-xs text-white/75 mt-1">Buat PIN 4–6 digit untuk keamanan tambahan (opsional).</p>
        @endif
    </div>

    @if (session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-400/40 text-red-100 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('employee.pin.submit') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="pin" :value="$hasPin ? 'PIN Anda' : 'Buat PIN Baru (4–6 angka)'" class="text-white" />
            <x-text-input id="pin" class="block mt-1 w-full tracking-widest font-mono"
                type="password" inputmode="numeric" maxlength="6" name="pin" required autofocus />
            <x-input-error :messages="$errors->get('pin')" class="mt-2" />
        </div>

        @if (! $hasPin)
            <div>
                <x-input-label for="pin_confirmation" value="Konfirmasi PIN" class="text-white" />
                <x-text-input id="pin_confirmation" class="block mt-1 w-full tracking-widest font-mono"
                    type="password" inputmode="numeric" maxlength="6" name="pin_confirmation" required />
            </div>
        @endif

        <div class="pt-1">
            <x-primary-button class="w-full justify-center">
                {{ $hasPin ? 'Verifikasi PIN & Masuk' : 'Simpan PIN & Masuk' }}
            </x-primary-button>
        </div>
    </form>

    @if (! $hasPin)
        <form method="POST" action="{{ route('employee.pin.submit') }}" class="mt-3">
            @csrf
            <input type="hidden" name="skip_pin" value="1">
            <button type="submit"
                class="w-full py-2 px-4 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs font-medium transition">
                Lewati &amp; Masuk Tanpa PIN
            </button>
        </form>
    @endif

    <div class="mt-5 text-center">
        <a href="{{ route('employee.login') }}" class="text-xs text-white/70 hover:text-white underline">
            Kembali ke halaman token
        </a>
    </div>
</x-guest-layout>
