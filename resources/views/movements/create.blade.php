<x-layouts.app title="Catat Mutasi Lokasi Ruangan">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('movements.index') }}" class="hover:text-brand-600 transition-colors">Mutasi Ruangan</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Formulir Mutasi</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Mutasi Perangkat Antar Ruangan
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Perpindahan lokasi perangkat akan memperbarui posisi fisik aktif aset di sistem inventaris.
            </p>
        </div>
    </x-slot:header>

    <form 
        action="{{ route('movements.store') }}" 
        method="POST" 
        class="max-w-3xl space-y-6"
        x-data="{
            selectedItemId: '{{ old('item_id', request('item_id')) }}',
            items: {{ Js::from($items) }},
            currentLocationId: '',
            currentLocationName: 'Pilih perangkat terlebih dahulu',
            updateOriginLocation() {
                const found = this.items.find(i => i.id == this.selectedItemId);
                if (found && found.location) {
                    this.currentLocationId = found.location.id;
                    this.currentLocationName = found.location.name + (found.location.building ? ' (' + found.location.building + ')' : '');
                } else {
                    this.currentLocationId = '';
                    this.currentLocationName = found ? 'Gudang / Belum ada lokasi' : 'Pilih perangkat terlebih dahulu';
                }
            },
            init() {
                if (this.selectedItemId) {
                    this.updateOriginLocation();
                }
            }
        }"
    >
        @csrf

        <x-card title="Data Perpindahan Lokasi">
            <div class="space-y-4">
                <!-- Select Item -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Pilih Perangkat yang Dimutasi <span class="text-rose-500">*</span>
                    </label>
                    <select 
                        name="item_id" 
                        x-model="selectedItemId"
                        x-on:change="updateOriginLocation()"
                        required 
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none"
                    >
                        <option value="">-- Pilih Perangkat TIK --</option>
                        @foreach ($items as $itm)
                            <option value="{{ $itm->id }}">
                                {{ $itm->name }} [{{ $itm->item_code }}] &bull; Stok: {{ $itm->quantity }} {{ $itm->unit }} ({{ $itm->location->name ?? 'Tanpa Lokasi' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Origin Location (Readonly / Auto-filled) -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Lokasi Asal Saat Ini
                        </label>
                        <input type="hidden" name="from_location_id" :value="currentLocationId">
                        <div class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 text-slate-700 dark:text-slate-300 font-medium">
                            <span x-text="currentLocationName"></span>
                        </div>
                    </div>

                    <!-- Destination Location -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                            Ruangan / Lokasi Tujuan <span class="text-rose-500">*</span>
                        </label>
                        <select name="to_location_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                            <option value="">-- Pilih Ruangan Tujuan --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('to_location_id') == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }} ({{ $loc->building ?? 'Gedung Utama' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Quantity -->
                    <div>
                        <x-input 
                            type="number" 
                            label="Jumlah Unit yang Dimutasi" 
                            name="quantity" 
                            value="1" 
                            min="1" 
                            required="true" 
                        />
                    </div>

                    <!-- Movement Date -->
                    <div>
                        <x-input 
                            type="date" 
                            label="Tanggal Mutasi" 
                            name="movement_date" 
                            value="{{ date('Y-m-d') }}" 
                            required="true" 
                        />
                    </div>
                </div>

                <!-- Reference Number -->
                <div>
                    <x-input 
                        label="Nomor Referensi Mutasi (Opsional)" 
                        name="reference_number" 
                        placeholder="Kosongkan untuk auto-generate: MUT-YYYYMMDD-xxxx"
                    />
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Alasan & Catatan Mutasi
                    </label>
                    <textarea 
                        name="notes" 
                        rows="2" 
                        placeholder="Misal: Penambahan rack server di Data Center atau rolling PC staf..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('movements.index')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Proses Mutasi Lokasi
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>