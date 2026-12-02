<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cart_item_ids' => ['sometimes', 'array', 'min:1'],
            'cart_item_ids.*' => ['integer', 'exists:cart_items,id'],
            'shipping_address' => ['nullable', 'string', 'min:5', 'max:255'],
            'destination_province' => ['nullable', 'string', 'max:80'],
            'logistics_mode' => ['nullable', Rule::in(['standard', 'instant'])],
            'voucher_code' => ['nullable', 'string', 'max:40'],
            'recipient_phone' => ['nullable', 'string', 'max:30'],
            'payment_method' => ['sometimes', 'string', Rule::in(['qris', 'cod', 'va_bank', 'ewallet', 'paylater_tani', 'transfer'])],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman minimal 5 karakter.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ];
    }
}
