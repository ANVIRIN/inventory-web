<x-layouts.app title="{{ $item->name }} - Detail Perangkat">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('items.index') }}" class="hover:text-brand-600 transition-colors">Perangkat TIK</a>
                    <span>/</span>
                    <span class="text-slate-800 dark:text-slate-200 font-mono font-medium">{{ $item->item_code }}</span>
                </nav>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $item->name }}
                    </h1>
                    @php
                    $statusVariant = match($item->status) {
                        'tersedia' => 'success',
                        'digunakan' => 'brand',
                        'dipinjam' => 'warning',
                        'disimpan' => 'gray',
                        default => 'danger',
                    };
                    $condVariant = match($item->condition) {
                        'baik' => 'success',
                        'rusak_ringan' => 'warning',
                        'rusak_berat', 'hilang' => 'danger',
                        default => 'info',
                    };
                    @endphp
                    <x-badge :variant="$statusVariant" size="sm" :dot="true">
                        {{ $item->status_label }}
                    </x-badge>
                    <x-badge :variant="$condVariant" size="sm">
                        Kondisi: {{ $item->condition_label }}
                    </x-badge>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-button variant="secondary" size="sm" :href="route('items.index')">
                    &larr; Kembali
                </x-button>
                <x-button variant="secondary" size="sm" :href="route('items.edit', $item)">
                    <x-slot:icon>
                        <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </x-slot:icon>
                    Ubah Aset
                </x-button>
                <x-button variant="primary" size="sm" :href="route('borrowings.create') . '?item_id=' . $item->id">
                    <x-slot:icon>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </x-slot:icon>
                    Pinjamkan
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <!-- Top Grid: Specs & QR/Media -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Left 2 Cols: Main Specifications -->
        <div class="lg:col-span-2 space-y-6">
            <x-card title="Spesifikasi & Informasi Aset">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-sm">
                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode Inventaris</span>
                        <span class="font-mono font-bold text-slate-900 dark:text-white">{{ $item->item_code }}</span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Kategori Perangkat</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $item->category->name ?? '-' }} ({{ $item->category->code ?? '-' }})
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Merk & Model</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $item->brand ?? '-' }} {{ $item->model ? '/ ' . $item->model : '' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Nomor Seri (S/N)</span>
                        <span class="font-mono text-slate-800 dark:text-slate-200 font-medium">
                            {{ $item->serial_number ?? 'Tidak Tertera' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Stok Fisik Tersedia</span>
                        <span class="font-bold text-lg text-slate-900 dark:text-white">
                            {{ $item->quantity }} <span class="text-sm font-normal text-slate-500">{{ $item->unit }}</span>
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Lokasi Ruangan Saat Ini</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200 flex items-center gap-1.5 mt-0.5">
                            <svg class="w-4 h-4 text-brand-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $item->location->full_location ?? ($item->location->name ?? 'Belum Ditentukan') }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Penanggung Jawab (PIC)</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $item->responsible_person ?? 'Bidang TIK Diskominfo' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal Perolehan</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $item->acquisition_date ? $item->acquisition_date->format('d F Y') : '-' }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Harga Perolehan</span>
                        <span class="font-semibold text-slate-900 dark:text-white">
                            {{ $item->formatted_price }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Sumber Anggaran / Dana</span>
                        <span class="font-medium text-slate-800 dark:text-slate-200">
                            {{ $item->source ?? 'APBD Kabupaten Sidoarjo' }}
                        </span>
                    </div>
                </div>

                @if ($item->specification)
                    <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Spesifikasi Teknis</span>
                        <div class="p-3 bg-slate-50 dark:bg-slate-950 rounded-lg text-xs font-mono text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line border border-slate-200 dark:border-slate-800">
                            {{ $item->specification }}
                        </div>
                    </div>
                @endif

                @if ($item->description)
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <span class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Catatan Tambahan</span>
                        <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                            {{ $item->description }}
                        </p>
                    </div>
                @endif
            </x-card>
        </div>

        <!-- Right 1 Col: Asset Label / QR & Quick Actions -->
        <div class="space-y-6">
            <!-- QR Code & Asset Tag Card -->
            <x-card title="Label Aset & Identifikasi">
                <div class="flex flex-col items-center justify-center p-4 text-center bg-slate-50 dark:bg-slate-950 rounded-xl border border-slate-200 dark:border-slate-800">
                    <!-- QR Code Generated SVG / Display -->
                    <div class="p-3 bg-white rounded-lg shadow-subtle border border-slate-200 mb-3">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(140)->generate($item->item_code) !!}
                    </div>

                    <span class="font-mono font-bold text-sm tracking-wider text-slate-900 dark:text-white">
                        {{ $item->item_code }}
                    </span>
                    <span class="text-[11px] text-slate-500 uppercase tracking-wider mt-0.5">
                        Diskominfo Kab. Sidoarjo
                    </span>
                    <span class="text-[10px] text-slate-400 mt-2 mb-3">
                        Pindai label QR ini untuk verifikasi aset inventaris
                    </span>

                    <!-- QR Actions: Print Label & Download -->
                    <div class="w-full flex items-center justify-center gap-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                        <a 
                            href="{{ route('items.print-label', $item) }}" 
                            target="_blank"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-600 hover:bg-brand-700 text-white shadow-xs transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Label
                        </a>
                        <a 
                            href="{{ route('items.download-qr', $item) }}"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Unduh SVG
                        </a>
                    </div>
                </div>

                @if ($item->image)
                    <div class="mt-4">
                        <span class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">Foto Dokumentasi Perangkat</span>
                        <div class="w-full aspect-video rounded-2xl overflow-hidden border border-slate-200/90 dark:border-white/10 shadow-bento bg-slate-100 dark:bg-slate-800">
                            <img 
                                src="{{ asset('storage/' . $item->image) }}" 
                                alt="{{ $item->name }}" 
                                class="w-full h-full object-cover rounded-2xl hover:scale-105 transition-transform duration-300"
                            >
                        </div>
                    </div>
                @endif
            </x-card>

            <!-- Quick Transaction Links -->
            <x-card title="Aksi Cepat Transaksi">
                <div class="space-y-2">
                    <x-button variant="secondary" size="sm" class="w-full justify-start text-xs" :href="route('incoming.create') . '?item_id=' . $item->id">
                        <x-slot:icon>
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </x-slot:icon>
                        Catat Pengadaan (Barang Masuk)
                    </x-button>

                    <x-button variant="secondary" size="sm" class="w-full justify-start text-xs" :href="route('outgoing.create') . '?item_id=' . $item->id">
                        <x-slot:icon>
                            <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                        </x-slot:icon>
                        Catat Distribusi (Barang Keluar)
                    </x-button>

                    <x-button variant="secondary" size="sm" class="w-full justify-start text-xs" :href="route('movements.create') . '?item_id=' . $item->id">
                        <x-slot:icon>
                            <svg class="w-4 h-4 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </x-slot:icon>
                        Mutasi Pindah Ruangan
                    </x-button>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Unified Chronological Timeline History -->
    <x-card title="Jejak Riwayat Aset (Unified Chronological Timeline)" subtitle="Kronologi menyeluruh pengadaan, mutasi ruang, peminjaman, dan distribusi aset ini">
        <div class="relative pl-6 border-l-2 border-slate-200 dark:border-slate-800 space-y-8 my-4">
            @forelse ($sortedTimeline as $event)
                <div class="relative group">
                    <!-- Dot Indicator on the Timeline Axis -->
                    @php
                    $dotColor = match($event['type']) {
                        'incoming' => 'bg-emerald-500 ring-emerald-100 dark:ring-emerald-950',
                        'outgoing' => 'bg-rose-500 ring-rose-100 dark:ring-rose-950',
                        'movement' => 'bg-sky-500 ring-sky-100 dark:ring-sky-950',
                        'borrowing' => 'bg-amber-500 ring-amber-100 dark:ring-amber-950',
                        default => 'bg-brand-500 ring-brand-100 dark:ring-brand-950',
                    };
                    @endphp
                    <div class="absolute -left-[31px] top-1 w-4 h-4 rounded-full {{ $dotColor }} ring-4 shadow-sm"></div>

                    <!-- Event Content Card -->
                    <div class="p-4 bg-slate-50/70 dark:bg-slate-950/60 rounded-xl border border-slate-200/80 dark:border-slate-800/80 transition-all hover:bg-slate-50 dark:hover:bg-slate-950">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1.5">
                            <div class="flex items-center gap-2">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                                    {{ $event['title'] }}
                                </h4>
                                <x-badge :variant="$event['badge_color']" size="xs">
                                    {{ $event['badge'] }}
                                </x-badge>
                            </div>
                            <span class="text-xs font-mono text-slate-400">
                                {{ \Carbon\Carbon::parse($event['date'])->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-2">
                            {{ $event['description'] }}
                        </p>

                        <div class="text-[11px] text-slate-400 dark:text-slate-500 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Pelaksana / Penanggung Jawab: <strong class="text-slate-600 dark:text-slate-300">{{ $event['actor'] }}</strong></span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 py-4">Belum ada riwayat tercatat untuk aset ini.</p>
            @endforelse
        </div>
    </x-card>
</x-layouts.app>