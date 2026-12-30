<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelola Karyawan &amp; Token Akses
            </h2>
            @if ($pendingRequests->isNotEmpty())
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                    {{ $pendingRequests->count() }} Permintaan Pindah Perangkat Menunggu
                </span>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Panel Permintaan Pindah Perangkat (Pending) --}}
            @if ($pendingRequests->isNotEmpty())
                <div class="bg-amber-50 border border-amber-200 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-amber-900 mb-4">
                        Permintaan Pindah Perangkat Menunggu Persetujuan ({{ $pendingRequests->count() }})
                    </h3>
                    <div class="space-y-3">
                        @foreach ($pendingRequests as $req)
                            <div class="bg-white rounded-lg border border-amber-200 p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="text-sm text-gray-700 space-y-1">
                                    <div class="font-semibold text-gray-900">
                                        {{ $req->user?->name ?? 'Karyawan' }}
                                        <span class="ml-2 text-xs font-normal px-2 py-0.5 rounded bg-gray-100 text-gray-700">
                                            {{ $req->user?->roles->pluck('name')->join(', ') ?: 'Tanpa Peran' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Perangkat Baru:</span>
                                        <span class="font-medium">{{ $req->requested_device_name ?: 'Tidak diketahui' }}</span>
                                        <span class="text-gray-400">({{ $req->requested_ip }})</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Alasan:</span>
                                        <span>{{ $req->reason ?: '-' }}</span>
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        Diajukan {{ $req->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form method="POST" action="{{ route('manager.device-transfers.approve', $req) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                            ACC Pindah
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('manager.device-transfers.reject', $req) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Form Tambah Karyawan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Tambah Karyawan &amp; Generate Token</h3>

                @if ($roles->isEmpty())
                    <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-md p-3">
                        Belum ada peran karyawan. Buat peran terlebih dahulu di menu
                        <a href="{{ route('manager.roles.index') }}" class="underline font-semibold">Kelola Peran</a>.
                    </p>
                @else
                    <form method="POST" action="{{ route('manager.employees.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nama Karyawan</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                placeholder="Contoh: Budi Santoso"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <div>
                            <label for="role_id" class="block text-sm font-medium text-gray-700">Peran</label>
                            <select id="role_id" name="role_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih Peran --</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit"
                                class="w-full md:w-auto px-5 py-2.5 rounded-md bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold transition">
                                + Tambah &amp; Buat Token
                            </button>
                        </div>
                    </form>
                @endif
            </div>

            {{-- Daftar Karyawan --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Daftar Karyawan ({{ $employees->count() }})</h3>

                @if ($employees->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada karyawan terdaftar di toko ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Nama &amp; Peran</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Token Login</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status &amp; PIN</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Perangkat Aktif</th>
                                    <th class="px-4 py-3 text-right font-medium text-gray-600">Kontrol Instan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($employees as $employee)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-gray-900">{{ $employee->name }}</div>
                                            <div class="text-xs text-gray-500">
                                                {{ $employee->roles->pluck('name')->join(', ') ?: 'Tanpa Peran' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3" x-data="{ copied: false }">
                                            <div class="flex items-center gap-2">
                                                <code class="px-2 py-1 rounded bg-gray-100 text-gray-800 font-mono text-xs">
                                                    {{ $employee->login_token }}
                                                </code>
                                                <button type="button"
                                                    @click="navigator.clipboard.writeText('{{ $employee->login_token }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                                    class="text-xs text-indigo-600 hover:underline">
                                                    <span x-show="!copied">Salin</span>
                                                    <span x-show="copied" class="text-emerald-600">Tersalin!</span>
                                                </button>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 space-y-1">
                                            <div>
                                                @if ($employee->is_active)
                                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Aktif</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Nonaktif</span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                PIN: {{ $employee->pin_hash ? 'Aktif' : 'Belum diatur' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-600">
                                            @if ($employee->active_session_id)
                                                <div class="font-medium text-gray-800">{{ $employee->active_device_name ?: 'Perangkat Aktif' }}</div>
                                                <div class="text-gray-400">
                                                    Aktif {{ $employee->last_active_at ? $employee->last_active_at->diffForHumans() : 'baru saja' }}
                                                </div>
                                            @else
                                                <span class="text-gray-400">Tidak ada sesi aktif</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex flex-wrap justify-end gap-1.5">
                                                <form method="POST" action="{{ route('manager.employees.toggle-active', $employee) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded text-xs font-medium border transition {{ $employee->is_active ? 'border-red-300 text-red-700 hover:bg-red-50' : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50' }}">
                                                        {{ $employee->is_active ? 'Cabut Token' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('manager.employees.regenerate-token', $employee) }}"
                                                    onsubmit="return confirm('Buat ulang token untuk {{ $employee->name }}? Sesi perangkat lama akan langsung diputus.')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded text-xs font-medium border border-amber-300 text-amber-800 hover:bg-amber-50 transition">
                                                        Buat Ulang Token
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('manager.employees.reset-device', $employee) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-2.5 py-1 rounded text-xs font-medium border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                                                        Reset Perangkat
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Riwayat Persetujuan Terakhir --}}
            @if ($recentRequests->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-3">Riwayat Permintaan Perangkat Terakhir</h3>
                    <div class="divide-y divide-gray-100 text-xs text-gray-600">
                        @foreach ($recentRequests as $item)
                            <div class="py-2 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-gray-800">{{ $item->user?->name }}</span>
                                    — {{ $item->requested_device_name }} ({{ $item->reason ?: 'Tanpa alasan' }})
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded font-medium {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $item->status === 'approved' ? 'Disetujui' : 'Ditolak' }}
                                    </span>
                                    <span class="text-gray-400">{{ $item->reviewed_at?->diffForHumans() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>