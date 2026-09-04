<x-layouts.app title="Edit Administrator">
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
                Ubah Data
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
            Perbarui Akun Administrator
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
            Edit profil, hak akses peran, serta reset kata sandi akun {{ $user->name }}.
        </p>
    </x-slot:header>

    <div class="max-w-3xl mx-auto space-y-6">
        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <x-card>
                <div class="space-y-5">
                    @if ($user->id === auth()->id())
                        <x-alert type="info" title="Pemberitahuan Keamanan Akun Anda" :dismissible="false">
                            Anda sedang mengedit akun login Anda sendiri. Otorisasi status aktif dikunci demi mencegah penguncian sistem (lockout).
                        </x-alert>
                    @endif

                    <!-- Nama Lengkap -->
                    <div>
                        <x-input 
                            label="Nama Lengkap & Gelar" 
                            name="name" 
                            value="{{ old('name', $user->name) }}" 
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
                            value="{{ old('email', $user->email) }}" 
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
                                    {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}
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
                                    {{ old('role', $user->role) === 'super_admin' ? 'checked' : '' }}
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

                    <!-- Reset Password Section -->
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <div class="mb-3">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Reset Kata Sandi Baru (Opsional)
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Kosongkan bidang di bawah jika tidak ingin mengganti kata sandi pengguna ini.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input 
                                    label="Kata Sandi Baru" 
                                    type="password" 
                                    name="password" 
                                    placeholder="Biarkan kosong jika tidak diubah..." 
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
                                    label="Konfirmasi Kata Sandi Baru" 
                                    type="password" 
                                    name="password_confirmation" 
                                    placeholder="Ulangi kata sandi baru..." 
                                >
                                    <x-slot:icon>
                                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    </x-slot:icon>
                                </x-input>
                            </div>
                        </div>
                    </div>

                    <!-- Status Aktif Checkbox -->
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        @if ($user->id !== auth()->id())
                            <label class="inline-flex items-center gap-2 cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    name="is_active" 
                                    value="1" 
                                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 w-4 h-4" 
                                    {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                >
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Akun Aktif (Dapat Login ke Aplikasi)
                                </span>
                            </label>
                            <p class="text-xs text-slate-400 ml-6 mt-0.5">
                                Hapus centang untuk menonaktifkan akun tanpa menghapus riwayat log transaksi di database.
                            </p>
                        @else
                            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Status akun Anda saat ini: <strong>AKTIF</strong> (Tidak dapat dinonaktifkan sendiri).</span>
                            </div>
                        @endif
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
                            Simpan Perubahan Data
                        </x-button>
                    </div>
                </x-slot:footer>
            </x-card>
        </form>
    </div>
</x-layouts.app>
