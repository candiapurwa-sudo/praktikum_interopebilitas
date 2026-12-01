<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['nullable', Rule::in(['baru', 'bekas', 'segar', 'olahan'])],
            'location' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.min' => 'Nama produk minimal 3 karakter.',
            'category.required' => 'Kategori produk wajib dipilih.',
            'category.in' => 'Kategori harus alat_pertanian atau hasil_pertanian.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga produk harus berupa angka bulat.',
            'price.min' => 'Harga produk minimal Rp 100.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.min' => 'Stok produk tidak boleh negatif.',
            'unit.required' => 'Satuan produk wajib diisi (contoh: unit, kg, karung).',
            'condition.in' => 'Kondisi harus baru, bekas, segar, atau olahan.',
        ];
    }
}
