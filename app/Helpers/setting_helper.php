<?php

use App\Models\SystemSetting;

if (! function_exists('setting')) {
    /**
     * Mengambil nilai pengaturan sistem secara dinamis dari database.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return SystemSetting::get($key, $default);
    }
}

if (! function_exists('setting_logo_url')) {
    /**
     * Mengambil URL logo instansi jika berkas fisik benar-benar ada di storage.
     * Mencegah broken image icon pada antarmuka.
     *
     * @return string|null
     */
    function setting_logo_url(): ?string
    {
        $logo = setting('app_logo');
        if (empty($logo)) {
            return null;
        }

        // Cek keberadaan file di public storage maupun storage app public
        $publicPath = public_path('storage/' . $logo);
        $storagePath = storage_path('app/public/' . $logo);

        if (file_exists($publicPath) || file_exists($storagePath)) {
            return asset('storage/' . $logo);
        }

        return null;
    }
}

