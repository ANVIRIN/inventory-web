<x-layouts.app>
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Lokasi & Ruangan</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Lokasi & Ruangan Perangkat
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Struktur penempatan fisik aset TIK di seluruh lingkungan Diskominfo Kabupaten Sidoarjo.
                </p>
            </div>

            <div>
                <x-button href="{{ route('locations.create') }}" variant="primary">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Lokasi
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6">
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-stat-card 
                title="Total Lokasi / Ruangan" 
                :value="$stats['total']" 
                variant="brand"
            >
                <x-slot:icon>
                    <svg class="w-6 h-6 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Gedung / Fasilitas Aktif" 
                :value="$stats['total_buildings']" 
                variant="sky"
            >
                <x-slot:icon>
                    <svg class="w-6 h-6 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <!-- Search Box -->
        <x-card>
            <form action="{{ route('locations.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nama lokasi, gedung, lantai, atau ruangan..."
                        class="w-full pl-10 pr-4 py-2 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"
                    />
                </div>
                <div class="flex items-center gap-2">
                    <x-button type="submit" variant="secondary">Cari</x-button>
                    @if(request('search'))
                        <x-button href="{{ route('locations.index') }}" variant="ghost">Reset</x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <!-- Locations Table -->
        <x-card :padded="false">
            <x-table>
                <x-slot:header>
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Lokasi / Ruangan</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Gedung</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Lantai / Ruang</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Perangkat Aktif</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </x-slot:header>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($locations as $index => $location)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 dark:text-slate-400">
                                {{ $locations->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-sm text-slate-900 dark:text-white">
                                    {{ $location->name }}
                                </div>
                                @if($location->description)
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-xs">
                                        {{ $location->description }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                {{ $location->building ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                @if($location->floor || $location->room)
                                    <span>Lt. {{ $location->floor ?? '-' }}</span> &bull; 
                                    <span>Ruang {{ $location->room ?? '-' }}</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <x-badge :variant="$location->items_count > 0 ? 'brand' : 'gray'" size="sm">
                                    {{ $location->items_count }} Perangkat
                                </x-badge>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <x-button href="{{ route('locations.edit', $location) }}" variant="secondary" size="xs">
                                        Edit
                                    </x-button>

                                    @if ($location->items_count == 0 && $location->movements_from_count == 0 && $location->movements_to_count == 0)
                                        <form action="{{ route('locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lokasi {{ $location->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button type="submit" variant="danger" size="xs">
                                                Hapus
                                            </x-button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 dark:text-slate-500 italic" title="Terkunci karena memiliki data perangkat tersimpan atau riwayat mutasi">
                                            Terkunci
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400 text-sm">
                                Belum ada data lokasi atau ruangan yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table>

            <!-- Pagination -->
            @if ($locations->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                    <x-pagination :paginator="$locations" />
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>