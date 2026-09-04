<x-layouts.app title="Kelola Administrator Sistem">
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold uppercase tracking-wider text-slate-400 hover:text-brand-600 transition-colors">
                        Dashboard
                    </a>
                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        Keamanan & Otorisasi
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Manajemen Pengguna & Hak Akses
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                    Pengelolaan kredensial akun Super Administrator dan Administrator TIK Diskominfo Kabupaten Sidoarjo.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <x-button href="{{ route('users.create') }}" variant="primary" size="md">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Tambah Admin Baru
                </x-button>
            </div>
        </div>
    </x-slot:header>

    <div class="space-y-6">
        <!-- 1. KPI User Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <x-stat-card 
                title="Total Administrator" 
                :value="$summary['total'] . ' Akun'" 
                subtitle="Terdaftar pada database"
                color="brand"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-brand-600 dark:text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Super Admin" 
                :value="$summary['super_admin'] . ' Akun'" 
                subtitle="Akses kontrol penuh"
                color="purple"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Admin Bidang" 
                :value="$summary['admin'] . ' Akun'" 
                subtitle="Operator logistik TIK"
                color="blue"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Akun Aktif" 
                :value="$summary['active'] . ' Akun'" 
                subtitle="Dapat login ke sistem"
                color="emerald"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card 
                title="Akun Dinonaktifkan" 
                :value="$summary['inactive'] . ' Akun'" 
                subtitle="Akses login diblokir"
                color="rose"
            >
                <x-slot:icon>
                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        <!-- 2. Filter & Search Bar -->
        <x-card>
            <form method="GET" action="{{ route('users.index') }}" class="flex flex-col md:flex-row items-center gap-3">
                <div class="flex-1 w-full relative">
                    <x-input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari nama atau email administrator..."
                    >
                        <x-slot:icon>
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </x-slot:icon>
                    </x-input>
                </div>

                <div class="w-full md:w-44">
                    <select 
                        name="role" 
                        class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                        onchange="this.form.submit()"
                    >
                        <option value="">Semua Peran (Role)</option>
                        <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin Bidang</option>
                    </select>
                </div>

                <div class="w-full md:w-44">
                    <select 
                        name="status" 
                        class="w-full rounded-xl border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-sm focus:border-brand-500 focus:ring-brand-500"
                        onchange="this.form.submit()"
                    >
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto">
                    <x-button type="submit" variant="primary" size="md" class="w-full md:w-auto">
                        Cari
                    </x-button>
                    @if (request()->hasAny(['search', 'role', 'status']))
                        <x-button href="{{ route('users.index') }}" variant="secondary" size="md">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>
        </x-card>

        <!-- 3. Users Table -->
        <x-card :padding="false">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">
                        Daftar Akun Pengguna Terdaftar
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Hak akses dan status sirkulasi login kedinasan.
                    </p>
                </div>
                <span class="text-xs font-medium text-slate-400">
                    Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} akun
                </span>
            </div>

            <x-table :headers="['Pengguna / Pegawai', 'Role Otorisasi', 'Status Akun', 'Terakhir Masuk', 'Aksi']">
                @forelse ($users as $user)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                        <!-- User Identity -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl {{ $user->isSuperAdmin() ? 'bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300' : 'bg-brand-50 text-brand-700 dark:bg-brand-950/60 dark:text-brand-300' }} flex items-center justify-center font-bold text-xs shrink-0 uppercase shadow-sm">
                                    {{ substr($user->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 dark:text-white text-sm">
                                            {{ $user->name }}
                                        </span>
                                        @if ($user->id === auth()->id())
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-brand-100 dark:bg-brand-950 text-brand-700 dark:text-brand-300">
                                                Anda
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $user->email }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Role -->
                        <td>
                            @if ($user->isSuperAdmin())
                                <x-badge variant="purple" size="sm" :dot="true">
                                    Super Administrator
                                </x-badge>
                            @else
                                <x-badge variant="brand" size="sm" :dot="true">
                                    Administrator TIK
                                </x-badge>
                            @endif
                        </td>

                        <!-- Status -->
                        <td>
                            @if ($user->is_active)
                                <x-badge variant="success" size="sm" :dot="true">
                                    Aktif
                                </x-badge>
                            @else
                                <x-badge variant="danger" size="sm" :dot="true">
                                    Nonaktif
                                </x-badge>
                            @endif
                        </td>

                        <!-- Last Login -->
                        <td class="text-xs text-slate-600 dark:text-slate-400">
                            @if ($user->last_login_at)
                                <span title="{{ $user->last_login_at->format('d/m/Y H:i:s') }}">
                                    {{ $user->last_login_at->diffForHumans() }}
                                </span>
                            @else
                                <span class="text-slate-400 italic">Belum pernah login</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td>
                            <div class="flex items-center gap-1.5">
                                <!-- Edit Button -->
                                <x-button href="{{ route('users.edit', $user) }}" variant="secondary" size="xs" title="Edit Data & Reset Password">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </x-button>

                                <!-- Toggle Active Status Form -->
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.toggle-status', $user) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}?')">
                                        @csrf
                                        <button 
                                            type="submit" 
                                            class="p-1.5 rounded-lg text-xs font-semibold transition-colors {{ $user->is_active ? 'bg-amber-50 text-amber-600 hover:bg-amber-100 dark:bg-amber-950/40 dark:text-amber-400 dark:hover:bg-amber-900/50' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-400 dark:hover:bg-emerald-900/50' }}"
                                            title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                        >
                                            @if ($user->is_active)
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                            @else
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Delete Form -->
                                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" onsubmit="return confirm('PERINGATAN KEAMANAN: Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-400 dark:hover:bg-rose-900/50 transition-colors"
                                            title="Hapus Akun Pengguna"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-400 italic px-2">Akun Anda</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tidak Ada Pengguna Ditemukan</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm text-center">
                                    Tidak ada data pengguna yang cocok dengan kriteria pencarian atau filter yang dipilih.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>

            <!-- Pagination Links -->
            @if ($users->hasPages())
                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $users->links() }}
                </div>
            @endif
        </x-card>
    </div>
</x-layouts.app>
