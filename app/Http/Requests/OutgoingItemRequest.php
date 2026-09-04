<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OutgoingItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'transaction_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:255'],
            'recipient' => ['required', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'approved_by' => ['nullable', 'string', 'max:255'],
            'issued_by' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Perangkat TIK yang didistribusikan wajib dipilih.',
            'item_id.exists' => 'Perangkat yang dipilih tidak terdaftar di database.',
            'quantity.required' => 'Jumlah barang keluar wajib diisi.',
            'quantity.min' => 'Jumlah barang keluar minimal adalah 1 unit.',
            'transaction_date.required' => 'Tanggal pengeluaran barang wajib diisi.',
            'destination.required' => 'Tujuan pengeluaran/distribusi wajib diisi.',
            'recipient.required' => 'Nama penerima barang wajib diisi.',
        ];
    }
}