<x-layouts.app title="Peminjaman Perangkat TIK">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200 font-medium">Peminjaman Perangkat</span>
                </nav>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Peminjaman & Pengembalian Aset TIK
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    Monitoring peminjaman perangkat bergerak (laptop, proyektor, switch lapangan) antar OPD Pemkab Sidoarjo.
                </p>
            </div>

            <div>
                <x-button variant="primary" :href="route('borrowings.create')">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </x-slot:icon>
                    Ajukan Peminjaman
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Peminjaman</p>
            <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $stats['total'] }} Kasus</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider">Sedang Dipinjam</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['active'] }} Unit</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider">Terlambat (Overdue)</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['overdue'] }} Kasus</p>
        </div>

        <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800 shadow-subtle">
            <p class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider">Selesai Kembali</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['returned'] }} Kasus</p>
        </div>
    </div>

    <!-- Filter & Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <!-- Status Tabs -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-200/70 dark:bg-slate-800/80 rounded-xl text-xs font-medium self-start">
            <a 
                href="{{ route('borrowings.index', ['status' => 'all', 'search' => request('search')]) }}"
                class="px-3 py-1.5 rounded-lg transition-colors {{ $statusTab === 'all' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
            >
                Semua ({{ $stats['total'] }})
            </a>
            <a 
                href="{{ route('borrowings.index', ['status' => 'borrowed', 'search' => request('search')]) }}"
                class="px-3 py-1.5 rounded-lg transition-colors {{ $statusTab === 'borrowed' ? 'bg-white dark:bg-slate-900 text-amber-600 dark:text-amber-400 shadow-xs font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
            >
                Dipinjam ({{ $stats['active'] }})
            </a>
            <a 
                href="{{ route('borrowings.index', ['status' => 'overdue', 'search' => request('search')]) }}"
                class="px-3 py-1.5 rounded-lg transition-colors {{ $statusTab === 'overdue' ? 'bg-white dark:bg-slate-900 text-rose-600 dark:text-rose-400 shadow-xs font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
            >
                Jatuh Tempo ({{ $stats['overdue'] }})
            </a>
            <a 
                href="{{ route('borrowings.index', ['status' => 'returned', 'search' => request('search')]) }}"
                class="px-3 py-1.5 rounded-lg transition-colors {{ $statusTab === 'returned' ? 'bg-white dark:bg-slate-900 text-emerald-600 dark:text-emerald-400 shadow-xs font-semibold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
            >
                Dikembalikan ({{ $stats['returned'] }})
            </a>
        </div>

        <!-- Search Form -->
        <form action="{{ route('borrowings.index') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $statusTab }}">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Peminjam, instansi, kode..."
                class="px-3 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
            >
            <x-button type="submit" variant="secondary" size="xs">
                Cari
            </x-button>
        </form>
    </div>

    <!-- Borrowings Table -->
    <x-card no-padding="true">
        <x-table 
            :headers="['No. Peminjaman', 'Peminjam & Instansi', 'Perangkat TIK', 'Qty', 'Tgl Pinjam', 'Batas Waktu', 'Status', 'Aksi']"
            :empty="$borrowings->isEmpty()"
            empty-message="Tidak ada data peminjaman yang sesuai dengan filter."
        >
            @foreach ($borrowings as $item)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                    <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs font-bold text-slate-900 dark:text-white">
                        {{ $item->borrowing_code }}
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-slate-900 dark:text-white text-xs">
                            {{ $item->borrower }}
                        </div>
                        <div class="text-[11px] text-slate-500 truncate max-w-xs">
                            {{ $item->department ?? 'Diskominfo Sidoarjo' }}
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <a href="{{ route('items.show', $item->item_id) }}" class="font-semibold text-slate-900 dark:text-white hover:text-brand-600 transition-colors text-xs block">
                            {{ $item->item->name ?? '-' }}
                        </a>
                        <span class="text-[11px] text-slate-400 font-mono">
                            {{ $item->item->item_code ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-xs font-bold text-slate-900 dark:text-white">
                        {{ $item->quantity }} {{ $item->item->unit ?? 'unit' }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-300">
                        {{ $item->borrow_date ? $item->borrow_date->format('d/m/Y') : '-' }}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap text-xs">
                        @if ($item->status === 'returned')
                            <span class="text-emerald-600 font-medium">Kembali: {{ $item->return_date ? $item->return_date->format('d/m/Y') : '-' }}</span>
                        @else
                            <span class="{{ $item->status === 'overdue' ? 'text-rose-600 font-bold' : 'text-slate-600 dark:text-slate-300 font-medium' }}">
                                {{ $item->expected_return_date ? $item->expected_return_date->format('d/m/Y') : '-' }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        @php
                        $stVar = match($item->status) {
                            'borrowed' => 'warning',
                            'overdue' => 'danger',
                            'returned' => 'success',
                            'cancelled' => 'gray',
                            default => 'info',
                        };
                        @endphp
                        <x-badge :variant="$stVar" size="xs" :dot="true">
                            {{ $item->status_label }}
                        </x-badge>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            @if (in_array($item->status, ['borrowed', 'overdue']))
                                <!-- Return Action Button -->
                                <form action="{{ route('borrowings.return', $item) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian perangkat: Stok sebesar {{ $item->quantity }} unit akan dikembalikan ke inventaris fisik. Lanjutkan?')">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="px-2 py-1 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300 transition-colors"
                                        title="Kembalikan Aset Fisik"
                                    >
                                        Kembalikan
                                    </button>
                                </form>

                                <!-- Cancel Action Button -->
                                <form action="{{ route('borrowings.cancel', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda ingin membatalkan peminjaman ini?')">
                                    @csrf
                                    <button 
                                        type="submit" 
                                        class="p-1 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition-colors"
                                        title="Batalkan Peminjaman"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Selesai</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <x-pagination :paginator="$borrowings" />
    </x-card>
</x-layouts.app>