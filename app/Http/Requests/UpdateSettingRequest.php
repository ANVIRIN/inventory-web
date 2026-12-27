<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'app_name' => ['required', 'string', 'max:255'],
            'agency_name' => ['required', 'string', 'max:255'],
            'division_name' => ['nullable', 'string', 'max:255'],
            'office_address' => ['nullable', 'string', 'max:500'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'low_stock_threshold' => ['required', 'integer', 'min:1', 'max:100'],
            'max_borrow_days' => ['required', 'integer', 'min:1', 'max:365'],
            'default_item_unit' => ['nullable', 'string', 'max:50'],
            'currency_symbol' => ['nullable', 'string', 'max:10'],
            'report_footer_text' => ['nullable', 'string', 'max:255'],
            'app_logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'remove_app_logo' => ['nullable'],
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'app_name.required' => 'Nama aplikasi wajib diisi.',
            'agency_name.required' => 'Nama instansi kedinasan wajib diisi.',
            'contact_email.email' => 'Format email kontak tidak valid.',
            'low_stock_threshold.required' => 'Batas minimum stok (low stock threshold) wajib diisi.',
            'low_stock_threshold.min' => 'Batas minimum stok minimal bernilai 1 unit.',
            'max_borrow_days.required' => 'Batas maksimal hari peminjaman wajib diisi.',
            'app_logo.image' => 'File logo harus berupa berkas gambar.',
            'app_logo.max' => 'Ukuran logo instansi maksimal adalah 2MB.',
        ];
    }
}
