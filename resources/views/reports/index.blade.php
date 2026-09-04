<x-layouts.app title="Pusat Laporan & Rekapitulasi TIK">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Laporan & Rekapitulasi</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Pusat Laporan & Rekapitulasi TIK
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Pusat pembuatan dokumen resmi audit, inventaris, sirkulasi pengadaan, dan peminjaman Diskominfo Sidoarjo.
                </p>
            </div>

            <!-- Export Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                <x-button 
                    href="{{ route('reports.print', request()->query()) }}" 
                    target="_blank"
                    variant="secondary" 
                    size="sm"
                >
                    <svg class="w-4 h-4 mr-1.5 text-slate-600 dark:text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Dokumen
                </x-button>

                <x-button 
                    href="{{ route('reports.export.excel', request()->query()) }}" 
                    variant="secondary" 
                    size="sm"
                >
                    <svg class="w-4 h-4 mr-1.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </x-button>

                <x-button 
                    href="{{ route('reports.export.pdf', request()->query()) }}" 
                    variant="primary" 
                    size="sm"
                >
                    <svg class="w-4 h-4 mr-1.5 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    Export PDF Resmi
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6">
        @php
            $currentType = $filters['type'] ?? 'inventory';
        @endphp
        <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200 dark:border-slate-800 scrollbar-none">
            <a href="{{ route('reports.index', array_merge(request()->query(), ['type' => 'inventory'])) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $currentType === 'inventory' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' }}">
                Stok Inventaris Aset
            </a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['type' => 'incoming'])) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $currentType === 'incoming' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' }}">
                Pengadaan Barang Masuk (IN)
            </a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['type' => 'outgoing'])) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $currentType === 'outgoing' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' }}">
                Distribusi Barang Keluar (OUT)
            </a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['type' => 'borrowing'])) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $currentType === 'borrowing' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' }}">
                Peminjaman & Pengembalian
            </a>
            <a href="{{ route('reports.index', array_merge(request()->query(), ['type' => 'maintenance'])) }}" class="px-4 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors {{ $currentType === 'maintenance' ? 'bg-brand-600 text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800' }}">
                Perangkat Rusak & Servis
            </a>
        </div>
        <!-- 2. Multi-Variable Filter Bar -->
        <x-card>
            <form action="{{ route('reports.index') }}" method="GET" class="space-y-4">
                <input type="hidden" name="type" value="{{ $currentType }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kategori Perangkat</label>
                        <select name="category_id" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ $cat->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    @if (in_array($currentType, ['inventory', 'maintenance']))
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Lokasi / Ruangan</label>
                            <select name="location_id" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500">
                                <option value="">Semua Lokasi</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if ($currentType === 'incoming')
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Rekanan / Vendor</label>
                            <select name="supplier_id" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500">
                                <option value="">Semua Vendor</option>
                                @foreach ($suppliers as $sup)
                                    <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    @if (in_array($currentType, ['inventory', 'borrowing']))
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Status Perangkat</label>
                            <select name="status" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500">
                                <option value="">Semua Status</option>
                                @if ($currentType === 'borrowing')
                                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Sudah Kembali</option>
                                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat (Overdue)</option>
                                @else
                                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="digunakan" {{ request('status') == 'digunakan' ? 'selected' : '' }}>Digunakan</option>
                                    <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="disimpan" {{ request('status') == 'disimpan' ? 'selected' : '' }}>Disimpan</option>
                                    <option value="dikeluarkan" {{ request('status') == 'dikeluarkan' ? 'selected' : '' }}>Dikeluarkan</option>
                                @endif
                            </select>
                        </div>
                    @endif

                    @if (in_array($currentType, ['inventory', 'maintenance']))
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kondisi Fisik</label>
                            <select name="condition" class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500">
                                <option value="">Semua Kondisi</option>
                                <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="rusak_ringan" {{ request('condition') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="rusak_berat" {{ request('condition') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                <option value="dalam_perbaikan" {{ request('condition') == 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                                <option value="hilang" {{ request('condition') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                            </select>
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pencarian Kata Kunci</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama, nomor seri..." class="w-full px-3 py-2 text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-800 dark:text-slate-200 focus:outline-none focus:border-brand-500" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <x-button href="{{ route('reports.index', ['type' => $currentType]) }}" variant="ghost" size="sm">Reset</x-button>
                    <x-button type="submit" variant="primary" size="sm">Terapkan Filter</x-button>
                </div>
            </form>
        </x-card>

        <!-- 3. Dynamic Executive Summary KPI -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Baris Catatan</span>
                <p class="text-xl font-bold text-slate-900 dark:text-white mt-1">{{ $report['summary']['total_records'] }} Data</p>
            </div>
            <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Volume Fisik</span>
                <p class="text-xl font-bold text-brand-600 dark:text-brand-400 mt-1">{{ $report['summary']['total_units'] }} Unit</p>
            </div>
            @if ($currentType === 'inventory')
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Unit Tersedia</span>
                    <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $report['summary']['available_units'] }} Unit</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Sedang Dipinjam</span>
                    <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $report['summary']['borrowed_units'] }} Unit</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Estimasi Nilai Aset</span>
                    <p class="text-xl font-bold text-sky-600 dark:text-sky-400 mt-1">Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}</p>
                </div>
            @elseif ($currentType === 'incoming')
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs col-span-2 sm:col-span-3">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Anggaran Pengadaan</span>
                    <p class="text-xl font-bold text-sky-600 dark:text-sky-400 mt-1">Rp {{ number_format($report['summary']['total_value'], 0, ',', '.') }}</p>
                </div>
            @elseif ($currentType === 'borrowing')
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Aktif Dipinjam</span>
                    <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $report['summary']['active_count'] }} Transaksi</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Sudah Kembali</span>
                    <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $report['summary']['returned_count'] }} Transaksi</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Kasus Overdue</span>
                    <p class="text-xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $report['summary']['overdue_count'] }} Kasus</p>
                </div>
            @elseif ($currentType === 'maintenance')
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Rusak Ringan</span>
                    <p class="text-xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $report['summary']['minor_damage'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Rusak Berat</span>
                    <p class="text-xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $report['summary']['major_damage'] }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-xs">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Dalam Perbaikan</span>
                    <p class="text-xl font-bold text-sky-600 dark:text-sky-400 mt-1">{{ $report['summary']['under_repair'] }}</p>
                </div>
            @endif
        </div>
        <!-- 4. Interactive Report Preview Table -->
        <x-card :padded="false">
            <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-800">
                <h3 class="font-bold text-slate-900 dark:text-white text-base">{{ $report['title'] }}</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Menampilkan {{ $report['records']->count() }} catatan inventaris sesuai parameter kueri.</p>
            </div>

            <x-table>
                <x-slot:header>
                    @if ($currentType === 'incoming')
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Bukti / Inv</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Perangkat TIK</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Vendor Rekanan</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Jml</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Nilai</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Penerima</th>
                        </tr>
                    @elseif ($currentType === 'outgoing')
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No Transaksi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Perangkat TIK</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tujuan OPD</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Penerima</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Jml</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Petugas</th>
                        </tr>
                    @elseif ($currentType === 'borrowing')
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Pinjam</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Tgl Pinjam / Tenggat</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Perangkat</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Peminjam</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Jml</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        </tr>
                    @elseif ($currentType === 'maintenance')
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Aset</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Perangkat</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori & SN</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Lokasi</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Kondisi</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Keterangan</th>
                        </tr>
                    @else
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Aset</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Perangkat TIK</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Nomor Seri</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Kondisi</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Lokasi Ruangan</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Harga</th>
                        </tr>
                    @endif
                </x-slot:header>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($report['records'] as $index => $item)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-500">{{ $index + 1 }}</td>
                            @if ($currentType === 'incoming')
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-brand-600 dark:text-brand-400">{{ $item->transaction_code }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $item->invoice_number ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->transaction_date ? $item->transaction_date->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-xs text-slate-800 dark:text-slate-200">{{ $item->item->name ?? '-' }}</span>
                                    <span class="block font-mono text-[10px] text-slate-400">{{ $item->item->item_code ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-700 dark:text-slate-300">
                                    {{ $item->supplier->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center text-xs font-bold text-emerald-600">
                                    +{{ $item->quantity }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs font-bold text-slate-800 dark:text-slate-200">
                                    Rp {{ number_format((float)$item->total_price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->received_by ?? '-' }}
                                </td>
                            @elseif ($currentType === 'outgoing')
                                <td class="px-5 py-3.5 whitespace-nowrap font-mono font-bold text-xs text-brand-600 dark:text-brand-400">
                                    {{ $item->transaction_code }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->transaction_date ? $item->transaction_date->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-xs text-slate-800 dark:text-slate-200">{{ $item->item->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-700 dark:text-slate-300">
                                    {{ $item->destination }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-700 dark:text-slate-300">
                                    {{ $item->recipient }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center text-xs font-bold text-rose-600">
                                    -{{ $item->quantity }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->issued_by ?? '-' }}
                                </td>
                            @elseif ($currentType === 'borrowing')
                                <td class="px-5 py-3.5 whitespace-nowrap font-mono font-bold text-xs text-brand-600 dark:text-brand-400">
                                    {{ $item->borrowing_code }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->borrow_date ? $item->borrow_date->format('d/m/Y') : '-' }} &bull;
                                    <span class="text-slate-400">{{ $item->expected_return_date ? $item->expected_return_date->format('d/m/Y') : '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="font-semibold text-xs text-slate-800 dark:text-slate-200">{{ $item->item->name ?? '-' }}</span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-700 dark:text-slate-300">
                                    {{ $item->borrower }} ({{ $item->department }})
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center text-xs font-bold text-slate-800 dark:text-slate-200">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                    <x-badge :variant="$item->status === 'returned' ? 'emerald' : ($item->status === 'overdue' ? 'danger' : 'amber')" size="xs">
                                        {{ $item->status_label }}
                                    </x-badge>
                                </td>
                            @elseif ($currentType === 'maintenance')
                                <td class="px-5 py-3.5 whitespace-nowrap font-mono font-bold text-xs text-brand-600 dark:text-brand-400">
                                    {{ $item->item_code }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-xs text-slate-800 dark:text-slate-200">
                                    {{ $item->name }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->category->name ?? '-' }} &bull; SN: {{ $item->serial_number ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->location->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                    <x-badge :variant="$item->condition === 'rusak_berat' ? 'danger' : 'amber'" size="xs">
                                        {{ $item->condition_label }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-500 truncate max-w-xs">
                                    {{ $item->description ?? '-' }}
                                </td>
                            @else
                                <td class="px-5 py-3.5 whitespace-nowrap font-mono font-bold text-xs text-brand-600 dark:text-brand-400">
                                    {{ $item->item_code }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-xs text-slate-800 dark:text-slate-200">
                                    <a href="{{ route('items.show', $item) }}" class="hover:text-brand-600 transition-colors">
                                        {{ $item->name }}
                                    </a>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->category->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-xs font-mono text-slate-500">
                                    {{ $item->serial_number ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center font-extrabold text-xs text-slate-900 dark:text-white">
                                    {{ $item->quantity }} {{ $item->unit }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                    <x-badge :variant="$item->condition === 'baik' ? 'emerald' : 'amber'" size="xs">
                                        {{ $item->condition_label }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                    <x-badge :variant="$item->status === 'tersedia' ? 'brand' : 'gray'" size="xs">
                                        {{ $item->status_label }}
                                    </x-badge>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-slate-600 dark:text-slate-400">
                                    {{ $item->location->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right text-xs font-medium text-slate-800 dark:text-slate-200">
                                    Rp {{ number_format((float)$item->acquisition_price, 0, ',', '.') }}
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="px-5 py-12 text-center text-xs text-slate-500 dark:text-slate-400">
                                Tidak ada data yang sesuai dengan kriteria filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table>
        </x-card>
    </div>
</x-layouts.app>