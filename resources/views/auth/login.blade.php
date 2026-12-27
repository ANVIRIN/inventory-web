<x-layouts.guest title="Masuk — {{ setting('app_name', 'SI-TIK INVENTORY') }}">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Logo & Branding Diskominfo Sidoarjo -->
        <div class="text-center">
            <div class="inline-flex items-center justify-center mb-4">
                <div class="w-20 h-20 rounded-3xl overflow-hidden bg-gradient-to-tr from-brand-500/15 via-indigo-500/15 to-violet-500/10 border border-slate-200/90 dark:border-white/10 p-2 shadow-bento flex items-center justify-center group hover:scale-105 transition-all duration-300">
                    @if (setting_logo_url())
                        <img src="{{ setting_logo_url() }}" alt="Logo" class="w-full h-full object-contain rounded-2xl" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div style="display: none;" class="w-full h-full rounded-2xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 items-center justify-center text-white font-bold text-xl shadow-sm">
                            <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    @else
                        <div class="w-full h-full rounded-2xl bg-gradient-to-tr from-brand-600 via-indigo-600 to-violet-600 flex items-center justify-center text-white font-bold text-xl shadow-sm">
                            <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    @endif
                </div>
            </div>

            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-brand-500/10 text-brand-700 dark:text-brand-300 border border-brand-500/20 mb-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                {{ setting('agency_name', 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo') }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-slate-900 dark:text-white">
                {{ setting('app_name', 'SI-TIK INVENTORY') }}
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto font-medium">
                {{ setting('division_name', 'Bidang Tata Kelola Informatika dan Komunikasi (TIK)') }}
            </p>
        </div>

        <!-- Login Card Container -->
        <div class="mt-8 glass-card py-8 px-6 sm:px-10 rounded-3xl border border-slate-200/90 dark:border-white/10 shadow-bento dark:shadow-bento-dark">
            @if (session('info'))
                <x-alert type="info">
                    {{ session('info') }}
                </x-alert>
            @endif

            @if ($errors->any())
                <x-alert type="error" title="Gagal Masuk">
                    {{ $errors->first() }}
                </x-alert>
            @endif

            <form 
                action="{{ route('login.post') }}" 
                method="POST" 
                class="space-y-4.5"
                x-data="{ 
                    email: '{{ old('email', 'superadmin@sidoarjokab.go.id') }}',
                    password: 'password123',
                    showPassword: false,
                    quickFill(roleEmail, rolePass) {
                        this.email = roleEmail;
                        this.password = rolePass;
                    }
                }"
            >
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Email Kedinasan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            x-model="email"
                            required
                            placeholder="nama@sidoarjokab.go.id"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-lg text-sm transition-all duration-200 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/20 focus:outline-none"
                        >
                    </div>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input 
                            :type="showPassword ? 'text' : 'password'" 
                            name="password" 
                            id="password" 
                            x-model="password"
                            required
                            placeholder="••••••••"
                            class="w-full pl-10 pr-10 py-2.5 rounded-lg text-sm transition-all duration-200 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/20 focus:outline-none"
                        >
                        <button 
                            type="button" 
                            x-on:click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors"
                        >
                            <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Security Notice -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none text-slate-600 dark:text-slate-400">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            id="remember"
                            class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-800"
                        >
                        <span>Ingat sesi saya</span>
                    </label>
                    <span class="text-slate-400 dark:text-slate-500">Akses Terenkripsi</span>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button 
                        type="submit" 
                        class="w-full py-2.5 px-4 rounded-lg font-semibold text-sm text-white bg-gradient-to-r from-brand-600 to-sky-600 hover:from-brand-700 hover:to-sky-700 shadow-md shadow-brand-500/25 hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-brand-500/30 flex items-center justify-center gap-2"
                    >
                        <span>Masuk ke SI-TIK</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>

                <!-- Quick Fill Test Accounts (Khusus Pengembang / Demo) -->
                <div class="pt-5 border-t border-slate-100 dark:border-slate-800">
                    <p class="text-[11px] font-medium uppercase tracking-wider text-slate-400 dark:text-slate-500 text-center mb-2.5">
                        Pilih Akun Cepat (Demo & Testing):
                    </p>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <button 
                            type="button" 
                            x-on:click="quickFill('superadmin@sidoarjokab.go.id', 'password123')"
                            class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 hover:bg-brand-50 dark:hover:bg-brand-950/40 text-left transition-colors"
                        >
                            <div class="font-semibold text-slate-800 dark:text-slate-200">Super Admin</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Pratama W., M.Kom</div>
                        </button>
                        <button 
                            type="button" 
                            x-on:click="quickFill('admin.jaringan@sidoarjokab.go.id', 'password123')"
                            class="p-2 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/60 hover:bg-brand-50 dark:hover:bg-brand-950/40 text-left transition-colors"
                        >
                            <div class="font-semibold text-slate-800 dark:text-slate-200">Admin Jaringan</div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Ahmad Fauzi, S.Kom</div>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer Notice -->
        <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
            &copy; {{ date('Y') }} {{ setting('agency_name', 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo') }}
        </p>
    </div>
</x-layouts.guest>