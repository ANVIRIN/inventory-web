<x-layouts.app>
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('suppliers.index') }}" class="hover:text-brand-600 transition-colors">Vendor & Rekanan</a>
                    <span>/</span>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Tambah Baru</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Tambah Vendor / Rekanan
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Registrasikan data penyedia barang, vendor lisensi, atau distributor perangkat TIK.
                </p>
            </div>
        </div>
    </x-slot:header>

    <div class="max-w-3xl">
        <x-card>
            <form action="{{ route('suppliers.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Rekanan -->
                <x-input 
                    name="name" 
                    label="Nama Perusahaan / Vendor" 
                    placeholder="Contoh: PT. Telkom Indonesia Tbk, CV. Sidoarjo Solusi IT"
                    :value="old('name')"
                    required
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Kontak Person -->
                    <x-input 
                        name="contact_person" 
                        label="Nama PIC / Sales" 
                        placeholder="Contoh: Budi Santoso"
                        :value="old('contact_person')"
                    />

                    <!-- Telepon -->
                    <x-input 
                        name="phone" 
                        label="Nomor Telepon / HP" 
                        placeholder="Contoh: 08123456789"
                        :value="old('phone')"
                    />

                    <!-- Email -->
                    <x-input 
                        type="email"
                        name="email" 
                        label="Email Resmi" 
                        placeholder="Contoh: sales@vendor.co.id"
                        :value="old('email')"
                    />
                </div>

                <!-- Alamat -->
                <div>
                    <label for="address" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Alamat Kantor / Domisili
                    </label>
                    <textarea 
                        name="address" 
                        id="address" 
                        rows="3" 
                        placeholder="Alamat lengkap perusahaan atau kantor operasional..."
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"
                    >{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi / Catatan -->
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Catatan / Bidang Spesialisasi
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="2" 
                        placeholder="Contoh: Penyedia server, maintenance jaringan fiber optic, lisensi OS..."
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <x-button href="{{ route('suppliers.index') }}" variant="ghost">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Rekanan
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>