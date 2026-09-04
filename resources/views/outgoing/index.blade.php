<x-layouts.app title="Transaksi Barang Keluar (Distribusi)">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200 font-medium">Barang Keluar</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Distribusi & Pengeluaran Barang
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    Riwayat alokasi dan pengeluaran perangkat TIK menuju dinas, kecamatan, atau pos layanan Pemkab Sidoarjo.
                </p>
            </div>

            <div>
                <x-button variant="warning" :href="route('outgoing.create')">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </x-slot:icon>
                    Catat Barang Keluar
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <x-stat-card 
            title="Total Transaksi Keluar" 
            :value="$stats['total_transactions'] . ' Kali'"
            color="brand"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card 
            title="Total Unit Didistribusi" 
            :value="$stats['total_quantity'] . ' Unit'"
            color="amber"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card 
            title="Distribusi Bulan Ini" 
            :value="$stats['this_month'] . ' Unit'"
            color="rose"
        >
            <x-slot:icon>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <!-- Filter Card -->
    <x-card class="mb-6">
        <form action="{{ route('outgoing.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Cari Transaksi</label>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Kode transaksi, tujuan, penerima, nama perangkat..."
                    class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Rentang Tanggal</label>
                <input 
                    type="date" 
                    name="date_from" 
                    value="{{ request('date_from') }}"
                    class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none"
                >
            </div>

            <div class="flex items-end gap-2">
                <x-button type="submit" variant="secondary" size="sm" class="w-full">
                    Filter
                </x-button>
                @if (request()->hasAny(['search', 'date_from', 'date_to']))
                    <x-button :href="route('outgoing.index')" variant="ghost" size="sm" title="Reset Filter">
                        Reset
                    </x-button>
                @endif
            </div>
        </form>
    </x-card>

    <!-- Table -->
    <x-card no-padding="true">
        <x-table 
            :headers="['Kode Transaksi & Tanggal', 'Perangkat TIK', 'Jumlah Keluar', 'Tujuan Distribusi', 'Penerima', 'Peruntukan / Keperluan', 'Aksi']"
            :empty="$outgoingItems->isEmpty()"
            empty-message="Belum ada data transaksi barang keluar."
        >
            @foreach ($outgoingItems as $item)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="font-mono font-bold text-xs text-amber-600 dark:text-amber-400 block">
                            {{ $item->transaction_code }}
                        </span>
                        <span class="text-[11px] text-slate-400">
                            {{ $item->transaction_date ? $item->transaction_date->format('d M Y') : '-' }}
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
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                            -{{ $item->quantity }} {{ $item->item->unit ?? 'unit' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs font-medium text-slate-800 dark:text-slate-200">
                        {{ $item->destination }}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->recipient }}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-500 dark:text-slate-400 max-w-xs truncate">
                        {{ $item->purpose ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <form action="{{ route('outgoing.destroy', $item) }}" method="POST" onsubmit="return confirm('PERINGATAN: Membatalkan pengeluaran ini akan MENGEMBALIKAN stok perangkat sebesar {{ $item->quantity }} unit. Lanjutkan?')">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit" 
                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                title="Batalkan & Kembalikan Stok"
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

        <x-pagination :paginator="$outgoingItems" />
    </x-card>
</x-layouts.app>