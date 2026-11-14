<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak | {{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @php
        $message = $exception->getMessage();

        // Pesan bawaan Laravel (bahasa Inggris) diganti. Pesan buatan sendiri, misalnya
        // dari abort_if di ItemController, dipakai apa adanya.
        if ($message === '' || $message === 'This action is unauthorized.') {
            $message = 'Peran akun Anda tidak memiliki izin untuk melakukan tindakan ini.';
        }
    @endphp

    <main class="flex min-h-screen items-center justify-center px-6 py-16">
        <div class="animate-rise w-full max-w-lg rounded-[2rem] border border-gray-100 bg-white p-10 text-center shadow-sm sm:p-12">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-600">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
            </div>

            <div class="mb-4 inline-flex items-center rounded-full bg-brand-green/10 px-4 py-1.5">
                <span class="text-xs font-bold uppercase tracking-widest text-brand-green">Error 403</span>
            </div>

            <h1 class="font-heading text-3xl font-semibold tracking-tight text-brand-dark">
                Akses <span class="font-light italic">ditolak</span>
            </h1>

            <p class="mt-4 text-sm font-light leading-relaxed text-gray-600">{{ $message }}</p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('dashboard') }}" class="btn-brand">Ke dashboard</a>
                <a href="javascript:history.back()" class="btn-ghost">Kembali</a>
            </div>
        </div>
    </main>
</body>
</html>