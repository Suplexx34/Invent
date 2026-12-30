<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-lg font-semibold text-white">Login Karyawan</h2>
        <p class="text-xs text-white/70 mt-1">Masukkan kode token yang diberikan oleh Manager toko Anda.</p>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 rounded-lg bg-emerald-500/20 border border-emerald-400/40 text-emerald-100 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-3 rounded-lg bg-red-500/20 border border-red-400/40 text-red-100 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Peringatan Bentrok Perangkat (Single-Session) --}}
    @if (! empty($deviceConflict))
        <div x-data="{ showReasonForm: false }" class="mb-5 p-4 rounded-lg bg-amber-500/20 border border-amber-300/50 text-amber-50 text-sm space-y-3">
            <div>
                <p class="font-semibold">Token sedang aktif di perangkat lain!</p>
                <p class="text-xs text-amber-100/90 mt-1">
                    Akun <strong>{{ $deviceConflict['employee_name'] }}</strong> saat ini masih aktif di
                    <strong>{{ $deviceConflict['active_device_name'] }}</strong>.
                </p>
            </div>

            @if (! empty($deviceConflict['was_rejected_recently']))
                <div class="p-2.5 rounded bg-red-500/25 border border-red-300/40 text-xs text-red-100">
                    Permintaan pindah perangkat sebelumnya telah <strong>ditolak</strong> oleh Manager.
                </div>
            @endif

            @if (! empty($deviceConflict['has_pending_request']))
                <div class="p-2.5 rounded bg-white/10 text-xs text-amber-100">
                    Permintaan pindah perangkat sedang <strong>menunggu persetujuan Manager</strong>. Anda tidak dapat mengirim ulang sampai diproses.
                </div>
            @else
                <div x-show="!showReasonForm" class="flex flex-wrap gap-2 pt-1">
                    <button type="button" @click="showReasonForm = true"
                        class="px-3 py-1.5 rounded-md bg-amber-300 hover:bg-amber-200 text-gray-900 text-xs font-semibold transition">
                        Kirim Permintaan Pindah Perangkat
                    </button>
                    <a href="{{ route('employee.login') }}"
                        class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs font-medium transition">
                        Batal
                    </a>
                </div>

                <form x-show="showReasonForm" method="POST" action="{{ route('employee.transfer.request') }}" class="space-y-2 pt-1">
                    @csrf
                    <div>
                        <label for="reason" class="block text-xs text-amber-100 mb-1">Alasan singkat (opsional)</label>
                        <input id="reason" name="reason" type="text" maxlength="255"
                            placeholder="Contoh: HP kasir mati / ganti perangkat"
                            class="block w-full rounded-md border-white/20 bg-white/90 text-gray-900 text-xs focus:border-amber-400 focus:ring-amber-400">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-3 py-1.5 rounded-md bg-amber-300 hover:bg-amber-200 text-gray-900 text-xs font-semibold transition">
                            Kirim ke Manager
                        </button>
                        <button type="button" @click="showReasonForm = false"
                            class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs transition">
                            Batal
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('employee.login.verify') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="login_token" value="Kode Token Karyawan" class="text-white" />
            <x-text-input id="login_token" class="block mt-1 w-full uppercase font-mono tracking-wider"
                type="text" name="login_token" :value="old('login_token', $deviceConflict['token'] ?? '')"
                placeholder="Contoh: TK4-KSR-8921" required autofocus />
            <x-input-error :messages="$errors->get('login_token')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end pt-2">
            <x-primary-button class="w-full justify-center">
                Lanjutkan dengan Token
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 pt-4 border-t border-white/15 text-center text-sm text-white/80">
        Anda pemilik / Manager toko?
        <a href="{{ route('login') }}"
           class="font-semibold text-amber-200 hover:text-amber-100 underline underline-offset-4 transition">
            Login Manager (Email)
        </a>
    </div>
</x-guest-layout>