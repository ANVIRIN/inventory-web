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
    class="h-full font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 transition-colors duration-200"
>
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
            class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"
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
            class="fixed inset-y-0 left-0 z-50 flex flex-col bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800/80 transition-all duration-300 ease-in-out shadow-sm"
        >
            <!-- Sidebar Header: Brand Logo -->
            <div class="h-16 flex items-center justify-between px-4 border-b border-slate-100 dark:border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-sky-500 flex items-center justify-center text-white font-bold text-lg shadow-sm shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div x-show="!$store.sidebar.collapsed" class="transition-opacity duration-200 min-w-0">
                        <span class="block font-bold text-sm tracking-tight text-slate-900 dark:text-white truncate">SI-TIK SIDOARJO</span>
                        <span class="block text-[10px] uppercase tracking-wider font-semibold text-brand-600 dark:text-brand-400 truncate">Inventory System</span>
                    </div>
                </a>

                <!-- Mobile Close Button -->
                <button 
                    type="button" 
                    x-on:click="$store.sidebar.closeMobile()"
                    class="lg:hidden text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg"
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
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">
                        Menu Utama
                    </p>
                    <div class="space-y-1">
                        <a 
                            href="{{ route('dashboard') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('dashboard') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
                            :title="$store.sidebar.collapsed ? 'Dashboard' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Dashboard</span>
                        </a>
                    </div>
                </div>

                <!-- Group: Inventaris & Master Data -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">
                        Manajemen Aset
                    </p>
                    <div class="space-y-1">
                        <!-- Items -->
                        <a 
                            href="{{ route('items.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('items.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('categories.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('locations.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('suppliers.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">
                        Sirkulasi & Logistik
                    </p>
                    <div class="space-y-1">
                        <!-- Incoming -->
                        <a 
                            href="{{ route('incoming.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('incoming.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('outgoing.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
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
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('movements.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
                            :title="$store.sidebar.collapsed ? 'Mutasi Antar Ruang' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Mutasi Antar Ruangan</span>
                        </a>

                        <!-- Borrowings -->
                        <a 
                            href="{{ route('borrowings.index') }}" 
                            class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('borrowings.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
                            :title="$store.sidebar.collapsed ? 'Peminjaman Aset' : ''"
                        >
                            <div class="flex items-center gap-3 truncate">
                                <svg class="w-5 h-5 shrink-0 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span x-show="!$store.sidebar.collapsed" class="truncate">Peminjaman Perangkat</span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Group: Laporan & Sistem -->
                <div>
                    <p x-show="!$store.sidebar.collapsed" class="px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-2">
                        Audit & Sistem
                    </p>
                    <div class="space-y-1">
                        <!-- Activity Logs -->
                        <a 
                            href="{{ route('activity-logs.index') }}" 
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('activity-logs.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
                            :title="$store.sidebar.collapsed ? 'Log Aktivitas' : ''"
                        >
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span x-show="!$store.sidebar.collapsed" class="truncate">Log Aktivitas</span>
                        </a>

                        <!-- System Settings (Super Admin Only) -->
                        @if (auth()->user()?->isSuperAdmin())
                            <a 
                                href="{{ route('settings.index') }}" 
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('settings.*') ? 'bg-brand-50 text-brand-600 dark:bg-brand-950/60 dark:text-brand-400 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200' }}"
                                :title="$store.sidebar.collapsed ? 'Pengaturan Sistem' : ''"
                            >
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
            <div class="p-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40">
                <div class="flex items-center gap-3 px-2 py-1.5 rounded-xl">
                    <div class="w-8 h-8 rounded-lg bg-brand-600 text-white flex items-center justify-center font-bold text-xs shrink-0 uppercase">
                        {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                    </div>
                    <div x-show="!$store.sidebar.collapsed" class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate">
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
            <!-- Top Navbar Header -->
            <header class="sticky top-0 z-30 h-16 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 flex items-center justify-between px-4 sm:px-6">
                <!-- Left: Sidebar Toggle & Search / Brand Tag -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Mobile Hamburger -->
                    <button 
                        type="button" 
                        x-on:click="$store.sidebar.toggleMobile()"
                        class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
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
                        class="hidden lg:flex p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                        aria-label="Kecilkan Sidebar"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16" />
                        </svg>
                    </button>

                    <!-- Agency Tag -->
                    <div class="hidden sm:flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">
                            Diskominfo Kab. Sidoarjo &bull; Bidang TIK
                        </span>
                    </div>
                </div>

                <!-- Right Actions: Dark Mode & User Profile Dropdown -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Dark Mode Toggle Button -->
                    <button 
                        type="button" 
                        x-on:click="$store.theme.toggle()"
                        class="p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors"
                        title="Beralih Mode Gelap / Terang"
                    >
                        <!-- Sun Icon (for Dark Mode) -->
                        <svg x-show="$store.theme.darkMode" x-cloak class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <!-- Moon Icon (for Light Mode) -->
                        <svg x-show="!$store.theme.darkMode" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
                            class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none"
                        >
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-brand-600 to-sky-500 text-white flex items-center justify-center font-bold text-xs shadow-sm uppercase">
                                {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                            </div>
                            <div class="hidden md:block text-left">
                                <span class="block text-xs font-semibold text-slate-800 dark:text-slate-200 leading-tight">
                                    {{ auth()->user()->name ?? 'User' }}
                                </span>
                                <span class="block text-[10px] text-slate-500 dark:text-slate-400">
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
                            class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-xl shadow-elevated border border-slate-200 dark:border-slate-800 py-1.5 z-50 divide-y divide-slate-100 dark:divide-slate-800"
                            style="display: none;"
                        >
                            <!-- User Details -->
                            <div class="px-4 py-2.5">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">
                                    {{ auth()->user()->name }}
                                </p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                    {{ auth()->user()->email }}
                                </p>
                                <div class="mt-2">
                                    <x-badge :variant="auth()->user()->isSuperAdmin() ? 'purple' : 'brand'" size="xs">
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
                                        class="w-full px-4 py-2 text-left text-xs font-medium text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 flex items-center gap-2 transition-colors"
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
            <footer class="py-4 px-6 border-t border-slate-200 dark:border-slate-800 text-center text-xs text-slate-500 dark:text-slate-400 bg-white/50 dark:bg-slate-900/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 max-w-7xl mx-auto">
                    <span>&copy; 2026 Dinas Komunikasi dan Informatika Kabupaten Sidoarjo. Hak Cipta Dilindungi.</span>
                    <span class="font-medium text-slate-400">SI-TIK Inventory v1.0 &bull; Enterprise Edition</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>