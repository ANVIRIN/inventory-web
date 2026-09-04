<x-layouts.app title="Jejak Audit Aktivitas Sistem">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                        Dashboard
                    </a>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        Audit Trail & Kepatuhan
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Log Aktivitas & Audit Keamanan
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Rekaman historis jejak digital (Audit Trail) seluruh transaksi dan operasional sistem bersifat kekal (immutable).
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Sistem Pencatatan Aktif
                </span>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6">
        <!-- 1. KPI Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <x-stat-card 
                title="Total Rekaman Log" 
                :value="number_format($summary['total_logs']) . ' Entri'" 
                subtitle="Tersimpan di database"
                color="brand"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Aktivitas Hari Ini" 
                :value="$summary['today_logs'] . ' Aksi'" 
                subtitle="Operasional hari ini"
                color="emerald"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Sesi Autentikasi" 
                :value="$summary['auth_logs'] . ' Sesi'" 
                subtitle="Riwayat Login & Logout"
                color="purple"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Sirkulasi Logistik" 
                :value="$summary['transaction_logs'] . ' Transaksi'" 
                subtitle="IN, OUT, Mutasi, Pinjam"
                color="blue"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Perubahan Data" 
                :value="$summary['critical_mutations'] . ' Perubahan'" 
                subtitle="Operasi Update & Delete"
                color="amber"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <!-- 2. Multi-Variable Audit Filter -->
        <x-card>
            <form method="GET" action="{{ route('activity-logs.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <!-- Search Input -->
                    <div class="md:col-span-2">
                        <x-input 
                            name="search" 
                            value="{{ request('search') }}" 
                            placeholder="Cari deskripsi aksi, nama staf, atau IP address..."
                        >
                            <x-slot:icon>
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </x-slot:icon>
                        </x-input>
                    </div>

                    <!-- User Filter -->
                    <div>
                        <select 
                            name="user_id" 
                            class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option value="">Semua Operator</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Module Filter -->
                    <div>
                        <select 
                            name="module" 
                            class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option value="">Semua Modul</option>
                            @foreach ($modules as $mod)
                                <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>
                                    Modul: {{ strtoupper($mod) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <!-- Action Filter -->
                    <div>
                        <select 
                            name="action" 
                            class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                        >
                            <option value="">Semua Jenis Aksi</option>
                            <option value="LOGIN" {{ request('action') === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                            <option value="LOGOUT" {{ request('action') === 'LOGOUT' ? 'selected' : '' }}>LOGOUT</option>
                            <option value="CREATE" {{ request('action') === 'CREATE' ? 'selected' : '' }}>CREATE (Tambah)</option>
                            <option value="UPDATE" {{ request('action') === 'UPDATE' ? 'selected' : '' }}>UPDATE (Ubah)</option>
                            <option value="DELETE" {{ request('action') === 'DELETE' ? 'selected' : '' }}>DELETE (Hapus)</option>
                            <option value="MUTATE" {{ request('action') === 'MUTATE' ? 'selected' : '' }}>MUTATE (Pindah Ruang)</option>
                            <option value="BORROW" {{ request('action') === 'BORROW' ? 'selected' : '' }}>BORROW (Peminjaman)</option>
                            <option value="RETURN" {{ request('action') === 'RETURN' ? 'selected' : '' }}>RETURN (Pengembalian)</option>
                            <option value="EXPORT" {{ request('action') === 'EXPORT' ? 'selected' : '' }}>EXPORT (Ekspor Data)</option>
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div>
                        <input 
                            type="date" 
                            name="start_date" 
                            value="{{ request('start_date') }}" 
                            class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                            placeholder="Dari Tanggal"
                        >
                    </div>

                    <!-- End Date -->
                    <div>
                        <input 
                            type="date" 
                            name="end_date" 
                            value="{{ request('end_date') }}" 
                            class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                            placeholder="Sampai Tanggal"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center gap-2">
                        <x-button type="submit" variant="primary" size="md" class="flex-1">
                            Filter
                        </x-button>
                        @if (request()->hasAny(['search', 'user_id', 'module', 'action', 'start_date', 'end_date']))
                            <x-button href="{{ route('activity-logs.index') }}" variant="secondary" size="md">
                                Reset
                            </x-button>
                        @endif
                    </div>
                </div>
            </form>
        </x-card>

        <!-- 3. Audit Trail Table -->
        <x-card :padding="false">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                        Daftar Rekaman Jejak Audit Sistem
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Pencatatan real-time terhadap setiap interaksi database dan perubahan data inventaris.
                    </p>
                </div>
                <span class="text-xs font-medium text-slate-400">
                    Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} jejak log
                </span>
            </div>

            <x-table :headers="['Waktu & Tanggal', 'Operator / Staf', 'Aksi & Modul', 'Deskripsi Aktivitas', 'Jaringan & Perangkat']">
                @forelse ($logs as $log)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                        <!-- Timestamp -->
                        <td class="whitespace-nowrap">
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                {{ $log->created_at->diffForHumans() }}
                            </div>
                        </td>

                        <!-- User -->
                        <td>
                            @if ($log->user)
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-[10px] flex items-center justify-center shrink-0 uppercase">
                                        {{ substr($log->user->name, 0, 2) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-xs text-slate-900 dark:text-white truncate">
                                            {{ $log->user->name }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 truncate">
                                            {{ $log->user->role === 'super_admin' ? 'Super Admin' : 'Admin TIK' }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Sistem / Tamu</span>
                            @endif
                        </td>

                        <!-- Action & Module -->
                        <td>
                            <div class="flex flex-col gap-1 items-start">
                                @php
                                    $actionVariant = match(strtoupper($log->action)) {
                                        'CREATE' => 'success',
                                        'UPDATE' => 'brand',
                                        'DELETE' => 'danger',
                                        'LOGIN' => 'purple',
                                        'LOGOUT' => 'gray',
                                        'MUTATE' => 'info',
                                        'BORROW' => 'warning',
                                        'RETURN' => 'success',
                                        'EXPORT' => 'indigo',
                                        default => 'secondary'
                                    };
                                @endphp
                                <x-badge :variant="$actionVariant" size="xs">
                                    {{ $log->action }}
                                </x-badge>
                                <span class="text-[10px] font-mono uppercase tracking-wider text-slate-400">
                                    [{{ $log->module }}]
                                </span>
                            </div>
                        </td>

                        <!-- Description -->
                        <td class="max-w-md">
                            <p class="text-xs text-slate-800 dark:text-slate-200 leading-relaxed break-words">
                                {{ $log->description }}
                            </p>
                        </td>

                        <!-- IP & User Agent -->
                        <td class="whitespace-nowrap text-[11px] text-slate-500 dark:text-slate-400 font-mono">
                            <div class="flex items-center gap-1 text-slate-700 dark:text-slate-300">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                                <span>{{ $log->ip_address ?: '127.0.0.1' }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 truncate max-w-xs mt-0.5" title="{{ $log->user_agent }}">
                                {{ Str::limit($log->user_agent ?: 'Browser Client', 35) }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tidak Ada Catatan Log Aktivitas</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm text-center">
                                    Tidak ada jejak log aktivitas yang sesuai dengan parameter penyaringan yang ditentukan.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>

            <!-- Pagination Links -->
            @if ($logs->hasPages())
                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $logs->links() }}
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>
