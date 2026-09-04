<x-layouts.app title="Catat Pengadaan Barang Masuk">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('incoming.index') }}" class="hover:text-brand-600 transition-colors">Barang Masuk</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Catat Pengadaan</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Penerimaan Pengadaan Barang Masuk
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Kuantitas yang dicatat di sini akan otomatis menambah stok fisik perangkat terkait di database.
            </p>
        </div>
    </x-slot:header>

    <form action="{{ route('incoming.store') }}" method="POST" class="max-w-4xl space-y-6">
        @csrf

        <x-card title="Formulir Penerimaan Barang">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Select Item -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Pilih Perangkat TIK <span class="text-rose-500">*</span>
                    </label>
                    <select name="item_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Perangkat yang Diterima --</option>
                        @foreach ($items as $itm)
                            <option value="{{ $itm->id }}" {{ old('item_id', request('item_id')) == $itm->id ? 'selected' : '' }}>
                                {{ $itm->name }} [{{ $itm->item_code }}] &bull; Stok Saat Ini: {{ $itm->quantity }} {{ $itm->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div>
                    <x-input 
                        type="number" 
                        label="Jumlah Masuk (Kuantitas)" 
                        name="quantity" 
                        value="1" 
                        min="1" 
                        required="true"
                        hint="Jumlah unit yang akan ditambahkan ke stok."
                    />
                </div>

                <!-- Transaction Date -->
                <div>
                    <x-input 
                        type="date" 
                        label="Tanggal Penerimaan" 
                        name="transaction_date" 
                        value="{{ date('Y-m-d') }}" 
                        required="true"
                    />
                </div>

                <!-- Supplier -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Penyedia / Vendor Rekanan
                    </label>
                    <select name="supplier_id" class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Tanpa Vendor / Pengadaan Internal --</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Source of Fund -->
                <div>
                    <x-input 
                        label="Sumber Anggaran" 
                        name="source" 
                        placeholder="Contoh: APBD Sidoarjo TA 2026" 
                    />
                </div>

                <!-- Purchase Order -->
                <div>
                    <x-input 
                        label="Nomor Pesanan (PO / SPK)" 
                        name="purchase_order" 
                        placeholder="Contoh: PO/TIK/09/2026/012" 
                    />
                </div>

                <!-- Invoice Number -->
                <div>
                    <x-input 
                        label="Nomor Faktur / Invoice" 
                        name="invoice_number" 
                        placeholder="Contoh: INV-2026-09-082" 
                    />
                </div>

                <!-- Received By -->
                <div class="sm:col-span-2">
                    <x-input 
                        label="Diterima Oleh (Nama Petugas / Panitia Penerima Hasil Pekerjaan)" 
                        name="received_by" 
                        value="{{ auth()->user()->name }}"
                        placeholder="Nama staf pemeriksa barang" 
                    />
                </div>

                <!-- Notes -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Catatan Pemeriksaan / Berita Acara
                    </label>
                    <textarea 
                        name="notes" 
                        rows="2" 
                        placeholder="Kondisi kelengkapan barang, nomor segel kemasan, atau catatan spesifikasi..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('incoming.index')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="success">
                        Simpan & Tambah Stok
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>