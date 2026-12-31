<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="relative min-h-screen flex items-center justify-center overflow-hidden px-6 py-16"
             style="background-image: url('https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-attachment: fixed; background-position: center; background-repeat: no-repeat; background-size: cover;">
            <div class="absolute inset-0 bg-black/60 backdrop-blur-[2px]"></div>

            <div class="relative z-10 w-full max-w-md flex flex-col items-center text-center">
                <a href="/" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full glass-card mb-8 animate-glow">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-cream animate-pulse"></span>
                    <span class="text-xs font-bold text-brand-cream tracking-widest uppercase">
                        {{ config('app.name', 'Laravel') }}
                    </span>
                </a>

                <h1 class="font-heading text-4xl sm:text-5xl font-bold tracking-tight leading-[1.1] text-white mb-8 drop-shadow-2xl">
                    Stock you can
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-cream to-white italic font-light">
                        trust.
                    </span>
                </h1>

                <div class="auth-glass w-full glass-card rounded-[2rem] p-8 sm:p-10 shadow-2xl text-left">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
    <x-toast-notifications />
</html>