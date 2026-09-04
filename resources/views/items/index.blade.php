<x-layouts.app title="Data Perangkat TIK">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200 font-medium">Perangkat TIK</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Inventaris Perangkat TIK
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    Katalog lengkap perangkat keras, switch, server, PC, dan peripheral Diskominfo Sidoarjo.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <x-button variant="primary" :href="route('items.create')">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </x-slot:icon>
                    Tambah Perangkat
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Stat Badges Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 sm:gap-4 mb-6">
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Aset</p>
            <p class="text-xl font-bold text-slate-900 dark:text-white mt-1">{{ $summary['total'] }} Item</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Tersedia</p>
            <p class="text-xl font-bold text-emerald-600 mt-1">{{ $summary['available'] }} Item</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-brand-600 uppercase tracking-wider">Digunakan</p>
            <p class="text-xl font-bold text-brand-600 mt-1">{{ $summary['in_use'] }} Item</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Dipinjam</p>
            <p class="text-xl font-bold text-amber-600 mt-1">{{ $summary['borrowed'] }} Item</p>
        </div>
        <div class="bg-white dark:bg-slate-900 p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle col-span-2 sm:col-span-1">
            <p class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Perbaikan / Rusak</p>
            <p class="text-xl font-bold text-rose-600 mt-1">{{ $summary['maintenance'] }} Item</p>
        </div>
    </div>

    <!-- Filters & Search Bar Card -->
    <x-card class="mb-6">
        <form action="{{ route('items.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search Keyword -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Cari Perangkat</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Nama, kode aset, serial number, brand..."
                        class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >
                </div>
            </div>

            <!-- Category Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori</label>
                <select name="category_id" class="w-full py-2 px-3 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Location Filter -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Lokasi / Ruangan</label>
                <select name="location_id" class="w-full py-2 px-3 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Lokasi</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-end gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    Terapkan
                </x-button>
                @if (request()->hasAny(['search', 'category_id', 'location_id', 'condition', 'status']))
                    <x-button :href="route('items.index')" variant="ghost" size="sm" title="Reset Filter">
                        Reset
                    </x-button>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Items Table Card -->
    <x-card no-padding="true">
        <x-table 
            :headers="['Kode & Nama Perangkat', 'Kategori', 'Lokasi Saat Ini', 'Stok', 'Kondisi', 'Status', 'Aksi']"
            :empty="$items->isEmpty()"
            empty-message="Tidak ada data perangkat yang cocok dengan kriteria pencarian."
        >
            @foreach ($items as $item)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-5 py-3.5">
                        <a href="{{ route('items.show', $item) }}" class="font-semibold text-slate-900 dark:text-white hover:text-brand-600 transition-colors block leading-snug">
                            {{ $item->name }}
                        </a>
                        <div class="text-xs text-slate-500 dark:text-slate-400 font-mono mt-0.5">
                            {{ $item->item_code }} &bull; {{ $item->brand ?? '-' }} {{ $item->model ? '('.$item->model.')' : '' }}
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->category->name ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->location->name ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5 text-xs font-bold text-slate-900 dark:text-white whitespace-nowrap">
                        {{ $item->quantity }} <span class="font-normal text-slate-500">{{ $item->unit }}</span>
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
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            <a 
                                href="{{ route('items.show', $item) }}" 
                                class="p-1.5 rounded-lg text-slate-500 hover:text-brand-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                title="Lihat Spesifikasi & Timeline"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <a 
                                href="{{ route('items.print-label', $item) }}" 
                                target="_blank"
                                class="p-1.5 rounded-lg text-slate-500 hover:text-emerald-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                title="Cetak Label QR Inventaris"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                </svg>
                            </a>
                            <a 
                                href="{{ route('items.edit', $item) }}" 
                                class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                                title="Ubah Data"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini dari inventaris? Tindakan tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                    title="Hapus Aset"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$items" />
    </x-card>
</x-layouts.app>