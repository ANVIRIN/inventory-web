<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk' }} | SI-TIK INVENTORY Diskominfo Kab. Sidoarjo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Anti-flicker Dark Mode Script -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200 selection:bg-brand-500 selection:text-white">
    <!-- Ambient Background Gradients (Gen Z Aurora) -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[850px] h-[550px] bg-gradient-to-tr from-brand-500/20 via-violet-500/15 to-cyan-400/10 blur-3xl rounded-full dark:from-brand-500/25 dark:via-violet-600/15"></div>
        <div class="absolute -bottom-20 -right-20 w-[600px] h-[500px] bg-gradient-to-tl from-emerald-500/15 via-brand-500/10 to-transparent blur-3xl rounded-full dark:from-emerald-500/10"></div>
        <div class="absolute top-1/2 -left-20 w-[450px] h-[450px] bg-gradient-to-br from-indigo-500/10 via-cyan-500/10 to-transparent blur-3xl rounded-full"></div>
    </div>

    <!-- Main Content -->
    <main class="min-h-screen flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>
</body>
</html>