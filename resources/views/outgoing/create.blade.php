<x-layouts.app title="Catat Distribusi Barang Keluar">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('outgoing.index') }}" class="hover:text-brand-600 transition-colors">Barang Keluar</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Catat Distribusi</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Distribusi & Pengeluaran Barang
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Kuantitas yang dikeluarkan akan diverifikasi otomatis di backend agar stok fisik tidak bernilai negatif.
            </p>
        </div>
    </x-slot:header>

    <form action="{{ route('outgoing.store') }}" method="POST" class="max-w-4xl space-y-6">
        @csrf

        <x-card title="Formulir Pengeluaran / Alokasi Barang">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Select Item -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Pilih Perangkat TIK yang Dikeluarkan <span class="text-rose-500">*</span>
                    </label>
                    <select name="item_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Perangkat (Hanya yang Memiliki Stok) --</option>
                        @foreach ($items as $itm)
                            <option value="{{ $itm->id }}" {{ old('item_id', request('item_id')) == $itm->id ? 'selected' : '' }}>
                                {{ $itm->name }} [{{ $itm->item_code }}] &bull; Stok Tersedia: {{ $itm->quantity }} {{ $itm->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Quantity -->
                <div>
                    <x-input 
                        type="number" 
                        label="Jumlah Keluar (Kuantitas)" 
                        name="quantity" 
                        value="1" 
                        min="1" 
                        required="true"
                        hint="Jumlah unit yang akan dikurangi dari stok."
                    />
                </div>

                <!-- Transaction Date -->
                <div>
                    <x-input 
                        type="date" 
                        label="Tanggal Pengeluaran" 
                        name="transaction_date" 
                        value="{{ date('Y-m-d') }}" 
                        required="true"
                    />
                </div>

                <!-- Destination -->
                <div>
                    <x-input 
                        label="Instansi / Unit Tujuan" 
                        name="destination" 
                        placeholder="Contoh: Kantor Kecamatan Candi / Bidang Aptika" 
                        required="true"
                    />
                </div>

                <!-- Recipient -->
                <div>
                    <x-input 
                        label="Nama Penerima Barang" 
                        name="recipient" 
                        placeholder="Contoh: Tri Wahyudi, S.STP" 
                        required="true"
                    />
                </div>

                <!-- Purpose -->
                <div class="sm:col-span-2">
                    <x-input 
                        label="Keperluan / Peruntukan Barang" 
                        name="purpose" 
                        placeholder="Contoh: Penunjang layanan cetak KK/KTP di loket kecamatan" 
                    />
                </div>

                <!-- Approved By -->
                <div>
                    <x-input 
                        label="Disetujui Oleh (Pejabat Berwenang)" 
                        name="approved_by" 
                        placeholder="Contoh: Kepala Bidang TIK Diskominfo" 
                    />
                </div>

                <!-- Issued By -->
                <div>
                    <x-input 
                        label="Diserahkan Oleh (Petugas Gudang)" 
                        name="issued_by" 
                        value="{{ auth()->user()->name }}"
                    />
                </div>

                <!-- Notes -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Catatan Tambahan / Nomor Berita Acara
                    </label>
                    <textarea 
                        name="notes" 
                        rows="2" 
                        placeholder="Nomor Berita Acara Serah Terima (BAST) atau keterangan fisik barang..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('outgoing.index')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="warning">
                        Alokasikan & Kurangi Stok
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>