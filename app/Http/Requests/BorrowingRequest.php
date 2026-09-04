<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'borrower' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date'],
            'expected_return_date' => ['nullable', 'date', 'after_or_equal:borrow_date'],
            'approved_by' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'item_id.required' => 'Perangkat TIK yang dipinjam wajib dipilih.',
            'borrower.required' => 'Nama lengkap penanggung jawab / peminjam wajib diisi.',
            'quantity.required' => 'Jumlah unit peminjaman wajib diisi.',
            'quantity.min' => 'Jumlah unit peminjaman minimal adalah 1.',
            'borrow_date.required' => 'Tanggal awal peminjaman wajib diisi.',
            'expected_return_date.after_or_equal' => 'Estimasi tanggal pengembalian tidak boleh mendahului tanggal pinjam.',
        ];
    }
}