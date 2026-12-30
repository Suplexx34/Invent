<nav x-data="{ open: false }" class="sticky top-0 z-50 w-full bg-brand-bg/90 backdrop-blur-md border-b border-brand-cream/30">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="font-heading text-xl font-semibold tracking-tight text-brand-green hover:opacity-80 transition-opacity shrink-0">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:ms-8 gap-5 lg:gap-7">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @can('items.view')
                        <x-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')" class="whitespace-nowrap">
                            {{ __('Barang') }}
                        </x-nav-link>
                    @endcan

                    @can('pos.operate')
                        <x-nav-link :href="route('pos.index')" :active="request()->routeIs('pos.*')" class="whitespace-nowrap">
                            Kasir (POS)
                        </x-nav-link>
                    @endcan

                    @can('warehouse.operate')
                        <x-nav-link :href="route('warehouse.index')" :active="request()->routeIs('warehouse.*')" class="whitespace-nowrap">
                            Gudang
                        </x-nav-link>
                    @endcan

                    @if (auth()->user()?->isOwner())
                        <x-nav-link :href="route('manager.roles.index')" :active="request()->routeIs('manager.roles.*')" class="whitespace-nowrap">
                            Kelola Peran
                        </x-nav-link>

                        <x-nav-link :href="route('manager.employees.index')" :active="request()->routeIs('manager.employees.*')" class="whitespace-nowrap">
                            Kelola Karyawan
                        </x-nav-link>

                        <x-nav-link :href="route('manager.audit-logs.index')" :active="request()->routeIs('manager.audit-logs.*')" class="whitespace-nowrap">
                            Audit Log
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown & Tombol Keluar (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4 shrink-0">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-1 text-sm font-medium text-brand-dark hover:text-brand-green transition-colors focus:outline-none">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <form method="POST" action="{{ route('logout') }}" class="inline-flex items-center">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                        Keluar
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-brand-green hover:bg-brand-cream/30 focus:outline-none focus:bg-brand-cream/30 focus:text-brand-green transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @can('items.view')
                <x-responsive-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">
                    {{ __('Barang') }}
                </x-responsive-nav-link>
            @endcan

            @can('pos.operate')
                <x-responsive-nav-link :href="route('pos.index')" :active="request()->routeIs('pos.*')">
                    Kasir (POS)
                </x-responsive-nav-link>
            @endcan

            @can('warehouse.operate')
                <x-responsive-nav-link :href="route('warehouse.index')" :active="request()->routeIs('warehouse.*')">
                    Gudang
                </x-responsive-nav-link>
            @endcan

            @if (auth()->user()?->isOwner())
                <x-responsive-nav-link :href="route('manager.roles.index')" :active="request()->routeIs('manager.roles.*')">
                    Kelola Peran
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('manager.employees.index')" :active="request()->routeIs('manager.employees.*')">
                    Kelola Karyawan
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('manager.audit-logs.index')" :active="request()->routeIs('manager.audit-logs.*')">
                    Audit Log
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-brand-cream/40">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email ?: Auth::user()->login_token }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="text-red-600 font-semibold">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>