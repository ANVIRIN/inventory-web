<x-layouts.app title="Dashboard Analytics TIK">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Diskominfo Kabupaten Sidoarjo
                    </span>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                        {{ auth()->user()->name }}
                    </span>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <x-badge :variant="auth()->user()->isSuperAdmin() ? 'purple' : 'brand'" size="xs" :dot="true" :pulse="true">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Administrator' : 'Administrator TIK' }}
                    </x-badge>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                    Dashboard Analytics & Inventaris
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 font-medium">
                    Pusat visualisasi data real-time, tren logistik sirkulasi, status kondisi fisik, dan jejak audit perangkat TIK.
                </p>
            </div>

            <!-- Header Quick Actions -->
            <div class="flex flex-wrap items-center gap-2">
                <x-button variant="secondary" size="sm" x-on:click="$dispatch('open-modal', 'design-system-showcase')">
                    <svg class="w-4 h-4 mr-1.5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Design System Showcase
                </x-button>
                <x-button href="{{ route('reports.index') }}" variant="secondary" size="sm">
                    <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Pusat Laporan
                </x-button>
                <x-button href="{{ route('items.create') }}" variant="primary" size="sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Aset Baru
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6">
        <!-- 1. KPI Dynamic Stat Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <!-- Stat 1: Total Aset -->
            <x-stat-card 
                title="Total Perangkat TIK" 
                :value="$stats['total_items'] . ' Total Jenis Aset'" 
                :subtitle="$stats['total_stock'] . ' unit fisik terdata'"
                color="brand"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <!-- Stat 2: Unit Tersedia -->
            <x-stat-card 
                title="Stok Tersedia" 
                :value="$stats['available_stock'] . ' Unit'" 
                subtitle="Siap digunakan/dipinjam"
                color="emerald"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <!-- Stat 3: Unit Dipinjam -->
            <x-stat-card 
                title="Sedang Dipinjam" 
                :value="$stats['borrowed_stock'] . ' Unit'" 
                :subtitle="$stats['active_borrowings'] . ' transaksi aktif'"
                color="amber"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <!-- Stat 4: Rusak / Perbaikan -->
            <x-stat-card 
                title="Perbaikan / Rusak" 
                :value="$stats['maintenance_count'] . ' Perangkat'" 
                subtitle="Perlu maintenance"
                color="rose"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <!-- Stat 5: Barang Masuk Bulan Ini -->
            <x-stat-card 
                title="Masuk Bulan Ini" 
                :value="'+' . $stats['incoming_this_month'] . ' Unit'" 
                subtitle="Pengadaan baru"
                color="sky"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <!-- Stat 6: Barang Keluar Bulan Ini -->
            <x-stat-card 
                title="Keluar Bulan Ini" 
                :value="'-' . $stats['outgoing_this_month'] . ' Unit'" 
                subtitle="Distribusi ke OPD"
                color="purple"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <!-- 2. Chart.js Analytics Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart 1: Monthly Movement Trend (2 Columns) -->
            <div class="lg:col-span-2">
                <x-card>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                Tren Sirkulasi Barang (6 Bulan Terakhir)
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Perbandingan volume penerimaan pengadaan (IN) dan pengeluaran distribusi (OUT).
                            </p>
                        </div>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="flex items-center gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Barang Masuk
                            </span>
                            <span class="flex items-center gap-1.5 font-medium text-slate-600 dark:text-slate-300">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Barang Keluar
                            </span>
                        </div>
                    </div>
                    <div class="h-64 sm:h-72 w-full">
                        <canvas id="trendChartCanvas"></canvas>
                    </div>
                </x-card>
            </div>

            <!-- Chart 2: Condition Breakdown Doughnut (1 Column) -->
            <div class="lg:col-span-1">
                <x-card>
                    <div class="mb-4">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Kondisi Fisik Perangkat
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Proporsi status kelaikan operasional aset.
                        </p>
                    </div>
                    <div class="h-64 sm:h-72 w-full flex items-center justify-center">
                        <canvas id="conditionChartCanvas"></canvas>
                    </div>
                </x-card>
            </div>
        </div>

        <!-- Chart 3: Stock Allocation by Category -->
        <div>
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">
                            Katalog Perangkat Berdasarkan Kategori
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Distribusi klasifikasi tipe aset infrastruktur dan jaringan TIK Diskominfo Sidoarjo.
                        </p>
                    </div>
                    <a href="{{ route('categories.index') }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                        Lihat Semua Kategori &rarr;
                    </a>
                </div>
                <div class="h-56 sm:h-64 w-full">
                    <canvas id="categoryChartCanvas"></canvas>
                </div>
            </x-card>
        </div>

        <!-- 3. Two-Column Operational Widgets (Low Stock Alert + Recent Activity) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Widget Left: Low Stock Alert Widget -->
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                Peringatan Stok Menipis (&le; 2 Unit)
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Perangkat berstatus tersedia yang memerlukan pengadaan lanjutan.
                            </p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300">
                        {{ $lowStockItems->count() }} Peringatan
                    </span>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($lowStockItems as $item)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono font-bold text-brand-700 dark:text-brand-400 bg-brand-50 dark:bg-brand-950/50 px-1.5 py-0.5 rounded">
                                        {{ $item->item_code }}
                                    </span>
                                    <a href="{{ route('items.show', $item) }}" class="text-sm font-semibold text-slate-800 dark:text-slate-200 hover:text-brand-600 dark:hover:text-brand-400 truncate">
                                        {{ $item->name }}
                                    </a>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    <span>{{ $item->category->name ?? 'Kategori' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $item->location->name ?? 'Gudang' }}</span>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                <div class="text-right">
                                    <span class="block text-sm font-extrabold {{ $item->quantity === 0 ? 'text-rose-600 dark:text-rose-400' : 'text-amber-600 dark:text-amber-400' }}">
                                        {{ $item->quantity }} {{ $item->unit }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 uppercase tracking-wider">
                                        {{ $item->quantity === 0 ? 'Habis' : 'Menipis' }}
                                    </span>
                                </div>
                                <a 
                                    href="{{ route('incoming.create', ['item_id' => $item->id]) }}" 
                                    class="p-1.5 rounded-lg bg-slate-100 hover:bg-brand-50 text-slate-600 hover:text-brand-600 dark:bg-slate-800 dark:hover:bg-slate-700 transition-colors"
                                    title="Tambah Stok (Barang Masuk)"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-500 dark:text-slate-400">
                            Semua stok perangkat dalam kondisi aman (&gt; 2 unit).
                        </div>
                    @endforelse
                </div>
            </x-card>

            <!-- Widget Right: Recent Activity Audit Feed -->
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="p-1.5 rounded-lg bg-sky-50 dark:bg-sky-950/50 text-sky-600 dark:text-sky-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white">
                                Riwayat Log Aktivitas Sistem
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Jejak audit transaksi dan perubahan data inventaris terbaru.
                            </p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">
                        8 Terkini
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse ($recentActivities as $log)
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold flex items-center justify-center shrink-0 uppercase text-[10px]">
                                {{ substr($log->user->name ?? 'S', 0, 2) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-slate-800 dark:text-slate-200 truncate">
                                        {{ $log->user->name ?? 'Sistem' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 shrink-0">
                                        {{ $log->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="text-slate-600 dark:text-slate-400 truncate mt-0.5">
                                    {{ $log->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-xs text-slate-500 dark:text-slate-400">
                            Belum ada riwayat aktivitas yang tercatat.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>

        <!-- 4. Recent Items Table -->
        <x-card 
            title="Ringkasan Inventaris TIK" 
            subtitle="Daftar perangkat TIK dan status stok fisik terkini"
            actionText="Lihat Semua Aset"
            actionUrl="{{ route('items.index') }}"
        >
            <x-table :headers="['Kode Barang', 'Nama Perangkat', 'Kategori', 'Lokasi', 'Stok', 'Status']">
                @forelse ($recentItems as $item)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="font-mono text-xs font-semibold text-brand-600 dark:text-brand-400">
                            <a href="{{ route('items.show', $item) }}" class="hover:underline">
                                {{ $item->item_code }}
                            </a>
                        </td>
                        <td class="font-medium text-slate-900 dark:text-white">
                            {{ $item->name }}
                        </td>
                        <td class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $item->category->name ?? '-' }}
                        </td>
                        <td class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $item->location->name ?? '-' }}
                        </td>
                        <td class="font-semibold text-slate-800 dark:text-slate-200">
                            {{ $item->quantity }} {{ $item->unit }}
                        </td>
                        <td>
                            @php
                                $statusVariant = match($item->status) {
                                    'tersedia' => 'success',
                                    'dipinjam' => 'warning',
                                    'rusak' => 'danger',
                                    'dalam_perbaikan' => 'info',
                                    'dihapuskan' => 'gray',
                                    default => 'secondary'
                                };
                            @endphp
                            <x-badge :variant="$statusVariant" size="xs" :dot="true">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </x-badge>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-400">Belum ada data perangkat.</td>
                    </tr>
                @endforelse
            </x-table>
        </x-card>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(148, 163, 184, 0.1)' : 'rgba(148, 163, 184, 0.2)';
            const textColor = isDark ? '#94a3b8' : '#64748b';

            // 1. Line / Bar Chart: Monthly Trend
            const trendCtx = document.getElementById('trendChartCanvas');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($trendChart['labels']),
                        datasets: [
                            {
                                label: 'Barang Masuk (Unit)',
                                data: @json($trendChart['incoming']),
                                borderColor: '#10b981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                tension: 0.35,
                                fill: true,
                                pointBackgroundColor: '#10b981',
                                pointRadius: 4,
                            },
                            {
                                label: 'Barang Keluar (Unit)',
                                data: @json($trendChart['outgoing']),
                                borderColor: '#f43f5e',
                                backgroundColor: 'rgba(244, 63, 94, 0.08)',
                                tension: 0.35,
                                fill: true,
                                pointBackgroundColor: '#f43f5e',
                                pointRadius: 4,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                        scales: {
                            x: {
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { size: 11 }, precision: 0 }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }

            // 2. Doughnut Chart: Condition Distribution
            const condCtx = document.getElementById('conditionChartCanvas');
            if (condCtx) {
                new Chart(condCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($conditionChart['labels']),
                        datasets: [{
                            data: @json($conditionChart['data']),
                            backgroundColor: [
                                '#10b981', // Baik (Emerald)
                                '#f59e0b', // Rusak Ringan (Amber)
                                '#ef4444', // Rusak Berat (Rose)
                                '#0ea5e9', // Dalam Perbaikan (Sky)
                                '#64748b', // Hilang (Slate)
                            ],
                            borderWidth: 2,
                            borderColor: isDark ? '#0f172a' : '#ffffff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: textColor,
                                    boxWidth: 10,
                                    padding: 12,
                                    font: { size: 10, weight: 'bold' }
                                }
                            }
                        },
                        cutout: '70%'
                    }
                });
            }

            // 3. Bar Chart: Items by Category
            const catCtx = document.getElementById('categoryChartCanvas');
            if (catCtx) {
                new Chart(catCtx, {
                    type: 'bar',
                    data: {
                        labels: @json($categoryChart['labels']),
                        datasets: [{
                            label: 'Jumlah Perangkat',
                            data: @json($categoryChart['data']),
                            backgroundColor: '#2563eb',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: textColor, font: { size: 10 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: gridColor },
                                ticks: { color: textColor, font: { size: 11 }, precision: 0 }
                            }
                        },
                        plugins: {
                            legend: { display: false }
                        }
                    }
                });
            }
        });
    </script>
    @endpush
</x-layouts.app>