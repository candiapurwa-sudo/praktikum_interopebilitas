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
            'shipping_address' => ['required', 'string', 'min:5', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'max:30'],
            'payment_method' => ['sometimes', 'string', Rule::in(['transfer', 'cod', 'ewallet'])],
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min' => 'Alamat pengiriman minimal 5 karakter.',
            'payment_method.in' => 'Metode pembayaran harus transfer, cod, atau ewallet.',
        ];
    }
}
