<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'from_location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'to_location_id' => ['required', 'integer', 'exists:locations,id', 'different:from_location_id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'movement_date' => ['required', 'date'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Perangkat yang dimutasi wajib dipilih.',
            'to_location_id.required' => 'Lokasi/Ruangan tujuan mutasi wajib dipilih.',
            'to_location_id.different' => 'Lokasi tujuan mutasi tidak boleh sama dengan lokasi asal.',
            'quantity.required' => 'Jumlah unit yang dipindahkan wajib diisi.',
            'quantity.min' => 'Jumlah unit mutasi minimal 1.',
            'movement_date.required' => 'Tanggal pelaksanaan mutasi wajib diisi.',
        ];
    }
}