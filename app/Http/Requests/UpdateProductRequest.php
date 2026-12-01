<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'min:3', 'max:150'],
            'category' => ['sometimes', 'required', Rule::in(Product::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['sometimes', 'required', 'integer', 'min:100'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'unit' => ['sometimes', 'required', 'string', 'max:30'],
            'condition' => ['nullable', Rule::in(['baru', 'bekas', 'segar', 'olahan'])],
            'location' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.min' => 'Nama produk minimal 3 karakter.',
            'category.in' => 'Kategori harus alat_pertanian atau hasil_pertanian.',
            'price.min' => 'Harga produk minimal Rp 100.',
            'stock.min' => 'Stok produk tidak boleh negatif.',
            'condition.in' => 'Kondisi harus baru, bekas, segar, atau olahan.',
        ];
    }
}
