<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | SI-TIK INVENTORY Diskominfo Sidoarjo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 dark:bg-slate-950 font-sans text-slate-900 dark:text-slate-100 flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <!-- Badge & Branding -->
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-900 text-rose-700 dark:text-rose-400 text-xs font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
            <span>Security Policy &bull; HTTP 403 Forbidden</span>
        </div>

        <!-- Big Error Code Illustration -->
        <div class="relative mb-6">
            <div class="text-8xl sm:text-9xl font-black text-rose-100 dark:text-rose-950/40 select-none tracking-tight">
                403
            </div>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-20 h-20 rounded-2xl bg-rose-600 text-white shadow-xl shadow-rose-600/30 flex items-center justify-center">
                    <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Error Heading & Description -->
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
            Akses Dibatasi Sistem
        </h1>
        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
            {{ $exception->getMessage() ?: 'Akun Anda tidak memiliki hak otorisasi (role) yang memadai untuk mengakses modul atau aksi ini.' }}
            <br>
            <span class="text-xs text-slate-400 dark:text-slate-500 mt-2 block">
                Jika Anda merasa ini kekeliruan tugas kedinasan, silakan hubungi <strong>Super Administrator</strong> Bidang TIK Diskominfo Kabupaten Sidoarjo.
            </span>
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
