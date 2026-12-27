<x-layouts.app title="Ubah Perangkat - {{ $item->name }}">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('items.index') }}" class="hover:text-brand-600 transition-colors">Perangkat TIK</a>
                <span>/</span>
                <a href="{{ route('items.show', $item) }}" class="hover:text-brand-600 transition-colors font-mono">{{ $item->item_code }}</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Ubah Data</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Ubah Perangkat: {{ $item->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5 font-mono">
                Kode Aset: {{ $item->item_code }}
            </p>
        </div>
    </x-slot:header>

    <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Section 1: Identitas Aset -->
        <x-card title="1. Identitas & Klasifikasi Perangkat">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <x-input 
                        label="Nama Perangkat / Aset" 
                        name="name" 
                        value="{{ old('name', $item->name) }}"
                        required="true"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Kategori Perangkat <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input 
                        label="Merk / Brand" 
                        name="brand" 
                        value="{{ old('brand', $item->brand) }}"
                    />
                </div>

                <div>
                    <x-input 
                        label="Model / Tipe" 
                        name="model" 
                        value="{{ old('model', $item->model) }}"
                    />
                </div>

                <div>
                    <x-input 
                        label="Nomor Seri / S/N" 
                        name="serial_number" 
                        value="{{ old('serial_number', $item->serial_number) }}"
                    />
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <x-input 
                        label="Kode Aset / Item Code" 
                        name="item_code" 
                        value="{{ old('item_code', $item->item_code) }}"
                        hint="Kode identifikasi unik perangkat dalam inventaris Diskominfo Sidoarjo."
                    />
                </div>
            </div>
        </x-card>

        <!-- Section 2: Kuantitas, Kondisi, Status & Lokasi -->
        <x-card title="2. Kuantitas, Lokasi & Kondisi Fisik">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <x-input 
                        type="number" 
                        label="Jumlah Stok Fisik" 
                        name="quantity" 
                        value="{{ old('quantity', $item->quantity) }}" 
                        min="0"
                        required="true"
                    />
                </div>

                <div>
                    <x-input 
                        label="Satuan" 
                        name="unit" 
                        value="{{ old('unit', $item->unit) }}" 
                        required="true"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Kondisi Fisik <span class="text-rose-500">*</span>
                    </label>
                    <select name="condition" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="baik" {{ old('condition', $item->condition) === 'baik' ? 'selected' : '' }}>Baik (Normal)</option>
                        <option value="rusak_ringan" {{ old('condition', $item->condition) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ old('condition', $item->condition) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                        <option value="dalam_perbaikan" {{ old('condition', $item->condition) === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Servis</option>
                        <option value="hilang" {{ old('condition', $item->condition) === 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Status Inventaris <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="tersedia" {{ old('status', $item->status) === 'tersedia' ? 'selected' : '' }}>Tersedia (Ready Stock)</option>
                        <option value="digunakan" {{ old('status', $item->status) === 'digunakan' ? 'selected' : '' }}>Digunakan / Terpasang</option>
                        <option value="dipinjam" {{ old('status', $item->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="disimpan" {{ old('status', $item->status) === 'disimpan' ? 'selected' : '' }}>Disimpan di Gudang</option>
                        <option value="dikeluarkan" {{ old('status', $item->status) === 'dikeluarkan' ? 'selected' : '' }}>Dikeluarkan / Didistribusi</option>
                        <option value="tidak_aktif" {{ old('status', $item->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif / Non-Aktif</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Lokasi / Ruangan Penempatan
                    </label>
                    <select name="location_id" class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id', $item->location_id) == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->building ?? 'Utama' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input 
                        label="Penanggung Jawab / Pemegang Aset" 
                        name="responsible_person" 
                        value="{{ old('responsible_person', $item->responsible_person) }}"
                    />
                </div>
            </div>
        </x-card>

        <!-- Section 3: Pengadaan & Finansial -->
        <x-card title="3. Informasi Pengadaan & Finansial">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <x-input 
                        type="date" 
                        label="Tanggal Perolehan" 
                        name="acquisition_date" 
                        value="{{ old('acquisition_date', $item->acquisition_date?->format('Y-m-d')) }}"
                    />
                </div>

                <div>
                    <x-input 
                        type="number" 
                        step="0.01" 
                        label="Harga Perolehan (Rp)" 
                        name="acquisition_price" 
                        value="{{ old('acquisition_price', (float) $item->acquisition_price) }}"
                    />
                </div>

                <div>
                    <x-input 
                        label="Sumber Perolehan / Anggaran" 
                        name="source" 
                        value="{{ old('source', $item->source) }}"
                    />
                </div>
            </div>
        </x-card>

        <!-- Section 4: Spesifikasi & Foto -->
        <x-card title="4. Spesifikasi Teknis & Dokumentasi">
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Spesifikasi Teknis Lengkap
                    </label>
                    <textarea 
                        name="specification" 
                        rows="3" 
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('specification', $item->specification) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Keterangan Tambahan / Catatan Khusus
                    </label>
                    <textarea 
                        name="description" 
                        rows="2" 
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('description', $item->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Perbarui Foto / Dokumentasi (Opsional)
                    </label>
                    @if ($item->image)
                        <div class="mb-3 flex items-center gap-4 p-3 rounded-2xl bg-slate-50/80 dark:bg-white/[0.02] border border-slate-200/80 dark:border-white/5">
                            <div class="w-20 h-20 rounded-2xl overflow-hidden border border-slate-200/90 dark:border-white/10 shadow-2xs shrink-0">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Current image" class="w-full h-full object-cover rounded-2xl">
                            </div>
                            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Foto perangkat saat ini. Pilih berkas baru di bawah jika ingin mengganti.</span>
                        </div>
                    @endif
                    <input 
                        type="file" 
                        name="image_file" 
                        accept="image/*"
                        class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-500/10 file:text-brand-700 hover:file:bg-brand-500/20 dark:file:bg-brand-500/20 dark:file:text-brand-300 transition-colors"
                    >
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('items.show', $item)">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Perbarui Data Aset
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>