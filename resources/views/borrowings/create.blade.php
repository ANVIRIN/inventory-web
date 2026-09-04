<x-layouts.app title="Permohonan Peminjaman Perangkat">
    <x-slot:header>
        <div>
            <nav class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('borrowings.index') }}" class="hover:text-brand-600 transition-colors">Peminjaman</a>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-medium">Permohonan Baru</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                Permohonan Peminjaman Aset TIK
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Stok perangkat akan dialokasikan sementara dan berkurang selama masa peminjaman aktif.
            </p>
        </div>
    </x-slot:header>

    <form action="{{ route('borrowings.store') }}" method="POST" class="max-w-3xl space-y-6">
        @csrf

        <x-card title="Data Peminjaman">
            <div class="space-y-4">
                <!-- Select Item -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Pilih Perangkat yang Dipinjam <span class="text-rose-500">*</span>
                    </label>
                    <select name="item_id" required class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:border-brand-500 focus:outline-none">
                        <option value="">-- Pilih Perangkat (Stok Tersedia) --</option>
                        @foreach ($items as $itm)
                            <option value="{{ $itm->id }}" {{ old('item_id', request('item_id')) == $itm->id ? 'selected' : '' }}>
                                {{ $itm->name }} [{{ $itm->item_code }}] &bull; Stok Tersedia: {{ $itm->quantity }} {{ $itm->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Borrower Name -->
                    <div>
                        <x-input 
                            label="Nama Peminjam / Penanggung Jawab" 
                            name="borrower" 
                            placeholder="Nama staf peminjam" 
                            required="true" 
                        />
                    </div>

                    <!-- Department / OPD -->
                    <div>
                        <x-input 
                            label="Instansi / Bagian / OPD" 
                            name="department" 
                            placeholder="Contoh: Bagian Protokol / Dispendukcapil" 
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Quantity -->
                    <div>
                        <x-input 
                            type="number" 
                            label="Jumlah Unit" 
                            name="quantity" 
                            value="1" 
                            min="1" 
                            required="true" 
                        />
                    </div>

                    <!-- Borrow Date -->
                    <div>
                        <x-input 
                            type="date" 
                            label="Tanggal Pinjam" 
                            name="borrow_date" 
                            value="{{ date('Y-m-d') }}" 
                            required="true" 
                        />
                    </div>

                    <!-- Expected Return Date -->
                    <div>
                        <x-input 
                            type="date" 
                            label="Batas Waktu Kembali" 
                            name="expected_return_date" 
                            value="{{ date('Y-m-d', strtotime('+7 days')) }}" 
                        />
                    </div>
                </div>

                <!-- Approved By -->
                <div>
                    <x-input 
                        label="Disetujui Oleh (Pejabat Berwenang TIK)" 
                        name="approved_by" 
                        placeholder="Contoh: Pratama Wicaksono, M.Kom" 
                    />
                </div>

                <!-- Notes / Purpose -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Tujuan / Keterangan Peminjaman
                    </label>
                    <textarea 
                        name="notes" 
                        rows="2" 
                        placeholder="Keperluan kegiatan, lokasi pemakaian, dan nomor kontak peminjam..."
                        class="w-full py-2.5 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:outline-none"
                    >{{ old('notes') }}</textarea>
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-3">
                    <x-button variant="secondary" :href="route('borrowings.index')">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Ajukan Peminjaman
                    </x-button>
                </div>
            </x-slot:footer>
        </x-card>
    </form>
</x-layouts.app>