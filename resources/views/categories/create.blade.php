<x-layouts.app>
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('categories.index') }}" class="hover:text-brand-600 transition-colors">Kategori Aset</a>
                    <span>/</span>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Tambah Baru</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Tambah Kategori Perangkat
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Definisikan kategori baru untuk pengelompokan perangkat TIK Diskominfo Sidoarjo.
                </p>
            </div>
        </div>
    </x-slot:header>

    <div class="max-w-3xl">
        <x-card>
            <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Kode Kategori -->
                    <x-input 
                        name="code" 
                        label="Kode Kategori" 
                        placeholder="Contoh: SRV, LAP, NET, CCTV"
                        :value="old('code')"
                        required
                        hint="Kode singkat unik untuk prefiks atau identifikasi (maks 50 karakter)."
                    />

                    <!-- Nama Kategori -->
                    <x-input 
                        name="name" 
                        label="Nama Kategori" 
                        placeholder="Contoh: Server & Storage, Laptop / Notebook"
                        :value="old('name')"
                        required
                    />
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Deskripsi & Keterangan
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="4" 
                        placeholder="Penjelasan cakupan jenis perangkat yang termasuk dalam kategori ini..."
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <x-button href="{{ route('categories.index') }}" variant="ghost">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Kategori
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>