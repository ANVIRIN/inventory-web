<x-layouts.app title="Mutasi Antar Ruangan">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200 font-medium">Mutasi Ruangan</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Mutasi & Perpindahan Lokasi
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    Pencatatan perpindahan fisik perangkat TIK antar ruangan, gedung, dan rack server Diskominfo Sidoarjo.
                </p>
            </div>

            <div>
                <x-button variant="primary" :href="route('movements.create')">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </x-slot:icon>
                    Catat Mutasi Baru
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <x-stat-card 
            title="Total Pergerakan Mutasi" 
            :value="$stats['total_movements'] . ' Kali'"
            color="brand"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card 
            title="Total Unit Dipindahkan" 
            :value="$stats['total_units'] . ' Unit'"
            color="purple"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <!-- Filter -->
    <x-card class="mb-6">
        <form action="{{ route('movements.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Cari Mutasi</label>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="No referensi, catatan, nama perangkat..."
                    class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Filter Ruangan Terkait</label>
                <select name="location_id" class="w-full py-2 px-3 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                    <option value="">Semua Ruangan</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    Terapkan
                </x-button>
                @if (request()->hasAny(['search', 'location_id']))
                    <x-button :href="route('movements.index')" variant="ghost" size="sm" title="Reset Filter">
                        Reset
                    </x-button>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Table -->
    <x-card no-padding="true">
        <x-table 
            :headers="['No. Referensi & Tanggal', 'Perangkat TIK', 'Jumlah', 'Dari Ruangan', 'Menuju Ruangan', 'Petugas', 'Aksi']"
            :empty="$movements->isEmpty()"
            empty-message="Belum ada riwayat mutasi antar ruangan."
        >
            @foreach ($movements as $item)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="font-mono font-bold text-xs text-sky-600 dark:text-sky-400 block">
                            {{ $item->reference_number }}
                        </span>
                        <span class="text-[11px] text-slate-400">
                            {{ $item->movement_date ? $item->movement_date->format('d M Y') : '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="{{ route('items.show', $item->item_id) }}" class="font-semibold text-slate-900 dark:text-white hover:text-brand-600 transition-colors block">
                            {{ $item->item->name ?? '-' }}
                        </a>
                        <span class="text-xs text-slate-500 font-mono">
                            {{ $item->item->item_code ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-sky-50 text-sky-700 dark:bg-sky-950/50 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                            {{ $item->quantity }} {{ $item->item->unit ?? 'unit' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->fromLocation->name ?? 'Gudang / Aset Awal' }}
                    </td>
                    <td class="px-5 py-3.5 text-xs font-semibold text-brand-600 dark:text-brand-400">
                        {{ $item->toLocation->name ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->user->name ?? 'Administrator TIK' }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <form action="{{ route('movements.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda ingin membatalkan mutasi ini dan mengembalikan lokasi aset ke semula?')">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                title="Batalkan Mutasi"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$movements" />
    </x-card>
</x-layouts.app>