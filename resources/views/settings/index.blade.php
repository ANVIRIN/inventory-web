<x-layouts.app title="Pengaturan Sistem">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                        Dashboard
                    </a>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        Super Administrator
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Pengaturan Sistem & Parameter Instansi
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Konfigurasi preferensi identitas kedinasan, ambang batas peringatan stok, dan parameter operasional SI-TIK.
                </p>
            </div>
        </div>
    </x-slot:header>

    <div class="max-w-4xl mx-auto space-y-6">
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Identitas Kedinasan & Instansi -->
            <x-card 
                title="1. Identitas Kedinasan & Instansi Pemerintah" 
                subtitle="Informasi resmi yang tercetak pada kop surat laporan dan cetak label inventaris"
            >
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input 
                                label="Nama Instansi Resmi" 
                                name="agency_name" 
                                value="{{ old('agency_name', $settings['agency_name']) }}" 
                                placeholder="Dinas Komunikasi dan Informatika Kabupaten Sidoarjo" 
                                required="true"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Nama Bidang / Divisi" 
                                name="division_name" 
                                value="{{ old('division_name', $settings['division_name']) }}" 
                                placeholder="Bidang Tata Kelola Informatika dan Komunikasi (TIK)" 
                            />
                        </div>
                    </div>

                    <div>
                        <x-input 
                            label="Alamat Kantor Kedinasan" 
                            name="office_address" 
                            value="{{ old('office_address', $settings['office_address']) }}" 
                            placeholder="Jl. Diponegoro No. 139, Lemahputro, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61213" 
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input 
                                label="Email Kedinasan Resmi" 
                                type="email" 
                                name="contact_email" 
                                value="{{ old('contact_email', $settings['contact_email']) }}" 
                                placeholder="diskominfo@sidoarjokab.go.id" 
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Nomor Telepon Kantor" 
                                name="contact_phone" 
                                value="{{ old('contact_phone', $settings['contact_phone']) }}" 
                                placeholder="(031) 8941121" 
                            />
                        </div>
                    </div>
                </div>
            </x-card>

            <!-- Section 2: Parameter Operasional Logistik TIK -->
            <x-card 
                title="2. Parameter Operasional Logistik & Peringatan Stok" 
                subtitle="Batasan ambang kuantitas stok fisik dan sirkulasi peminjaman perangkat TIK"
            >
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input 
                                label="Batas Minimum Stok (Low Stock Threshold)" 
                                type="number" 
                                name="low_stock_threshold" 
                                value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" 
                                min="1" 
                                max="100" 
                                required="true"
                                hint="Perangkat dengan stok di bawah atau sama dengan angka ini akan memicu widget peringatan pada Dashboard."
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Maksimal Durasi Peminjaman (Hari)" 
                                type="number" 
                                name="max_borrow_days" 
                                value="{{ old('max_borrow_days', $settings['max_borrow_days']) }}" 
                                min="1" 
                                max="365" 
                                required="true"
                                hint="Durasi batas wajar peminjaman perangkat TIK sebelum sistem menandai status keterlambatan (overdue)."
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input 
                                label="Satuan Default Perangkat" 
                                name="default_item_unit" 
                                value="{{ old('default_item_unit', $settings['default_item_unit']) }}" 
                                placeholder="unit" 
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Simbol Mata Uang Valuasi" 
                                name="currency_symbol" 
                                value="{{ old('currency_symbol', $settings['currency_symbol']) }}" 
                                placeholder="Rp" 
                            />
                        </div>
                    </div>
                </div>
            </x-card>

            <!-- Section 3: Format Laporan Resmi & Branding Aplikasi -->
            <x-card 
                title="3. Identitas Aplikasi & Format Pelaporan Resmi" 
                subtitle="Penamaan aplikasi web, footer dokumen kedinasan, dan logo Pemkab"
            >
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input 
                                label="Nama Aplikasi Web" 
                                name="app_name" 
                                value="{{ old('app_name', $settings['app_name']) }}" 
                                placeholder="SI-TIK INVENTORY" 
                                required="true"
                            />
                        </div>
                        <div>
                            <x-input 
                                label="Catatan Kaki Laporan Resmi (Footer)" 
                                name="report_footer_text" 
                                value="{{ old('report_footer_text', $settings['report_footer_text']) }}" 
                                placeholder="Sistem Informasi Inventaris TIK — Diskominfo Pemkab Sidoarjo" 
                            />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Logo Instansi / Lambang Kabupaten Sidoarjo
                        </label>
                        <div class="flex items-center gap-4">
                            @if (!empty($settings['app_logo']))
                                <div class="w-16 h-16 rounded-xl border border-slate-200 dark:border-slate-700 p-1 bg-white dark:bg-slate-900 flex items-center justify-center shrink-0">
                                    <img src="{{ asset('storage/' . $settings['app_logo']) }}" alt="Logo Instansi" class="max-h-full max-w-full object-contain">
                                </div>
                            @else
                                <div class="w-16 h-16 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 flex items-center justify-center shrink-0 text-slate-400">
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <input 
                                    type="file" 
                                    name="app_logo" 
                                    accept="image/png,image/jpeg,image/svg+xml,image/webp" 
                                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 dark:file:bg-slate-800 dark:file:text-slate-300 transition-colors"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Mendukung format PNG, JPG, SVG, atau WebP (Maksimal 2MB). Rekomendasi transparan latar belakang.
                                </p>
                            </div>
                        </div>
                        @error('app_logo')
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-slot:footer>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">
                            Perubahan konfigurasi akan langsung berdampak pada seluruh sesi sistem.
                        </span>
                        <x-button type="submit" variant="primary" size="md">
                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Seluruh Pengaturan
                        </x-button>
                    </div>
                </x-slot:footer>
            </x-card>
        </form>
    </div>
</x-layouts.app>
