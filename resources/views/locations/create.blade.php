<x-layouts.app>
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                    <a href="{{ route('dashboard') }}" class="hover:text-brand-600 transition-colors">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('locations.index') }}" class="hover:text-brand-600 transition-colors">Lokasi & Ruangan</a>
                    <span>/</span>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">Tambah Baru</span>
                </nav>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    Tambah Lokasi / Ruangan
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Definisikan ruangan atau titik penempatan fisik baru di Diskominfo Sidoarjo.
                </p>
            </div>
        </div>
    </x-slot:header>

    <div class="max-w-3xl">
        <x-card>
            <form action="{{ route('locations.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Lokasi -->
                <x-input 
                    name="name" 
                    label="Nama Lokasi / Ruangan" 
                    placeholder="Contoh: Ruang NOC Server TIK, Command Center Sidoarjo"
                    :value="old('name')"
                    required
                    hint="Nama spesifik ruangan atau fasilitas penempatan aset."
                />

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Gedung -->
                    <x-input 
                        name="building" 
                        label="Gedung / Sayap" 
                        placeholder="Contoh: Gedung Utama, Gedung TIK"
                        :value="old('building')"
                    />

                    <!-- Lantai -->
                    <x-input 
                        name="floor" 
                        label="Lantai" 
                        placeholder="Contoh: 1, 2, Basement"
                        :value="old('floor')"
                    />

                    <!-- Ruangan -->
                    <x-input 
                        name="room" 
                        label="No / Kode Ruangan" 
                        placeholder="Contoh: R-102, Lab-2"
                        :value="old('room')"
                    />
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Keterangan Tambahan
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        rows="3" 
                        placeholder="Detail fungsi ruangan, titik akses, atau catatan khusus..."
                        class="w-full px-3.5 py-2.5 text-sm bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-slate-900 dark:text-white focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <x-button href="{{ route('locations.index') }}" variant="ghost">
                        Batal
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Simpan Lokasi
                    </x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>