<x-layouts.app title="Registrasi Perangkat TIK">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('items.index') }}" class="hover:text-brand-600 transition-colors">Perangkat TIK</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Tambah Baru</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Registrasi Perangkat TIK Baru
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Tambahkan data aset teknologi informasi baru ke dalam database inventaris Diskominfo.
            </p>
        </div>
    </x-slot:header>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Section 1: Identitas Aset -->
        <x-card title="1. Identitas & Klasifikasi Perangkat">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <x-input 
                        label="Nama Perangkat / Aset" 
                        name="name" 
                        placeholder="Contoh: Cisco Catalyst 2960X Gigabit Switch 48-PoE" 
                        required="true"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Kategori Perangkat <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }} ({{ $cat->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input 
                        label="Merk / Brand" 
                        name="brand" 
                        placeholder="Contoh: Cisco, MikroTik, Dell, Lenovo" 
                    />
                </div>

                <div>
                    <x-input 
                        label="Model / Tipe" 
                        name="model" 
                        placeholder="Contoh: WS-C2960X-48FPS-L" 
                    />
                </div>

                <div>
                    <x-input 
                        label="Nomor Seri / S/N" 
                        name="serial_number" 
                        placeholder="Contoh: FCW2145L09B" 
                    />
                </div>

                <div class="sm:col-span-2 lg:col-span-3">
                    <x-input 
                        label="Kode Aset / Item Code (Opsional)" 
                        name="item_code" 
                        placeholder="Kosongkan untuk auto-generate sistem (misal: TIK-NET-2026-xxxx)"
                        hint="Jika dikosongkan, sistem otomatis membuat kode unik terstandarisasi."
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
                        value="1" 
                        min="0"
                        required="true"
                    />
                </div>

                <div>
                    <x-input 
                        label="Satuan" 
                        name="unit" 
                        value="unit" 
                        placeholder="unit, buah, set, rol"
                        required="true"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Kondisi Fisik <span class="text-rose-500">*</span>
                    </label>
                    <select name="condition" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="baik" {{ old('condition', 'baik') === 'baik' ? 'selected' : '' }}>Baik (Normal)</option>
                        <option value="rusak_ringan" {{ old('condition') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="rusak_berat" {{ old('condition') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                        <option value="dalam_perbaikan" {{ old('condition') === 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan / Servis</option>
                        <option value="hilang" {{ old('condition') === 'hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Status Inventaris <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="tersedia" {{ old('status', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Tersedia (Ready Stock)</option>
                        <option value="digunakan" {{ old('status') === 'digunakan' ? 'selected' : '' }}>Digunakan / Terpasang</option>
                        <option value="dipinjam" {{ old('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="disimpan" {{ old('status') === 'disimpan' ? 'selected' : '' }}>Disimpan di Gudang</option>
                        <option value="dikeluarkan" {{ old('status') === 'dikeluarkan' ? 'selected' : '' }}>Dikeluarkan / Didistribusi</option>
                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif / Non-Aktif</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Lokasi / Ruangan Penempatan
                    </label>
                    <select name="location_id" class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->building ?? 'Utama' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input 
                        label="Penanggung Jawab / Pemegang Aset" 
                        name="responsible_person" 
                        placeholder="Contoh: Ahmad Fauzi, S.Kom (Staf Jaringan)" 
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
                        value="{{ date('Y-m-d') }}"
                    />
                </div>

                <div>
                    <x-input 
                        type="number" 
                        step="0.01" 
                        label="Harga Perolehan (Rp)" 
                        name="acquisition_price" 
                        placeholder="Contoh: 17500000" 
                        hint="Format angka tanpa titik atau koma"
                    />
                </div>

                <div>
                    <x-input 
                        label="Sumber Perolehan / Anggaran" 
                        name="source" 
                        placeholder="Contoh: APBD Kabupaten Sidoarjo 2024" 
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
                        placeholder="Detail CPU, RAM, Port, Throughput, Kapasitas Storage, Lisensi, dll..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('specification') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Keterangan Tambahan / Catatan Khusus
                    </label>
                    <textarea 
                        name="description" 
                        rows="2" 
                        placeholder="Catatan instalasi, nomor rak server, atau konfigurasi penting..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Foto / Dokumentasi Fisik Perangkat (Maks. 2MB)
                    </label>
                    <input 
                        type="file" 
                        name="image_file" 
                        accept="image/*"
                        class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-slate-800 dark:file:text-slate-200"
                    >
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('items.index')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Perangkat
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>