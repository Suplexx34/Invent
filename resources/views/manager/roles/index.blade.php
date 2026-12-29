<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Kelola Peran & Hak Akses
                </h2>
                <p class="text-sm text-gray-500">
                    Pilih peran dari daftar bawaan atau tambahkan peran manual, lalu atur checklist modul yang boleh diakses.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Tambah Peran (Dropdown Preset + Manual) -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6"
                 x-data="{
                     presets: @js($rolePresets),
                     selectedPreset: '',
                     roleName: @js(old('name', '')),
                     selectedPermissions: @js(old('permissions', [])),
                     applyPreset() {
                         if (this.selectedPreset && this.selectedPreset !== '__manual__' && this.presets[this.selectedPreset]) {
                             this.roleName = this.selectedPreset;
                             this.selectedPermissions = [...this.presets[this.selectedPreset]];
                         } else if (this.selectedPreset === '__manual__') {
                             this.roleName = '';
                             this.selectedPermissions = [];
                             this.$nextTick(() => this.$refs.roleNameInput.focus());
                         }
                     }
                 }">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Tambah Peran Bawahan</h3>

                <form method="POST" action="{{ route('manager.roles.store') }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="preset_select" value="Pilih Template Peran (Opsional)" />
                            <select id="preset_select" x-model="selectedPreset" @change="applyPreset()"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Pilih dari daftar atau buat manual --</option>
                                @foreach (array_keys($rolePresets) as $presetName)
                                    <option value="{{ $presetName }}">{{ $presetName }} (Template Otomatis)</option>
                                @endforeach
                                <option value="__manual__">+ Tambah Peran Manual...</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">
                                Memilih template akan mengisi checklist hak akses otomatis.
                            </p>
                        </div>

                        <div>
                            <x-input-label for="role_name" value="Nama Peran" />
                            <x-text-input id="role_name" x-ref="roleNameInput" name="name" type="text"
                                class="mt-1 block w-full" x-model="roleName" required
                                placeholder="Contoh: Admin Online / Staf Packing" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label value="Checklist Hak Akses Modul" />
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($permissionCatalog as $permKey => $permMeta)
                                <label class="flex items-start gap-3 p-3 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="{{ $permKey }}"
                                        x-model="selectedPermissions"
                                        class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $permMeta['label'] }}</div>
                                        <div class="text-xs text-gray-500">{{ $permMeta['description'] }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Simpan Peran</x-primary-button>
                    </div>
                </form>
            </div>

            <!-- Daftar Peran Aktif di Toko Ini -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Daftar Peran di Toko Anda</h3>

                <div class="divide-y divide-gray-200">
                    @foreach ($roles as $role)
                        @php
                            $assigned = $roleUserCounts[$role->id] ?? 0;
                            $currentPerms = $role->permissions->pluck('name')->values()->all();
                        @endphp
                        <div class="py-4" x-data="{ editing: false }">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-gray-900">{{ $role->name }}</span>
                                        @if ($role->name === 'Manajer')
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-indigo-100 text-indigo-800">Pemilik / Akses Penuh</span>
                                        @else
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-700">{{ $assigned }} Karyawan</span>
                                        @endif
                                    </div>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach ($currentPerms as $p)
                                            <span class="px-2.5 py-0.5 text-xs rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $permissionCatalog[$p]['label'] ?? $p }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                @if ($role->name !== 'Manajer')
                                    <div class="flex items-center gap-2 shrink-0">
                                        <button type="button" @click="editing = !editing"
                                            class="px-3 py-1.5 text-xs font-medium rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                                            <span x-text="editing ? 'Batal Edit' : 'Ubah Izin'"></span>
                                        </button>
                                        <form method="POST" action="{{ route('manager.roles.destroy', $role) }}"
                                              onsubmit="return confirm('Hapus peran {{ $role->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1.5 text-xs font-medium rounded-md bg-red-50 text-red-700 border border-red-200 hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            @if ($role->name !== 'Manajer')
                                <form x-show="editing" x-cloak method="POST" action="{{ route('manager.roles.update', $role) }}"
                                      class="mt-4 p-4 rounded-lg bg-gray-50 border border-gray-200 space-y-4">
                                    @csrf
                                    @method('PUT')

                                    <div>
                                        <x-input-label :for="'edit_name_'.$role->id" value="Nama Peran" />
                                        <x-text-input :id="'edit_name_'.$role->id" name="name" type="text"
                                            class="mt-1 block w-full md:w-1/2" value="{{ $role->name }}" required />
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                        @foreach ($permissionCatalog as $permKey => $permMeta)
                                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                                <input type="checkbox" name="permissions[]" value="{{ $permKey }}"
                                                    @checked(in_array($permKey, $currentPerms, true))
                                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                <span>{{ $permMeta['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <div class="flex justify-end">
                                        <x-primary-button>Simpan Perubahan</x-primary-button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>