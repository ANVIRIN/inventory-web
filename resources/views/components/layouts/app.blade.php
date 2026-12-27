<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} | SI-TIK INVENTORY Sidoarjo</title>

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
    @stack('styles')
</head>
<body 
    x-data 
    class="h-full font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200 selection:bg-brand-500 selection:text-white"
>
    <!-- Ambient Aurora Glow Canvas (Gen Z Aesthetics) -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-gradient-to-br from-brand-500/15 via-indigo-500/10 to-transparent blur-3xl rounded-full dark:from-brand-500/20 dark:via-violet-600/15"></div>
        <div class="absolute top-1/3 -right-40 w-[500px] h-[500px] bg-gradient-to-tl from-cyan-500/10 via-brand-500/5 to-transparent blur-3xl rounded-full dark:from-cyan-500/15"></div>
        <div class="absolute -bottom-40 left-1/3 w-[600px] h-[500px] bg-gradient-to-tr from-violet-500/15 via-brand-500/10 to-transparent blur-3xl rounded-full dark:from-violet-500/20"></div>
    </div>

    <div class="min-h-screen flex flex-col">
        
        <!-- Mobile Sidebar Backdrop -->
        <div 
            x-show="$store.sidebar.mobileOpen" 
            x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:click="$store.sidebar.closeMobile()"
            x-cloak
            class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-md lg:hidden"
            style="display: none;"
        ></div>

        <!-- Sidebar (Desktop & Mobile Drawer) -->
        <aside 
            :class="{
                'w-64': !$store.sidebar.collapsed,
                'w-20': $store.sidebar.collapsed,
                'translate-x-0': $store.sidebar.mobileOpen,
                '-translate-x-full lg:translate-x-0': !$store.sidebar.mobileOpen
            }"
            class="fixed inset-y-0 left-0 z-50 flex flex-col glass-panel border-r border-slate-200/90 dark:border-white/10 transition-all duration-300 ease-in-out shadow-bento"
        >
            <!-- Sidebar Header: Brand Logo -->
            <div class="h-18 flex items-center justify-between px-4 border-b border-slate-100/90 dark:border-white/5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden group">
                    <div class="w-11 h-11 rounded-2xl overflow-hidden bg-gradient-to-tr from-brand-500/15 via-indigo-500/10 to-violet-500/15 border border-slate-200/90 dark:border-white/10 p-1 flex items-center justify-center shrink-0 shadow-2xs group-hover:scale-105 transition-all duration-200">
                        @if (setting_logo_url())
                            <img src="{{ setting_logo_url() }}" alt="Logo" class="w-full h-full object-contain rounded-xl" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div style="display: none;" class="w-full h-full rounded-xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 items-center justify-center text-white font-bold text-base shadow-sm">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                            </div>
                        @else
                            <div class="w-full h-full rounded-xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 flex items-center justify-center text-white font-bold text-base shadow-sm">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div x-show="!$store.sidebar.collapsed" class="transition-opacity duration-200 min-w-0">
                        <span class="block font-extrabold text-sm tracking-tight text-slate-900 dark:text-white truncate group-hover:text-brand-600 dark:group-hover:text-brand-400 transition-colors">{{ setting('app_name', 'SI-TIK INVENTORY') }}</span>
                        <span class="block text-[10px] uppercase tracking-wider font-bold text-brand-600 dark:text-brand-400 truncate flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            {{ setting('agency_name', 'Diskominfo Sidoarjo') }}
                        </span>
                    </div>
                </a>

                <!-- Mobile Close Button -->
                <button 
                    type="button" 
                    x-on:click="$store.sidebar.closeMobile()"
                    class="lg:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Sidebar Navigation Links -->
            <div class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                <!-- Group: Menu Utama -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-500/60"></span>
                        Menu Utama
                    </p>
                    <div class="space-y-1">
                        <a 
                            href="{{ route('dashboard') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Dashboard' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Dashboard</span>
                        </a>
                    </div>
                </div>

                <!-- Group: Inventaris & Master Data -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-500/60"></span>
                        Manajemen Aset
                    </p>
                    <div class="space-y-1">
                        <!-- Items -->
                        <a 
                            href="{{ route('items.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('items.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Data Perangkat TIK' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Perangkat TIK</span>
                        </a>

                        <!-- Categories -->
                        <a 
                            href="{{ route('categories.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Kategori Aset' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Kategori Aset</span>
                        </a>

                        <!-- Locations -->
                        <a 
                            href="{{ route('locations.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('locations.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Lokasi & Ruangan' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Lokasi & Ruangan</span>
                        </a>

                        <!-- Suppliers -->
                        <a 
                            href="{{ route('suppliers.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('suppliers.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Rekanan Vendor' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Vendor & Rekanan</span>
                        </a>
                    </div>
                </div>

                <!-- Group: Transaksi & Sirkulasi -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500/60"></span>
                        Sirkulasi & Logistik
                    </p>
                    <div class="space-y-1">
                        <!-- Incoming -->
                        <a 
                            href="{{ route('incoming.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('incoming.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Barang Masuk' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Barang Masuk (IN)</span>
                        </a>

                        <!-- Outgoing -->
                        <a 
                            href="{{ route('outgoing.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('outgoing.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Barang Keluar' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Barang Keluar (OUT)</span>
                        </a>

                        <!-- Movements -->
                        <a 
                            href="{{ route('movements.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('movements.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Mutasi Antar Ruang' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Mutasi Antar Ruangan</span>
                        </a>

                        <!-- Borrowings -->
                        <a 
                            href="{{ route('borrowings.index') }}" 
                            class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('borrowings.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Peminjaman Aset' : ''"
                        >
                            <div class="flex items-center gap-3 truncate">
                                <svg class="w-5 h-5 shrink-0 text-violet-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span x-show="!$store.sidebar.collapsed" class="truncate">Peminjaman Perangkat</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Group: Laporan & Sistem -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-violet-500/60"></span>
                        Audit & Sistem
                    </p>
                    <div class="space-y-1">
                        <!-- Reports -->
                        <a 
                            href="{{ route('reports.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Laporan & Rekapitulasi' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Pusat Laporan</span>
                        </a>

                        <!-- Activity Logs -->
                        <a 
                            href="{{ route('activity-logs.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('activity-logs.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                            :title="$store.sidebar.collapsed ? 'Log Aktivitas' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Log Aktivitas</span>
                        </a>

                        <!-- Super Admin Protected Menu -->
                        @if (auth()->user()?->isSuperAdmin())
                            <!-- User Management -->
                            <a 
                                href="{{ route('users.index') }}" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('users.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                                :title="$store.sidebar.collapsed ? 'Manajemen Pengguna' : ''"
                            >
                                <svg class="w-5 h-5 shrink-0 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span x-show="!$store.sidebar.collapsed" class="truncate">Kelola Pengguna</span>
                            </a>

                            <!-- System Settings -->
                            <a 
                                href="{{ route('settings.index') }}" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all duration-200 {{ request()->routeIs('settings.*') ? 'bg-brand-500/15 text-brand-600 dark:text-brand-400 font-bold border-l-4 border-brand-500 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-white/5 dark:hover:text-slate-200 font-medium' }}"
                                :title="$store.sidebar.collapsed ? 'Pengaturan Sistem' : ''"
                            >
                                <svg class="w-5 h-5 shrink-0 text-cyan-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-show="!$store.sidebar.collapsed" class="truncate">Pengaturan Sistem</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar User Profile Footer -->
            <div class="p-3 border-t border-slate-100/90 dark:border-white/5 bg-slate-50/50 dark:bg-white/[0.02]">
                <div class="flex items-center gap-3 px-2 py-1.5 rounded-2xl bg-white/60 dark:bg-slate-800/60 border border-slate-200/60 dark:border-white/5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 text-white flex items-center justify-center font-extrabold text-xs shrink-0 uppercase shadow-xs">
                        {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                    </div>
                    <div x-show="!$store.sidebar.collapsed" class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                            {{ auth()->user()->name ?? 'Pengguna' }}
                        </p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                            {{ auth()->user()->role === 'super_admin' ? 'Super Administrator' : 'Administrator TIK' }}
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Wrapper (Offset for Sidebar) -->
        <div 
            :class="{
                'lg:pl-64': !$store.sidebar.collapsed,
                'lg:pl-20': $store.sidebar.collapsed
            }"
            class="flex-1 flex flex-col transition-all duration-300 ease-in-out"
        >
            <!-- Top Navbar Header (Gen Z Glassmorphic Style) -->
            <header class="sticky top-0 z-30 h-18 bg-white/70 dark:bg-slate-900/75 backdrop-blur-xl border-b border-slate-200/90 dark:border-white/10 flex items-center justify-between px-4 sm:px-8 transition-colors duration-200">
                <!-- Left: Sidebar Toggle & Search / Brand Tag -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Mobile Hamburger -->
                    <button 
                        type="button" 
                        x-on:click="$store.sidebar.toggleMobile()"
                        class="lg:hidden p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100/80 dark:text-slate-400 dark:hover:text-white dark:hover:bg-white/5 transition-colors"
                        aria-label="Buka Menu"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Desktop Collapse Toggle -->
                    <button 
                        type="button" 
                        x-on:click="$store.sidebar.toggle()"
                        class="hidden lg:flex p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100/80 dark:text-slate-400 dark:hover:text-white dark:hover:bg-white/5 transition-colors"
                        aria-label="Kecilkan Sidebar"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16" />
                        </svg>
                    </button>

                    <!-- Agency Tag -->
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100/80 dark:bg-white/[0.04] border border-slate-200/80 dark:border-white/5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300">
                            Diskominfo Sidoarjo &bull; Bidang TIK
                        </span>
                    </div>

                    <!-- Global Search Trigger Button -->
                    <button 
                        type="button" 
                        x-on:click="$dispatch('open-search')"
                        class="hidden md:flex items-center gap-2.5 px-3.5 py-2 rounded-xl border border-slate-200/90 dark:border-white/10 bg-white/60 dark:bg-slate-800/50 hover:bg-white dark:hover:bg-slate-800 text-slate-400 dark:text-slate-400 hover:border-brand-500/50 hover:shadow-glow-brand text-xs font-medium transition-all duration-200"
                        title="Pencarian Cepat (Ctrl + K)"
                    >
                        <svg class="w-4 h-4 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span class="text-slate-500 dark:text-slate-400">Cari aset, serial number, transaksi...</span>
                        <kbd class="ml-3 inline-flex items-center px-1.5 py-0.5 text-[10px] font-bold text-brand-700 dark:text-brand-300 bg-brand-500/10 border border-brand-500/20 rounded-md font-mono">Ctrl K</kbd>
                    </button>
                </div>

                <!-- Right Actions: Mobile Search, Dark Mode & User Profile Dropdown -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Mobile Search Trigger Button -->
                    <button 
                        type="button" 
                        x-on:click="$dispatch('open-search')"
                        class="md:hidden p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100/80 dark:text-slate-400 dark:hover:text-white dark:hover:bg-white/5 transition-colors"
                        title="Cari Cepat"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                    <!-- Dark Mode Toggle Button -->
                    <button 
                        type="button" 
                        x-on:click="$store.theme.toggle()"
                        class="p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100/80 dark:text-slate-400 dark:hover:text-white dark:hover:bg-white/5 transition-all duration-200"
                        title="Beralih Mode Gelap / Terang"
                    >
                        <!-- Sun Icon (for Dark Mode) -->
                        <svg x-show="$store.theme.darkMode" x-cloak class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon Icon (for Light Mode) -->
                        <svg x-show="!$store.theme.darkMode" class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div 
                        x-data="{ open: false }" 
                        class="relative"
                        x-on:click.outside="open = false"
                    >
                        <button 
                            type="button" 
                            x-on:click="open = !open"
                            class="flex items-center gap-2.5 p-1 rounded-2xl hover:bg-slate-100/80 dark:hover:bg-white/5 transition-all duration-200 focus:outline-none"
                        >
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 p-0.5 shadow-sm">
                                <div class="w-full h-full rounded-[10px] bg-slate-900 text-white flex items-center justify-center font-extrabold text-xs uppercase">
                                    {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                                </div>
                            </div>
                            <div class="hidden md:block text-left">
                                <span class="block text-xs font-bold text-slate-800 dark:text-slate-200 leading-tight">
                                    {{ auth()->user()->name ?? 'User' }}
                                </span>
                                <span class="block text-[10px] font-semibold text-brand-600 dark:text-brand-400">
                                    {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                                </span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu Panel -->
                        <div 
                            x-show="open" 
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            x-cloak
                            class="absolute right-0 mt-2 w-60 glass-panel rounded-2xl shadow-elevated border border-slate-200/90 dark:border-white/10 py-1.5 z-50 divide-y divide-slate-100 dark:divide-white/5"
                            style="display: none;"
                        >
                            <!-- User Details -->
                            <div class="px-4 py-3">
                                <p class="text-xs font-bold text-slate-900 dark:text-white truncate">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                    {{ auth()->user()->email }}
                                </p>
                                <div class="mt-2.5">
                                    <x-badge :variant="auth()->user()->isSuperAdmin() ? 'purple' : 'brand'" size="xs" :dot="true">
                                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin Bidang TIK' }}
                                    </x-badge>
                                </div>
                            </div>

                            <!-- Logout Action -->
                            <div class="py-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="w-full px-4 py-2.5 text-left text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50/80 dark:hover:bg-rose-950/30 flex items-center gap-2 transition-colors"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Keluar dari Sistem</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Page Content Area -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <!-- Global Flash Notifications -->
                @if (session('success'))
                    <x-alert type="success" title="Berhasil">
                        {{ session('success') }}
                    </x-alert>
                @endif

                @if (session('error'))
                    <x-alert type="error" title="Terjadi Kesalahan">
                        {{ session('error') }}
                    </x-alert>
                @endif

                @if (session('warning'))
                    <x-alert type="warning" title="Peringatan">
                        {{ session('warning') }}
                    </x-alert>
                @endif

                @if (session('info'))
                    <x-alert type="info" title="Informasi">
                        {{ session('info') }}
                    </x-alert>
                @endif

                <!-- Page Header & Slot -->
                @if (isset($header))
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endif

                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="py-5 px-6 border-t border-slate-200/90 dark:border-white/5 text-center text-xs text-slate-500 dark:text-slate-400 bg-white/40 dark:bg-slate-900/40 backdrop-blur-md">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2.5 max-w-7xl mx-auto">
                    <span class="font-medium">&copy; 2026 Dinas Komunikasi dan Informatika Kabupaten Sidoarjo. Hak Cipta Dilindungi.</span>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="font-semibold text-slate-500 dark:text-slate-400">SI-TIK Inventory &bull; Next-Gen Edition</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Global Search Modal (Ctrl + K) -->
    <div 
        x-data="{
            open: false,
            query: '',
            loading: false,
            results: { items: [], locations: [], categories: [], transactions: [], total_results: 0 },
            openModal() {
                this.open = true;
                this.$nextTick(() => {
                    if (this.$refs.searchInput) this.$refs.searchInput.focus();
                });
            },
            closeModal() {
                this.open = false;
                this.query = '';
                this.results = { items: [], locations: [], categories: [], transactions: [], total_results: 0 };
            },
            async performSearch() {
                if (this.query.trim().length < 2) {
                    this.results = { items: [], locations: [], categories: [], transactions: [], total_results: 0 };
                    this.loading = false;
                    return;
                }
                this.loading = true;
                try {
                    const res = await fetch(`/search?q=${encodeURIComponent(this.query)}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    this.results = await res.json();
                } catch (e) {
                    console.error('Search error:', e);
                } finally {
                    this.loading = false;
                }
            }
        }"
        x-on:open-search.window="openModal()"
        @keydown.window.ctrl.k.prevent="openModal()"
        @keydown.window.cmd.k.prevent="openModal()"
        x-cloak
    >
        <!-- Backdrop & Container -->
        <div 
            x-show="open" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-start justify-center p-4 sm:p-6 md:pt-20 overflow-y-auto"
            style="display: none;"
            @click.self="closeModal()"
            @keydown.escape.window="closeModal()"
        >
            <!-- Dialog Panel -->
            <div 
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden"
            >
                <!-- Search Input Bar -->
                <div class="relative flex items-center px-4 py-3.5 border-b border-slate-200 dark:border-slate-800">
                    <svg class="w-5 h-5 text-slate-400 shrink-0 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input 
                        x-ref="searchInput"
                        type="text" 
                        x-model.debounce.300ms="query"
                        @input="performSearch()"
                        placeholder="Cari aset, nomor seri, lokasi, kategori, atau transaksi..."
                        class="w-full bg-transparent text-sm sm:text-base text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none"
                    />
                    <div class="flex items-center gap-2">
                        <!-- Loading Spinner -->
                        <svg x-show="loading" class="animate-spin w-4 h-4 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <button 
                            type="button" 
                            @click="closeModal()" 
                            class="px-2 py-1 text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 bg-slate-100 dark:bg-slate-800 rounded-md transition-colors"
                        >
                            ESC
                        </button>
                    </div>
                </div>

                <!-- Results List Container -->
                <div class="max-h-[60vh] overflow-y-auto p-4 space-y-4">
                    <!-- State 1: Prompt before search -->
                    <template x-if="query.trim().length < 2">
                        <div class="py-10 text-center">
                            <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">Pencarian Cepat Inventaris Diskominfo</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Ketik minimal 2 karakter untuk mencari perangkat, serial number, lokasi ruangan, kategori aset, atau bukti transaksi.</p>
                        </div>
                    </template>

                    <!-- State 2: No Results Found -->
                    <template x-if="query.trim().length >= 2 && !loading && results.total_results === 0">
                        <div class="py-10 text-center">
                            <div class="w-12 h-12 mx-auto rounded-full bg-rose-50 dark:bg-rose-950/40 flex items-center justify-center text-rose-500 mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-200">Tidak ada data yang cocok</p>
                            <p class="text-xs text-slate-400 mt-1">Tidak ditemukan aset atau data yang sesuai dengan kata kunci "<span class="font-medium text-slate-600 dark:text-slate-300" x-text="query"></span>".</p>
                        </div>
                    </template>

                    <!-- Results Group 1: Items (Perangkat TIK) -->
                    <template x-if="results.items && results.items.length > 0">
                        <div>
                            <div class="px-2 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Perangkat TIK (<span x-text="results.items.length"></span>)
                            </div>
                            <div class="space-y-1">
                                <template x-for="item in results.items" :key="'item-' + item.id">
                                    <a 
                                        :href="item.url" 
                                        class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/70 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-mono font-bold text-brand-700 dark:text-brand-400 bg-brand-50 dark:bg-brand-950/50 px-1.5 py-0.5 rounded" x-text="item.code"></span>
                                                    <span class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-brand-600 dark:group-hover:text-brand-400" x-text="item.title"></span>
                                                </div>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5" x-text="item.subtitle"></p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 shrink-0 ml-2" x-text="item.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Results Group 2: Lokasi & Ruangan -->
                    <template x-if="results.locations && results.locations.length > 0">
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <div class="px-2 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Lokasi & Ruangan (<span x-text="results.locations.length"></span>)
                            </div>
                            <div class="space-y-1">
                                <template x-for="loc in results.locations" :key="'loc-' + loc.id">
                                    <a 
                                        :href="loc.url" 
                                        class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/70 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-brand-600 dark:group-hover:text-brand-400" x-text="loc.title"></span>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                                    <span x-text="loc.code"></span> &bull; <span x-text="loc.subtitle"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 shrink-0 ml-2" x-text="loc.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Results Group 3: Kategori -->
                    <template x-if="results.categories && results.categories.length > 0">
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <div class="px-2 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Kategori Aset (<span x-text="results.categories.length"></span>)
                            </div>
                            <div class="space-y-1">
                                <template x-for="cat in results.categories" :key="'cat-' + cat.id">
                                    <a 
                                        :href="cat.url" 
                                        class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/70 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-brand-600 dark:group-hover:text-brand-400" x-text="cat.title"></span>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                                    Kode: <span class="font-mono font-bold" x-text="cat.code"></span>
                                                </p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-400 shrink-0 ml-2" x-text="cat.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Results Group 4: Transaksi & Riwayat -->
                    <template x-if="results.transactions && results.transactions.length > 0">
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                            <div class="px-2 pb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Bukti Transaksi (<span x-text="results.transactions.length"></span>)
                            </div>
                            <div class="space-y-1">
                                <template x-for="(trans, idx) in results.transactions" :key="'trans-' + idx">
                                    <a 
                                        :href="trans.url" 
                                        class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800/70 transition-colors group"
                                    >
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <span class="text-sm font-semibold text-slate-900 dark:text-white truncate group-hover:text-brand-600 dark:group-hover:text-brand-400" x-text="trans.title"></span>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5" x-text="trans.subtitle"></p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-400 shrink-0 ml-2" x-text="trans.badge"></span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Footer Shortcut Help -->
                <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-950 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-400">
                    <div class="flex items-center gap-3">
                        <span><kbd class="px-1.5 py-0.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded text-slate-600 dark:text-slate-300 font-mono">ESC</kbd> untuk menutup</span>
                        <span><kbd class="px-1.5 py-0.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded text-slate-600 dark:text-slate-300 font-mono">Ctrl + K</kbd> buka dari mana saja</span>
                    </div>
                    <span>SI-TIK Inventory Sidoarjo</span>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>