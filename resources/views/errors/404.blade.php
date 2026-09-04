<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Data Tidak Ditemukan | SI-TIK INVENTORY Diskominfo Sidoarjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 font-sans text-slate-900 dark:text-slate-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <!-- Badge & Branding -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-900 text-amber-700 dark:text-amber-400 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            <span>Navigasi &bull; HTTP 404 Not Found</span>
        </div>

        <!-- Big Error Code Illustration -->
        <div class="relative mb-6">
            <div class="text-8xl sm:text-9xl font-black text-slate-200 dark:text-slate-900 select-none tracking-tight">
                404
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-20 h-20 rounded-2xl bg-amber-500 text-white shadow-xl shadow-amber-500/30 flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Error Heading & Description -->
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
            Halaman / Data Tidak Ditemukan
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
            Halaman atau entitas inventaris yang Anda tuju telah dipindahkan, dihapus, atau kode tautan salah.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a 
                href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}" 
                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-semibold transition-colors shadow-sm"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
            <a 
                href="{{ route('items.index') }}" 
                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition-colors shadow-sm shadow-brand-600/25"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Daftar Inventaris
            </a>
        </div>

        <!-- Footer Agency Tag -->
        <p class="mt-8 text-xs text-slate-400 dark:text-slate-600">
            SI-TIK INVENTORY &bull; Dinas Komunikasi dan Informatika Kabupaten Sidoarjo
        </p>
    </div>
</body>
</html>
