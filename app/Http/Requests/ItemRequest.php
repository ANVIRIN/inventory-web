<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $itemId = $this->route('item') ? (is_object($this->route('item')) ? $this->route('item')->id : $this->route('item')) : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'item_code' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('items', 'item_code')->ignore($itemId),
            ],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'specification' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
            'condition' => ['required', 'string', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'dalam_perbaikan', 'hilang'])],
            'status' => ['required', 'string', Rule::in(['tersedia', 'digunakan', 'dipinjam', 'disimpan', 'dikeluarkan', 'tidak_aktif'])],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'acquisition_date' => ['nullable', 'date'],
            'acquisition_price' => ['nullable', 'numeric', 'min:0'],
            'source' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama perangkat TIK wajib diisi.',
            'category_id.required' => 'Kategori perangkat wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'item_code.unique' => 'Kode perangkat ini sudah terdaftar dalam sistem.',
            'quantity.required' => 'Jumlah stok perangkat wajib diisi.',
            'quantity.min' => 'Jumlah stok tidak boleh bernilai negatif.',
            'unit.required' => 'Satuan perangkat wajib diisi (misal: unit, buah, set).',
            'condition.required' => 'Kondisi fisik perangkat wajib dipilih.',
            'status.required' => 'Status inventaris wajib dipilih.',
            'location_id.exists' => 'Lokasi ruangan tidak valid.',
            'image_file.max' => 'Ukuran foto maksimal adalah 2MB.',
        ];
    }
}