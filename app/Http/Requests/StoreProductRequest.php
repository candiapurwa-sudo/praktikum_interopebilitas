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
            'subcategory' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:100'],
            'original_price' => ['nullable', 'integer', 'min:100'],
            'stock' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['nullable', Rule::in(['baru', 'bekas', 'segar', 'olahan'])],
            'location' => ['nullable', 'string', 'max:100'],
            'harvest_date' => ['nullable', 'date'],
            'shelf_life_days' => ['nullable', 'integer', 'min:1', 'max:730'],
            'storage_condition' => ['nullable', Rule::in(['suhu_ruang', 'cold_storage', 'gudang_kering'])],
            'batch_code' => ['nullable', 'string', 'max:40'],
            'is_flash_sale' => ['nullable', 'boolean'],
            'flash_sale_end' => ['nullable', 'date'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
