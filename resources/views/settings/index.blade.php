<x-layouts.app title="Pengaturan Sistem">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <a href="{{ route('dashboard') }}" class="text-xs font-bold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                        Dashboard
                    </a>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <x-badge variant="brand" size="xs" :dot="true" :pulse="true">
                        Super Administrator
                    </x-badge>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">
                    Pengaturan Sistem & Parameter Instansi
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Konfigurasi preferensi identitas kedinasan, logo Pemkab, ambang batas peringatan stok, dan format pelaporan resmi.
                </p>
            </div>
        </div>
    </x-slot:header>

    <div x-data="{ activeTab: 'agency' }" class="max-w-4xl mx-auto space-y-6">
        @if (session('success') || session('error'))
            <div x-data="{ open: true }" x-show="open" x-transition class="flex items-center justify-between rounded-2xl border px-5 py-3.5 text-sm shadow-sm backdrop-blur-md {{ session('success') ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300' : 'border-rose-500/30 bg-rose-500/10 text-rose-700 dark:text-rose-300' }}">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full {{ session('success') ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                    <span class="font-semibold">{{ session('success') ?? session('error') }}</span>
                </div>
                <button type="button" @click="open = false" class="ml-4 text-current/60 hover:text-current font-bold" aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        <!-- Gen Z Floating Pill Tab Switcher -->
        <div class="flex flex-wrap items-center gap-1.5 p-1.5 rounded-2xl glass-panel shadow-bento w-fit">
            <button 
                type="button" 
                @click="activeTab = 'agency'" 
                :class="activeTab === 'agency' ? 'bg-gradient-to-r from-brand-600 via-indigo-600 to-violet-600 text-white shadow-md shadow-brand-500/25 font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-semibold'" 
                class="rounded-xl px-4.5 py-2 text-xs transition-all duration-200 sm:text-sm flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Identitas Instansi
            </button>
            <button 
                type="button" 
                @click="activeTab = 'logistics'" 
                :class="activeTab === 'logistics' ? 'bg-gradient-to-r from-brand-600 via-indigo-600 to-violet-600 text-white shadow-md shadow-brand-500/25 font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-semibold'" 
                class="rounded-xl px-4.5 py-2 text-xs transition-all duration-200 sm:text-sm flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Parameter Logistik
            </button>
            <button 
                type="button" 
                @click="activeTab = 'branding'" 
                :class="activeTab === 'branding' ? 'bg-gradient-to-r from-brand-600 via-indigo-600 to-violet-600 text-white shadow-md shadow-brand-500/25 font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white font-semibold'" 
                class="rounded-xl px-4.5 py-2 text-xs transition-all duration-200 sm:text-sm flex items-center gap-2"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Logo & Aplikasi
            </button>
        </div>

        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Identitas Kedinasan & Instansi -->
            <div x-show="activeTab === 'agency'" x-transition>
            <x-card 
                title="1. Identitas Kedinasan & Instansi Pemerintah" 
                subtitle="Informasi resmi kedinasan yang dicetak pada kop surat pelaporan dan cetak label inventaris"
            >
                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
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

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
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

                <x-slot:footer>
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-slate-400">
                            Perubahan identitas kedinasan akan langsung disinkronkan ke seluruh dokumen cetak.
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
            </div>

            <!-- Section 2: Parameter Operasional Logistik TIK -->
            <div x-show="activeTab === 'logistics'" x-transition>
            <x-card 
                title="2. Parameter Operasional Logistik & Peringatan Stok" 
                subtitle="Batasan ambang kuantitas stok fisik dan sirkulasi peminjaman perangkat TIK"
            >
                <div class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input 
                                label="Batas Minimum Stok (Low Stock Threshold)" 
                                type="number" 
                                name="low_stock_threshold" 
                                value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" 
                                min="1" 
                                max="100" 
                                required="true"
                                hint="Perangkat dengan stok di bawah atau sama dengan angka ini akan memicu widget peringatan stok kritis."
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
                                hint="Batas wajar peminjaman perangkat TIK sebelum sistem menandai status keterlambatan (overdue)."
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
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

                <x-slot:footer>
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-slate-400">
                            Ambang batas logistik memengaruhi kalkulasi status kesehatan stok pada Dashboard.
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
            </div>

            <!-- Section 3: Format Laporan Resmi & Branding Aplikasi -->
            <div x-show="activeTab === 'branding'" x-transition>
            <x-card 
                title="3. Identitas Aplikasi & Format Pelaporan Resmi" 
                subtitle="Penamaan aplikasi web, footer dokumen kedinasan, dan lambang/logo Pemkab"
            >
                <div class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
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

                    <!-- Interactive Logo Studio with Live Preview & Border Conforming Display -->
                    <div 
                        x-data="{
                            previewUrl: '{{ setting_logo_url() ?? '' }}',
                            removeLogo: false,
                            handleFileChange(e) {
                                const file = e.target.files[0];
                                if (file) {
                                    this.previewUrl = URL.createObjectURL(file);
                                    this.removeLogo = false;
                                }
                            },
                            triggerRemove() {
                                this.previewUrl = '';
                                this.removeLogo = true;
                                if (this.$refs.logoInput) {
                                    this.$refs.logoInput.value = '';
                                }
                            }
                        }"
                        class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-slate-50/70 dark:bg-white/[0.02] border border-slate-200/90 dark:border-white/10 space-y-4"
                    >
                        <input type="hidden" name="remove_app_logo" :value="removeLogo ? '1' : '0'">

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1">
                                Logo Instansi / Lambang Kabupaten Sidoarjo
                            </label>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Berkas logo yang diunggah akan otomatis proporsional mengikuti batas bingkai display dan tampil di Sidebar, Header Laporan, serta Halaman Login.
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 pt-2">
                            <!-- Container Display Frame (Strictly Follows Border Display) -->
                            <div class="relative group shrink-0">
                                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-3xl border-2 border-dashed border-brand-500/40 dark:border-brand-500/50 bg-white/90 dark:bg-slate-900/90 p-2.5 flex items-center justify-center overflow-hidden shadow-bento transition-all duration-300 group-hover:border-brand-500 group-hover:shadow-glow-brand">
                                    <!-- Live Image Preview (Conforms to Container & Border Radius) -->
                                    <template x-if="previewUrl">
                                        <img 
                                            :src="previewUrl" 
                                            alt="Logo Instansi" 
                                            class="w-full h-full object-contain rounded-2xl transition-transform duration-300 group-hover:scale-105"
                                        >
                                    </template>
                                    <!-- Default Fallback Placeholder -->
                                    <template x-if="!previewUrl">
                                        <div class="flex flex-col items-center justify-center text-center p-2 text-slate-400">
                                            <div class="w-11 h-11 rounded-2xl bg-brand-500/10 dark:bg-brand-500/20 text-brand-600 dark:text-brand-400 flex items-center justify-center mb-1">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Belum Ada Logo</span>
                                        </div>
                                    </template>
                                </div>

                                <!-- Status Badge indicator -->
                                <div 
                                    x-show="previewUrl" 
                                    class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs shadow-md shadow-emerald-500/30"
                                    title="Logo Aktif"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Upload & Action Controls -->
                            <div class="flex-1 space-y-3 min-w-0">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label class="cursor-pointer">
                                        <span class="inline-flex items-center justify-center font-bold rounded-xl text-xs px-4 py-2.5 bg-gradient-to-r from-brand-600 via-indigo-600 to-violet-600 hover:from-brand-500 hover:to-violet-500 text-white shadow-md shadow-brand-500/20 hover:shadow-lg transition-all active:scale-95 gap-2 select-none">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Pilih Berkas Logo Baru
                                        </span>
                                        <input 
                                            x-ref="logoInput"
                                            type="file" 
                                            name="app_logo" 
                                            accept="image/png,image/jpeg,image/svg+xml,image/webp" 
                                            class="sr-only"
                                            @change="handleFileChange($event)"
                                        >
                                    </label>

                                    <!-- Reset / Remove Logo Button -->
                                    <button 
                                        type="button" 
                                        x-show="previewUrl"
                                        @click="triggerRemove()" 
                                        class="inline-flex items-center justify-center font-semibold rounded-xl text-xs px-3.5 py-2.5 text-rose-600 dark:text-rose-400 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 transition-all active:scale-95 gap-1.5"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Hapus / Reset Logo
                                    </button>
                                </div>

                                <!-- Format Badges & Dimension Recommendations -->
                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-brand-500/10 text-brand-700 dark:text-brand-300 font-mono">PNG</span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-brand-500/10 text-brand-700 dark:text-brand-300 font-mono">JPG / JPEG</span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-brand-500/10 text-brand-700 dark:text-brand-300 font-mono">SVG</span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-brand-500/10 text-brand-700 dark:text-brand-300 font-mono">WEBP</span>
                                        <span class="text-[11px] text-slate-400 font-medium">Maksimal 2MB</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400">
                                        Rekomendasi gambar dengan latar belakang transparan (PNG/SVG) untuk hasil tampilan terbaik di mode terang & gelap.
                                    </p>
                                </div>
                            </div>
                        </div>

                        @error('app_logo')
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-2 font-medium flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <x-slot:footer>
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-slate-400">
                            Perubahan konfigurasi branding akan langsung diterapkan pada seluruh sesi sistem.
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
            </div>
        </form>
    </div>
</x-layouts.app>
