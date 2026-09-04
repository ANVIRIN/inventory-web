<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Kesalahan Server | SI-TIK INVENTORY Diskominfo Sidoarjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 font-sans text-slate-900 dark:text-slate-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <!-- Badge & Branding -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-900 text-red-700 dark:text-red-400 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
            <span>Server Error &bull; HTTP 500 Internal Error</span>
        </div>

        <!-- Big Error Code Illustration -->
        <div class="relative mb-6">
            <div class="text-8xl sm:text-9xl font-black text-slate-200 dark:text-slate-900 select-none tracking-tight">
                500
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-20 h-20 rounded-2xl bg-red-600 text-white shadow-xl shadow-red-600/30 flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Error Heading & Description -->
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
            Terjadi Kesalahan Server Internal
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
            Sistem inventaris mengalami kendala teknis saat memproses permintaan Anda. Tim Administrator Jaringan & Server Diskominfo telah diberitahu.
        </p>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <button 
                onclick="window.location.reload()" 
                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 text-sm font-semibold transition-colors shadow-sm"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Muat Ulang
            </button>
            <a 
                href="{{ route('dashboard') }}" 
                class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition-colors shadow-sm shadow-brand-600/25"
            >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Ke Dashboard
            </a>
        </div>

        <!-- Footer Agency Tag -->
        <p class="mt-8 text-xs text-slate-400 dark:text-slate-600">
            SI-TIK INVENTORY &bull; Dinas Komunikasi dan Informatika Kabupaten Sidoarjo
        </p>
    </div>
</body>
</html>
