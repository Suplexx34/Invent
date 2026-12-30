<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Audit Log Aktivitas Toko
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Audit Log --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" action="{{ route('manager.audit-logs.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                    <div class="md:col-span-2">
                        <label for="search" class="block text-xs font-medium text-gray-600 mb-1">Cari Pelaku / Deskripsi</label>
                        <input id="search" name="search" type="text" value="{{ request('search') }}"
                            placeholder="Nama karyawan, peran, atau kata kunci..."
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div>
                        <label for="action" class="block text-xs font-medium text-gray-600 mb-1">Jenis Aksi</label>
                        <select id="action" name="action"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">Semua Aksi</option>
                            @foreach ($availableActions as $act)
                                <option value="{{ $act }}" @selected(request('action') === $act)>
                                    {{ $act }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="date_from" class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
                        <input id="date_from" name="date_from" type="date" value="{{ request('date_from') }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div>
                        <label for="date_to" class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
                        <input id="date_to" name="date_to" type="date" value="{{ request('date_to') }}"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    </div>

                    <div class="md:col-span-5 flex items-center gap-2 pt-1">
                        <button type="submit"
                            class="px-4 py-2 rounded-md bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold transition">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('manager.audit-logs.index') }}"
                            class="px-4 py-2 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium transition">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tabel Audit Log --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @if ($logs->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada catatan aktivitas yang sesuai dengan filter.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Waktu</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Pelaku &amp; Peran</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">Deskripsi &amp; Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($logs as $log)
                                    <tr x-data="{ showDetail: false }">
                                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap align-top">
                                            <div>{{ $log->created_at?->format('d M Y') }}</div>
                                            <div class="font-mono">{{ $log->created_at?->format('H:i:s') }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-xs align-top">
                                            <div class="font-semibold text-gray-900">{{ $log->actor_name }}</div>
                                            <div class="text-gray-500">{{ $log->role_name }}</div>
                                            @if ($log->ip_address)
                                                <div class="text-gray-400 font-mono text-[11px]">{{ $log->ip_address }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap align-top">
                                            <span class="px-2 py-0.5 rounded font-mono text-xs font-medium bg-indigo-50 text-indigo-800">
                                                {{ $log->action }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-700 align-top">
                                            <div>{{ $log->description }}</div>
                                            @if (! empty($log->old_values) || ! empty($log->new_values))
                                                <button type="button" @click="showDetail = !showDetail"
                                                    class="mt-1 text-indigo-600 hover:underline text-[11px] font-medium">
                                                    <span x-show="!showDetail">Lihat detail perubahan</span>
                                                    <span x-show="showDetail">Sembunyikan detail</span>
                                                </button>
                                                <div x-show="showDetail" x-cloak class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-2">
                                                    @if (! empty($log->old_values))
                                                        <div class="p-2 rounded bg-red-50 border border-red-100">
                                                            <div class="font-semibold text-red-800 mb-1">Sebelum:</div>
                                                            <pre class="text-[11px] text-red-900 whitespace-pre-wrap break-all">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                        </div>
                                                    @endif
                                                    @if (! empty($log->new_values))
                                                        <div class="p-2 rounded bg-emerald-50 border border-emerald-100">
                                                            <div class="font-semibold text-emerald-800 mb-1">Sesudah:</div>
                                                            <pre class="text-[11px] text-emerald-900 whitespace-pre-wrap break-all">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>