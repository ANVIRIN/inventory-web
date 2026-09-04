<x-layouts.app title="Tambah Administrator Baru">
    <x-slot:header>
        <div class="flex items-center gap-2 mb-1">
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                Dashboard
            </a>
            <span class="text-slate-300 dark:text-slate-700">&bull;</span>
            <a href="{{ route('users.index') }}" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                Manajemen Pengguna
            </a>
            <span class="text-slate-300 dark:text-slate-700">&bull;</span>
            <span class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                Pendaftaran Akun
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            Tambah Administrator Baru
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
            Buat kredensial akun baru untuk staf pengelola inventaris perangkat TIK Diskominfo Sidoarjo.
        </p>
    </x-slot:header>

    <div class="max-w-3xl mx-auto space-y-6">
        <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
            @csrf

            <x-card>
                <div class="space-y-5">
                    <!-- Security Notice Banner -->
                    <x-alert type="info" title="Kebijakan Akun Kedinasan" :dismissible="false">
                        Pastikan menggunakan alamat email kedinasan berakhiran <code>@sidoarjokab.go.id</code> untuk menjaga kepatuhan tata kelola TIK Pemkab Sidoarjo.
                    </x-alert>

                    <!-- Nama Lengkap -->
                    <div>
                        <x-input 
                            label="Nama Lengkap & Gelar" 
                            name="name" 
                            value="{{ old('name') }}" 
                            placeholder="Contoh: Pratama Wicaksono, M.Kom" 
                            required="true"
                        >
                            <x-slot:icon>
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </x-slot:icon>
                        </x-input>
                    </div>

                    <!-- Email Kedinasan -->
                    <div>
                        <x-input 
                            label="Alamat Email Kedinasan" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="nama.pegawai@sidoarjokab.go.id" 
                            required="true"
                        >
                            <x-slot:icon>
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </x-slot:icon>
                        </x-input>
                    </div>

                    <!-- Role Otorisasi -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                            Peran Otorisasi (Role) <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <label class="relative flex items-start p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-brand-500 cursor-pointer transition-colors bg-white dark:bg-slate-900">
                                <input 
                                    type="radio" 
                                    name="role" 
                                    value="admin" 
                                    class="mt-1 text-brand-600 focus:ring-brand-500" 
                                    {{ old('role', 'admin') === 'admin' ? 'checked' : '' }}
                                >
                                <div class="ml-3">
                                    <span class="block text-sm font-bold text-slate-900 dark:text-white">
                                        Administrator TIK
                                    </span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Dapat mengelola barang masuk, barang keluar, mutasi, peminjaman, dan master data.
                                    </span>
                                </div>
                            </label>

                            <label class="relative flex items-start p-3.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-purple-500 cursor-pointer transition-colors bg-white dark:bg-slate-900">
                                <input 
                                    type="radio" 
                                    name="role" 
                                    value="super_admin" 
                                    class="mt-1 text-purple-600 focus:ring-purple-500" 
                                    {{ old('role') === 'super_admin' ? 'checked' : '' }}
                                >
                                <div class="ml-3">
                                    <span class="block text-sm font-bold text-purple-700 dark:text-purple-400">
                                        Super Administrator
                                    </span>
                                    <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        Hak akses tak terbatas mencakup manajemen pengguna admin dan konfigurasi sistem.
                                    </span>
                                </div>
                            </label>
                        </div>
                        @error('role')
                            <p class="text-xs text-rose-600 dark:text-rose-400 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kata Sandi & Konfirmasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <div>
                            <x-input 
                                label="Kata Sandi (Password)" 
                                type="password" 
                                name="password" 
                                placeholder="Minimal 8 karakter..." 
                                required="true"
                            >
                                <x-slot:icon>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </x-slot:icon>
                            </x-input>
                        </div>

                        <div>
                            <x-input 
                                label="Konfirmasi Kata Sandi" 
                                type="password" 
                                name="password_confirmation" 
                                placeholder="Ulangi kata sandi..." 
                                required="true"
                            >
                                <x-slot:icon>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </x-slot:icon>
                            </x-input>
                        </div>
                    </div>

                    <!-- Status Aktif Checkbox -->
                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="is_active" 
                                value="1" 
                                class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 w-4 h-4" 
                                {{ old('is_active', '1') ? 'checked' : '' }}
                            >
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Aktifkan akun segera setelah pendaftaran
                            </span>
                        </label>
                        <p class="text-xs text-slate-400 ml-6 mt-0.5">
                            Jika tidak dicentang, akun dibuat dalam status nonaktif dan tidak dapat login ke aplikasi.
                        </p>
                    </div>
                </div>

                <x-slot:footer>
                    <div class="flex items-center justify-end gap-3">
                        <x-button href="{{ route('users.index') }}" variant="secondary" size="md">
                            Batal
                        </x-button>
                        <x-button type="submit" variant="primary" size="md">
                            <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Akun Administrator
                        </x-button>
                    </div>
                </x-slot:footer>
            </x-card>
        </form>
    </div>
</x-layouts.app>
