<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingRequest;
use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    /**
     * Tampilkan antarmuka pengaturan sistem dan parameter instansi.
     */
    public function index(): View
    {
        $settings = [
            'app_name' => setting('app_name', 'SI-TIK INVENTORY'),
            'agency_name' => setting('agency_name', 'Dinas Komunikasi dan Informatika Kabupaten Sidoarjo'),
            'division_name' => setting('division_name', 'Bidang Tata Kelola Informatika dan Komunikasi (TIK)'),
            'office_address' => setting('office_address', 'Jl. Diponegoro No. 139, Lemahputro, Kec. Sidoarjo, Kabupaten Sidoarjo, Jawa Timur 61213'),
            'contact_email' => setting('contact_email', 'diskominfo@sidoarjokab.go.id'),
            'contact_phone' => setting('contact_phone', '(031) 8941121'),
            'low_stock_threshold' => setting('low_stock_threshold', '2'),
            'max_borrow_days' => setting('max_borrow_days', '14'),
            'default_item_unit' => setting('default_item_unit', 'unit'),
            'currency_symbol' => setting('currency_symbol', 'Rp'),
            'report_footer_text' => setting('report_footer_text', 'Sistem Informasi Inventaris TIK — Diskominfo Pemkab Sidoarjo'),
            'app_logo' => setting('app_logo', null),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Simpan pembaruan pengaturan sistem secara massal ke database.
     */
    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        try {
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
                    SystemSetting::set($field, trim((string) $request->input($field)));
                }
            }

            // Penanganan upload logo baru instansi atau penghapusan logo
            if ($request->boolean('remove_app_logo')) {
                $oldLogo = SystemSetting::get('app_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
                SystemSetting::set('app_logo', null);
            } elseif ($request->hasFile('app_logo')) {
                $oldLogo = SystemSetting::get('app_logo');
                if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }

                $file = $request->file('app_logo');
                $filename = 'logo_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('settings', $filename, 'public');

                SystemSetting::set('app_logo', $path);
            }

            // Pencatatan jejak audit aktivitas
            ActivityLog::record(
                'UPDATE',
                'setting',
                'Memperbarui konfigurasi sistem & parameter instansi Diskominfo Sidoarjo'
            );

            return redirect()->route('settings.index')
                ->with('success', 'Konfigurasi sistem & identitas kedinasan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')
                ->with('error', 'Gagal memperbarui pengaturan: ' . $e->getMessage());
        }
    }
}
