<x-layouts.app title="Dashboard TIK">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        Diskominfo Kabupaten Sidoarjo
                    </span>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <x-badge :variant="auth()->user()->isSuperAdmin() ? 'purple' : 'brand'" size="xs" :dot="true">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Administrator' : 'Administrator TIK' }}
                    </x-badge>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Ringkasan Inventaris TIK
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Pemantauan ketersediaan, pergerakan, dan peminjaman perangkat teknologi informasi.
                </p>
            </div>

            <!-- Header Action Button (Triggers x-modal demo) -->
            <div class="flex items-center gap-2">
                <x-button 
                    variant="primary" 
                    size="sm"
                    x-on:click="$dispatch('open-modal', 'quick-action-modal')"
                >
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </x-slot:icon>
                    Aksi Cepat & Modal Test
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Top Statistics Grid (x-stat-card components) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-8">
        <!-- Stat 1: Total Perangkat -->
        <x-stat-card 
            title="Total Perangkat TIK" 
            :value="$stats['total_items'] . ' Jenis'" 
            :subtitle="$stats['total_stock'] . ' unit aset fisik tercatat'"
            color="brand"
            badge="Terkatalog"
            badge-type="brand"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <!-- Stat 2: Kategori & Ruangan -->
        <x-stat-card 
            title="Lokasi & Ruangan" 
            :value="$stats['total_locations'] . ' Titik'" 
            :subtitle="$stats['total_categories'] . ' kategori perangkat aktif'"
            color="emerald"
            badge="Tersebar"
            badge-type="success"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <!-- Stat 3: Peminjaman Aktif -->
        <x-stat-card 
            title="Peminjaman Aktif" 
            :value="$stats['active_borrowings'] . ' Perangkat'" 
            subtitle="Sedang digunakan OPD lain"
            color="amber"
            badge="Dipinjam"
            badge-type="warning"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <!-- Stat 4: Jatuh Tempo / Perlu Perhatian -->
        <x-stat-card 
            title="Terlambat Kembali" 
            :value="$stats['overdue_borrowings'] . ' Kasus'" 
            subtitle="Melewati tenggat waktu"
            color="rose"
            badge="Audit"
            badge-type="danger"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <!-- Data Tables & Showcase Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Left 2 Cols: Recent ICT Items Table -->
        <div class="lg:col-span-2">
            <x-card 
                title="Perangkat TIK Terbaru Terdaftar" 
                subtitle="Data riil dari database inventaris Diskominfo Sidoarjo"
            >
                <x-table :headers="['Kode & Nama Perangkat', 'Kategori', 'Lokasi', 'Stok', 'Kondisi', 'Status']">
                    @forelse ($recentItems as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900 dark:text-white">
                                    {{ $item->name }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5">
                                    {{ $item->item_code }} &bull; {{ $item->brand }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                                {{ $item->category->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                                {{ $item->location->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-900 dark:text-slate-100">
                                {{ $item->quantity }} {{ $item->unit }}
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                $condVariant = match($item->condition) {
                                    'baik' => 'success',
                                    'rusak_ringan' => 'warning',
                                    'rusak_berat', 'hilang' => 'danger',
                                    default => 'info',
                                };
                                @endphp
                                <x-badge :variant="$condVariant" size="xs">
                                    {{ $item->condition_label }}
                                </x-badge>
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                $statusVariant = match($item->status) {
                                    'tersedia' => 'success',
                                    'digunakan' => 'brand',
                                    'dipinjam' => 'warning',
                                    default => 'gray',
                                };
                                @endphp
                                <x-badge :variant="$statusVariant" size="xs" :dot="true">
                                    {{ $item->status_label }}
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

        <!-- Right 1 Col: Recent Activity Logs -->
        <div>
            <x-card 
                title="Aktivitas Sistem Terkini" 
                subtitle="Jejak audit keamanan & transaksi"
            >
                <div class="space-y-4">
                    @forelse ($recentActivities as $log)
                        <div class="flex items-start gap-3 text-xs border-b border-slate-100 dark:border-slate-800 pb-3 last:border-b-0 last:pb-0">
                            <div class="w-7 h-7 rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-950/50 dark:text-brand-400 flex items-center justify-center font-bold text-[10px] shrink-0 uppercase">
                                {{ substr($log->action, 0, 3) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-slate-800 dark:text-slate-200 font-medium leading-tight">
                                    {{ $log->description }}
                                </p>
                                <div class="mt-1 flex items-center gap-2 text-[10px] text-slate-400 dark:text-slate-500">
                                    <span>{{ $log->user->name ?? 'Sistem' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $log->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada aktivitas tercatat.</p>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <!-- UI Components Showcase & Testing Section -->
    <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">
        <div class="mb-4">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                Design System Showcase (Fase 2)
            </span>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                Katalog Komponen Blade & Alpine.js SI-TIK
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">
                Verifikasi render seluruh komponen reusable standar enterprise: Button, Badge, Alert, Input, Modal, Table, Card.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Component Box 1: Buttons & Badges -->
            <x-card title="1. Variasi x-button & x-badge">
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 mb-2">Varian Tombol (x-button):</p>
                        <div class="flex flex-wrap gap-2">
                            <x-button variant="primary" size="sm">Primary</x-button>
                            <x-button variant="secondary" size="sm">Secondary</x-button>
                            <x-button variant="success" size="sm">Success</x-button>
                            <x-button variant="warning" size="sm">Warning</x-button>
                            <x-button variant="danger" size="sm">Danger</x-button>
                            <x-button variant="outline" size="sm">Outline</x-button>
                            <x-button variant="ghost" size="sm">Ghost</x-button>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                        <p class="text-xs font-semibold text-slate-500 mb-2">Varian Badge (x-badge):</p>
                        <div class="flex flex-wrap gap-2">
                            <x-badge variant="brand" :dot="true">Brand Sidoarjo</x-badge>
                            <x-badge variant="success" :dot="true">Tersedia</x-badge>
                            <x-badge variant="warning" :dot="true">Dipinjam</x-badge>
                            <x-badge variant="danger" :dot="true">Rusak Berat</x-badge>
                            <x-badge variant="info">Dalam Perbaikan</x-badge>
                            <x-badge variant="purple">Super Admin</x-badge>
                            <x-badge variant="gray">Disimpan</x-badge>
                        </div>
                    </div>
                </div>
            </x-card>

            <!-- Component Box 2: Alerts & Inputs -->
            <x-card title="2. Variasi x-alert & x-input">
                <div class="space-y-3">
                    <x-alert type="success" title="Operasi Sukses" :dismissible="true">
                        Stok router MikroTik berhasil diperbarui ke database.
                    </x-alert>
                    <x-alert type="warning" title="Peringatan Peminjaman" :dismissible="true">
                        Terdapat 1 peminjaman perangkat yang melewati tanggal estimasi kembali.
                    </x-alert>

                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                        <x-input 
                            label="Contoh Input Komponen (x-input)" 
                            name="demo_input" 
                            placeholder="Ketik serial number atau nama barang..."
                            hint="Mendukung validasi error, icon leading/trailing, dan dark mode."
                        >
                            <x-slot:icon>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </x-slot:icon>
                        </x-input>
                    </div>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Quick Action Demo Modal (x-modal component) -->
    <x-modal name="quick-action-modal" title="Modal Aksi Cepat (x-modal Demo)">
        <div class="space-y-4">
            <p class="text-sm text-slate-600 dark:text-slate-300">
                Komponen modal ini dibangun menggunakan kombinasi <strong>Tailwind CSS</strong>, <strong>Alpine.js</strong>, dan dialog transisi modern. Menutup saat klik di luar atau menekan tombol <kbd class="px-1.5 py-0.5 text-xs bg-slate-100 dark:bg-slate-800 rounded border border-slate-300 dark:border-slate-700">ESC</kbd>.
            </p>

            <x-input 
                label="Nama Aset / Catatan Cepat" 
                name="quick_note" 
                placeholder="Misal: Pengecekan mingguan UPS Data Center..." 
            />

            <div class="p-3 bg-brand-50 dark:bg-brand-950/40 rounded-xl border border-brand-200 dark:border-brand-800 text-xs text-brand-800 dark:text-brand-300">
                Data terintegrasi langsung dengan user session: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})
            </div>
        </div>

        <x-slot:footer>
            <x-button 
                variant="secondary" 
                size="sm" 
                x-on:click="$dispatch('close-modal', 'quick-action-modal')"
            >
                Batal
            </x-button>
            <x-button 
                variant="primary" 
                size="sm" 
                x-on:click="$dispatch('close-modal', 'quick-action-modal')"
            >
                Simpan & Tutup
            </x-button>
        </x-slot:footer>
    </x-modal>
</x-layouts.app>