<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingRequest;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    /**
     * Display the system settings configuration panel.
     */
    public function index(): View
    {
        $settings = [
            'app_name' => SystemSetting::get('app_name', 'SI-TIK INVENTORY'),
            'agency_name' => SystemSetting::get('agency_name', 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo'),
            'division_name' => SystemSetting::get('division_name', 'Bidang Tata Kelola Informatika dan Komunikasi (TIK)'),
            'office_address' => SystemSetting::get('office_address', 'Jl. Diponegoro No. 139, Lemahputro, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61213'),
            'contact_email' => SystemSetting::get('contact_email', 'diskominfo@sidoarjokab.go.id'),
            'contact_phone' => SystemSetting::get('contact_phone', '(031) 8941121'),
            'low_stock_threshold' => SystemSetting::get('low_stock_threshold', '2'),
            'max_borrow_days' => SystemSetting::get('max_borrow_days', '14'),
            'default_item_unit' => SystemSetting::get('default_item_unit', 'unit'),
            'currency_symbol' => SystemSetting::get('currency_symbol', 'Rp'),
            'report_footer_text' => SystemSetting::get('report_footer_text', 'Sistem Informasi Inventaris TIK — Diskominfo Pemkab Sidoarjo'),
            'app_logo' => SystemSetting::get('app_logo', null),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Update system settings in storage.
     */
    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $fields = [
            'app_name',
            'agency_name',
            'division_name',
            'office_address',
            'contact_email',
            'contact_phone',
            'low_stock_threshold',
            'max_borrow_days',
            'default_item_unit',
            'currency_symbol',
            'report_footer_text',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                SystemSetting::set($field, $request->input($field));
            }
        }

        // Handle logo upload
        if ($request->hasFile('app_logo')) {
            $oldLogo = SystemSetting::get('app_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $logoPath = $request->file('app_logo')->store('settings', 'public');
            SystemSetting::set('app_logo', $logoPath);
        }

        ActivityLog::record(
            'UPDATE',
            'setting',
            'Memperbarui parameter konfigurasi sistem dan preferensi instansi Diskominfo Sidoarjo'
        );

        return redirect()->route('settings.index')
            ->with('success', 'Konfigurasi sistem SI-TIK INVENTORY berhasil diperbarui.');
    }
}
