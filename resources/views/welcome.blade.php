<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | Multi-Tenant Inventory</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 w-full bg-brand-bg/90 backdrop-blur-md border-b border-brand-cream/30">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex justify-between items-center h-20">
            <a href="/" class="font-heading text-xl font-semibold tracking-tight text-brand-green hover:opacity-80 transition-opacity">
                {{ config('app.name', 'Laravel') }}
            </a>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="#features" class="hover:text-brand-green transition-colors">Features</a>
                <a href="#workflow" class="hover:text-brand-green transition-colors">Workflow</a>
                <a href="#advantage" class="hover:text-brand-green transition-colors">Security</a>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-brand-green text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-brand-green-dark transition-all duration-200 shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:block text-sm font-medium text-brand-dark hover:text-brand-green transition-colors">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="bg-brand-green text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-brand-green-dark transition-all duration-200 shadow-sm">
                        Get Started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden"
             style="background-image: url('https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px]"></div>
        <div class="relative z-10 w-full max-w-4xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col items-center text-center mt-16 md:mt-24 pb-16">
            <div data-aos="fade-up" data-aos-duration="1200" class="flex flex-col items-center w-full">
                <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full glass-card mb-8 animate-glow">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-cream animate-pulse"></span>
                    <span class="text-xs font-bold text-brand-cream tracking-widest uppercase">Multi-Tenant SaaS</span>
                </div>
                <h1 class="font-heading text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight leading-[1.1] text-white mb-6 drop-shadow-2xl">
                    Inventory,
                    <br class="hidden sm:block">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-cream to-white italic font-light">
                        under control.
                    </span>
                </h1>
                <p class="text-lg sm:text-xl text-white/80 mb-10 leading-relaxed max-w-2xl font-light mx-auto">
                    Real-time stock management for every store, with isolated data,
                    conflict-safe updates, and role-based access built in.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-6 justify-center mb-16 w-full">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-brand-cream text-brand-green text-sm font-bold px-8 py-4 rounded-full hover:bg-white hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2 shadow-[0_0_30px_rgba(232,217,181,0.3)]">
                        Get Started
                        <iconify-icon icon="solar:arrow-right-linear" width="18"></iconify-icon>
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto glass-card text-white text-sm font-semibold px-8 py-4 rounded-full hover:bg-white/20 transition-all duration-300 flex items-center justify-center">
                        Sign In
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 w-full max-w-2xl mx-auto">
                    <div class="glass-card p-5 rounded-3xl flex items-center gap-4 hover:scale-105 transition-transform text-left">
                        <div class="bg-brand-green/80 p-4 rounded-full shrink-0">
                            <iconify-icon icon="solar:global-bold-duotone" width="28" class="text-brand-cream"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-base font-bold text-white">Multi-Tenant</p>
                            <p class="text-xs text-white/70 font-medium">Isolated data per store</p>
                        </div>
                    </div>
                    <div class="glass-card p-5 rounded-3xl flex items-center gap-4 hover:scale-105 transition-transform text-left">
                        <div class="bg-brand-cream/80 p-4 rounded-full shrink-0">
                            <iconify-icon icon="solar:shield-check-bold-duotone" width="28" class="text-brand-green"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-base font-bold text-white">Role-Based</p>
                            <p class="text-xs text-white/70 font-medium">Cashier, Warehouse, Manager</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee -->
    <section class="py-8 bg-brand-green border-y border-brand-cream/20 overflow-hidden">
        <div class="flex whitespace-nowrap animate-marquee items-center gap-20 text-brand-cream">
            @foreach ([0, 1] as $copy)
                <div class="flex items-center gap-20 text-lg font-heading tracking-widest uppercase" @if ($copy) aria-hidden="true" @endif>
                    <span class="flex items-center gap-3 font-semibold">
                        <iconify-icon icon="solar:shield-check-bold-duotone" width="28"></iconify-icon>
                        Tenant Isolation
                    </span>
                    <span class="flex items-center gap-3 font-semibold">
                        <iconify-icon icon="solar:checklist-minimalistic-bold-duotone" width="28"></iconify-icon>
                        Optimistic Locking
                    </span>
                    <span class="flex items-center gap-3 font-semibold">
                        <iconify-icon icon="solar:box-bold-duotone" width="28"></iconify-icon>
                        Role-Based Access
                    </span>
                    <span class="flex items-center gap-3 font-semibold">
                        <iconify-icon icon="solar:global-bold-duotone" width="28"></iconify-icon>
                        Realtime Stock
                    </span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Workflow (dark, stacked cards) -->
    <section id="workflow" class="bg-brand-dark py-32 relative"
             style="background-image: radial-gradient(900px 420px at 20% 10%, rgba(47,93,80,0.25), transparent 60%), radial-gradient(800px 380px at 85% 35%, rgba(232,217,181,0.18), transparent 55%);">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 mb-20 text-center">
            <h2 class="font-heading text-5xl font-semibold tracking-tight text-white mb-6">
                Built on three
                <span class="italic text-brand-cream font-light">guarantees</span>
            </h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg font-light leading-relaxed">
                Every store gets its own protected workspace, and every stock change is
                validated before it is saved. Scroll to explore.
            </p>
        </div>

        <div class="max-w-4xl mx-auto relative px-6">
            <div class="sticky top-32 pt-12 pb-48">
                <div class="space-y-32">
                    <div class="flex flex-col md:flex-row items-center gap-10 bg-white/5 backdrop-blur-xl border border-white/10 p-10 rounded-[2rem] sticky top-32 shadow-2xl transition-all hover:bg-white/10">
                        <div class="w-20 h-20 shrink-0 bg-brand-cream rounded-full flex items-center justify-center text-brand-green shadow-lg">
                            <h3 class="text-3xl font-bold font-heading">01</h3>
                        </div>
                        <div>
                            <h4 class="text-3xl font-semibold text-white mb-3 font-heading tracking-tight">Isolated Stores</h4>
                            <p class="text-gray-400 leading-relaxed font-light">
                                Each employee only sees their own store's items. Data from other
                                tenants cannot be read, searched, or modified.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-center gap-10 bg-brand-green border border-[#3e7868] p-10 rounded-[2rem] sticky top-40 shadow-2xl transition-all">
                        <div class="w-20 h-20 shrink-0 bg-white rounded-full flex items-center justify-center text-brand-green shadow-lg">
                            <h3 class="text-3xl font-bold font-heading">02</h3>
                        </div>
                        <div>
                            <h4 class="text-3xl font-semibold text-white mb-3 font-heading tracking-tight">Conflict-Safe Updates</h4>
                            <p class="text-white/80 leading-relaxed font-light">
                                Two people editing the same item at once? The latest save is checked
                                against the item's version and rejected if it is out of date.
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row items-center gap-10 bg-brand-cream border border-[#d4c194] p-10 rounded-[2rem] sticky top-48 shadow-2xl transition-all">
                        <div class="w-20 h-20 shrink-0 bg-brand-green rounded-full flex items-center justify-center text-white shadow-lg">
                            <h3 class="text-3xl font-bold font-heading">03</h3>
                        </div>
                        <div>
                            <h4 class="text-3xl font-semibold text-brand-dark mb-3 font-heading tracking-tight">Controlled Access</h4>
                            <p class="text-brand-dark/80 leading-relaxed font-light">
                                Cashiers read, warehouse staff update stock, and managers hold full
                                control, including deletion.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-32 bg-brand-bg">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-green/10 mb-6">
                        <span class="text-xs font-bold text-brand-green tracking-widest uppercase">Features</span>
                    </div>
                    <h2 class="font-heading text-5xl font-semibold tracking-tight text-brand-dark">
                        Everything your
                        <span class="italic font-light">stockroom</span> needs
                    </h2>
                </div>
                <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 text-brand-green font-semibold text-sm border-b-2 border-brand-green pb-1 hover:text-brand-dark hover:border-brand-dark transition-all">
                    Create your store
                    <iconify-icon icon="solar:arrow-right-linear" class="group-hover:translate-x-1 transition-transform" width="18"></iconify-icon>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $features = [
                        ['Item Tracking', 'SKU, quantity, and unit price per item, with soft delete so nothing is lost by accident.', 'https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'],
                        ['Store Isolation', 'Tenant-scoped queries keep every store\'s data private by default.', 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'],
                        ['Role Permissions', 'Cashier, Warehouse Staff, and Manager roles with enforced 403 responses.', 'https://images.unsplash.com/photo-1580915411954-282cb1b0d780?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'],
                        ['Live Stock Sync', 'Remaining stock updates across every open screen without a refresh.', 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80'],
                    ];
                @endphp
                @foreach ($features as [$title, $text, $image])
                    <a href="{{ route('register') }}" class="group relative overflow-hidden rounded-[2rem] aspect-[4/5] reveal-on-hover shadow-lg">
                        <img src="{{ $image }}" alt="{{ $title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-8">
                            <h3 class="font-heading text-3xl font-semibold text-white mb-2 tracking-tight">{{ $title }}</h3>
                            <div class="reveal-content">
                                <p class="text-sm text-white/80 mb-5 font-light leading-relaxed">{{ $text }}</p>
                                <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-md px-5 py-2.5 rounded-full text-xs font-bold text-white hover:bg-white/30 transition-colors">
                                    Learn more
                                    <iconify-icon icon="solar:alt-arrow-right-linear"></iconify-icon>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Advantage -->
    <section id="advantage" class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="font-heading text-5xl font-semibold tracking-tight text-brand-dark mb-6">
                    The cloud-ready
                    <span class="text-brand-green italic font-light">advantage</span>
                </h2>
                <p class="text-gray-500 text-xl font-light leading-relaxed">
                    A three-tier architecture designed for reliability: load balancer,
                    private application tier, and a replicated ACID database.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-10 items-stretch">
                <div class="lg:col-span-5">
                    <div class="relative overflow-hidden rounded-[2.5rem] border border-gray-100 bg-brand-bg p-10 shadow-sm h-full">
                        <div class="absolute -top-24 -right-24 w-72 h-72 bg-brand-cream/60 blur-3xl rounded-full"></div>
                        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-brand-green/10 blur-3xl rounded-full"></div>
                        <div class="relative">
                            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-gray-100 mb-8">
                                <iconify-icon icon="solar:shield-check-bold-duotone" width="18" class="text-brand-green"></iconify-icon>
                                <span class="text-xs font-semibold text-brand-green tracking-widest uppercase">Built for teams</span>
                            </div>
                            <h3 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark mb-4">
                                One system for every store you run.
                            </h3>
                            <p class="text-gray-600 font-light leading-relaxed mb-8">
                                From the cashier counter to the warehouse floor, everyone works
                                from the same trusted numbers.
                            </p>
                            <div class="space-y-4">
                                @foreach ([
                                    ['solar:document-text-bold-duotone', 'bg-brand-green/10', 'text-brand-green', 'Consistent records', 'ACID transactions keep every quantity accurate.'],
                                    ['solar:checklist-minimalistic-bold-duotone', 'bg-brand-cream/40', 'text-brand-brown', 'Versioned updates', 'Stale edits are rejected, never silently overwritten.'],
                                    ['solar:global-bold-duotone', 'bg-brand-green/10', 'text-brand-green', 'Always available', 'Multi-AZ replication for failover without downtime.'],
                                ] as [$icon, $bg, $color, $title, $text])
                                    <div class="flex gap-4 rounded-2xl bg-white border border-gray-100 p-5">
                                        <div class="w-11 h-11 rounded-xl {{ $bg }} flex items-center justify-center shrink-0">
                                            <iconify-icon icon="{{ $icon }}" width="22" class="{{ $color }}"></iconify-icon>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-brand-dark">{{ $title }}</p>
                                            <p class="text-sm text-gray-500 font-light leading-relaxed">{{ $text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-10 flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('register') }}" class="bg-brand-green text-white text-sm font-semibold px-7 py-3.5 rounded-full hover:bg-brand-green-dark transition-colors inline-flex items-center justify-center gap-2 shadow-sm">
                                    Get Started
                                    <iconify-icon icon="solar:arrow-right-linear" width="18"></iconify-icon>
                                </a>
                                <a href="{{ route('login') }}" class="bg-white text-brand-dark text-sm font-semibold px-7 py-3.5 rounded-full border border-gray-100 hover:border-gray-200 transition-colors inline-flex items-center justify-center gap-2">
                                    Sign In
                                    <iconify-icon icon="solar:alt-arrow-right-linear" width="18"></iconify-icon>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div class="rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm bg-white">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" alt="Warehouse operations" class="w-full h-56 object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
                                <div class="absolute left-6 bottom-6 right-6">
                                    <p class="text-white font-heading text-lg font-semibold tracking-tight">Warehouse ready</p>
                                    <p class="text-white/80 text-sm font-light leading-relaxed">Fast stock updates for the people on the floor.</p>
                                </div>
                            </div>
                        </div>
                        <div class="rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm bg-white">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1586864387967-d02ef85d93e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1400&q=80" alt="Packaging" class="w-full h-56 object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
                                <div class="absolute left-6 bottom-6 right-6">
                                    <p class="text-white font-heading text-lg font-semibold tracking-tight">Accurate counts</p>
                                    <p class="text-white/80 text-sm font-light leading-relaxed">Every change validated before it is saved.</p>
                                </div>
                            </div>
                        </div>
                        <div class="sm:col-span-2 rounded-[2.5rem] border border-gray-100 shadow-sm bg-brand-bg p-10">
                            <p class="text-xs font-semibold tracking-widest uppercase text-brand-green">What you get</p>
                            <h4 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark mt-3">
                                Predictable stock, less back-and-forth.
                            </h4>
                            <ul class="mt-6 space-y-3 text-sm text-gray-600 font-light">
                                @foreach (['Private data for every store', 'Safe concurrent editing', 'Permissions that match each job'] as $point)
                                    <li class="flex gap-2">
                                        <span class="mt-1 w-1.5 h-1.5 rounded-full bg-brand-green shrink-0"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-32 relative overflow-hidden bg-brand-green">
        <div class="absolute inset-0 bg-black/50 mix-blend-overlay z-0"
             style="background-image: url('https://images.unsplash.com/photo-1527847263472-aa5338d178b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-attachment: fixed; background-size: cover; background-position: center;"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-green via-brand-green/80 to-transparent z-0"></div>
        <div class="max-w-4xl mx-auto px-6 sm:px-8 text-center relative z-10" data-aos="zoom-in">
            <div class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-8 animate-bounce">
                <iconify-icon icon="solar:rocket-bold-duotone" width="20" class="text-brand-cream"></iconify-icon>
                <span class="text-xs font-bold text-brand-cream tracking-widest uppercase">Let's Get Started</span>
            </div>
            <h2 class="font-heading text-5xl sm:text-7xl font-bold tracking-tight text-white mb-8 drop-shadow-lg leading-[1.1]">
                Ready to take control of your
                <span class="text-brand-cream italic font-light">stock?</span>
            </h2>
            <p class="text-gray-200 text-xl font-light mb-12 max-w-2xl mx-auto drop-shadow-md leading-relaxed">
                Create your store in minutes and invite your team.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                <a href="{{ route('register') }}" class="w-full sm:w-auto bg-brand-cream text-brand-green text-lg font-bold px-10 py-5 rounded-full hover:bg-white hover:scale-105 transition-all shadow-[0_0_40px_rgba(232,217,181,0.4)] flex items-center justify-center gap-3">
                    Create Account
                    <iconify-icon icon="solar:arrow-right-linear" width="24"></iconify-icon>
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto glass-card text-white text-lg font-semibold px-10 py-5 rounded-full hover:bg-white/20 transition-all flex items-center justify-center gap-3">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-16">
                <div>
                    <a href="/" class="block mb-6 font-heading text-2xl font-semibold tracking-tight text-brand-green hover:opacity-80 transition-opacity">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                    <p class="text-xs text-gray-500 leading-relaxed font-light pr-4">
                        Multi-tenant inventory management with isolated data, safe concurrent
                        updates, and role-based access.
                    </p>
                </div>
                <div>
                    <h4 class="font-heading text-sm font-semibold text-brand-dark mb-4 tracking-tight">Product</h4>
                    <ul class="space-y-3">
                        <li><a href="#features" class="text-xs text-gray-500 hover:text-brand-green transition-colors">Features</a></li>
                        <li><a href="#workflow" class="text-xs text-gray-500 hover:text-brand-green transition-colors">Workflow</a></li>
                        <li><a href="#advantage" class="text-xs text-gray-500 hover:text-brand-green transition-colors">Security</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-heading text-sm font-semibold text-brand-dark mb-4 tracking-tight">Account</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('login') }}" class="text-xs text-gray-500 hover:text-brand-green transition-colors">Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="text-xs text-gray-500 hover:text-brand-green transition-colors">Create Account</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-8 border-t border-gray-100">
                <p class="text-xs text-gray-400 font-light">
                    © {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof AOS !== 'undefined') {
                AOS.init({ once: true, duration: 800, offset: 50 });
            }
        });
    </script>
</body>
</html>